<?php

namespace App\Services\Payment;

use App\Models\Order;
use Illuminate\Support\Facades\Http;

class EsewaService
{
    public function buildPaymentPayload(Order $order): array
    {
        $merchantCode = config('pustaksansar.payments.esewa.merchant_code', 'EPAYTEST');
        $secretKey = config('pustaksansar.payments.esewa.secret_key', '8gBm/:&EnhH.1/q');
        $totalAmount = number_format($order->total, 2, '.', '');
        $transactionUuid = $order->order_number . '-' . time();

        $signedFieldNames = 'total_amount,transaction_uuid,product_code';
        $message = "total_amount={$totalAmount},transaction_uuid={$transactionUuid},product_code={$merchantCode}";
        $signature = base64_encode(hash_hmac('sha256', $message, $secretKey, true));

        $order->latestPayment?->update(['reference_id' => $transactionUuid]);

        $baseUrl = rtrim((string) config('pustaksansar.payments.esewa.base_url'), '/');

        return [
            'action_url' => config('pustaksansar.payments.sandbox_simulate', true)
                ? route('payment.esewa.sandbox', $order)
                : "{$baseUrl}/api/epay/main/v2/form",
            'fields' => [
                'amount' => number_format($order->subtotal - $order->discount_amount, 2, '.', ''),
                'tax_amount' => '0',
                'total_amount' => $totalAmount,
                'transaction_uuid' => $transactionUuid,
                'product_code' => $merchantCode,
                'product_service_charge' => '0',
                'product_delivery_charge' => number_format($order->shipping_cost, 2, '.', ''),
                'success_url' => route('payment.esewa.callback', $order),
                'failure_url' => route('payment.esewa.failure', $order),
                'signed_field_names' => $signedFieldNames,
                'signature' => $signature,
            ],
        ];
    }

    public function verifyCallback(Order $order, array $params): array
    {
        if (config('pustaksansar.payments.sandbox_simulate', true) && ($params['simulated'] ?? false)) {
            return [
                'verified' => true,
                'transaction_id' => $params['transaction_code'] ?? ('ESEWA-SIM-' . strtoupper(substr(md5($order->order_number), 0, 8))),
                'payload' => $params,
            ];
        }

        $decoded = [];
        if (! empty($params['data'])) {
            $json = base64_decode((string) $params['data'], true);
            $decoded = $json ? (json_decode($json, true) ?: []) : [];
        } else {
            $decoded = $params;
        }

        $status = strtoupper((string) ($decoded['status'] ?? ''));
        $txnCode = (string) ($decoded['transaction_code'] ?? $decoded['refId'] ?? '');
        $txnUuid = (string) ($decoded['transaction_uuid'] ?? $order->latestPayment?->reference_id ?? '');

        if ($status === 'COMPLETE' && $this->verifySignature($decoded)) {
            return [
                'verified' => true,
                'transaction_id' => $txnCode ?: $txnUuid,
                'payload' => $decoded,
            ];
        }

        // Server-to-server status verification fallback
        try {
            $merchantCode = config('pustaksansar.payments.esewa.merchant_code', 'EPAYTEST');
            $statusUrl = config('pustaksansar.payments.esewa.status_url');
            $response = Http::timeout(10)->get($statusUrl, [
                'product_code' => $merchantCode,
                'total_amount' => number_format($order->total, 2, '.', ''),
                'transaction_uuid' => $txnUuid,
            ]);

            if ($response->successful() && strtoupper((string) $response->json('status')) === 'COMPLETE') {
                return [
                    'verified' => true,
                    'transaction_id' => (string) ($response->json('ref_id') ?? $txnCode ?: $txnUuid),
                    'payload' => $response->json(),
                ];
            }
        } catch (\Throwable $e) {
            return [
                'verified' => false,
                'message' => $e->getMessage(),
                'payload' => $decoded,
            ];
        }

        return [
            'verified' => false,
            'message' => __('eSewa payment could not be verified.'),
            'payload' => $decoded,
        ];
    }

    private function verifySignature(array $decoded): bool
    {
        if (empty($decoded['signature']) || empty($decoded['signed_field_names'])) {
            return false;
        }

        $fields = explode(',', (string) $decoded['signed_field_names']);
        $parts = [];
        foreach ($fields as $field) {
            $field = trim($field);
            $parts[] = "{$field}=" . ($decoded[$field] ?? '');
        }

        $secretKey = config('pustaksansar.payments.esewa.secret_key', '8gBm/:&EnhH.1/q');
        $expected = base64_encode(hash_hmac('sha256', implode(',', $parts), $secretKey, true));

        return hash_equals($expected, (string) $decoded['signature']);
    }
}
