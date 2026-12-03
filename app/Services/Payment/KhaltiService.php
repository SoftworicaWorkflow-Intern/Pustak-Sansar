<?php

namespace App\Services\Payment;

use App\Models\Order;
use Illuminate\Support\Facades\Http;

class KhaltiService
{
    public function initiate(Order $order): array
    {
        if (config('pustaksansar.payments.sandbox_simulate', true)) {
            $pidx = 'KHALTI-SIM-' . strtoupper(substr(md5($order->order_number . time()), 0, 10));
            $order->latestPayment?->update(['reference_id' => $pidx]);

            return [
                'ok' => true,
                'pidx' => $pidx,
                'payment_url' => route('payment.khalti.sandbox', ['order' => $order, 'pidx' => $pidx]),
            ];
        }

        $baseUrl = rtrim((string) config('pustaksansar.payments.khalti.base_url'), '/');
        $secretKey = config('pustaksansar.payments.khalti.secret_key');

        $response = Http::withHeaders([
            'Authorization' => "Key {$secretKey}",
        ])->timeout(12)->post("{$baseUrl}/epayment/initiate/", [
            'return_url' => route('payment.khalti.callback', $order),
            'website_url' => config('app.url'),
            'amount' => (int) round($order->total * 100), // paisa
            'purchase_order_id' => $order->order_number,
            'purchase_order_name' => "Pustak Sansar Order {$order->order_number}",
            'customer_info' => [
                'name' => $order->customer_name,
                'email' => $order->customer_email,
                'phone' => $order->customer_phone,
            ],
        ]);

        if ($response->successful() && $response->json('payment_url')) {
            $pidx = (string) $response->json('pidx');
            $order->latestPayment?->update(['reference_id' => $pidx]);

            return [
                'ok' => true,
                'pidx' => $pidx,
                'payment_url' => $response->json('payment_url'),
            ];
        }

        return [
            'ok' => false,
            'message' => $response->json('detail') ?? __('Unable to initiate Khalti payment.'),
        ];
    }

    public function verify(Order $order, string $pidx, array $params = []): array
    {
        if (config('pustaksansar.payments.sandbox_simulate', true) && ($params['simulated'] ?? false)) {
            return [
                'verified' => true,
                'transaction_id' => $params['transaction_id'] ?? ('KHL-' . strtoupper(substr(md5($pidx), 0, 8))),
                'payload' => $params,
            ];
        }

        $baseUrl = rtrim((string) config('pustaksansar.payments.khalti.base_url'), '/');
        $secretKey = config('pustaksansar.payments.khalti.secret_key');

        try {
            $response = Http::withHeaders([
                'Authorization' => "Key {$secretKey}",
            ])->timeout(12)->post("{$baseUrl}/epayment/lookup/", [
                'pidx' => $pidx,
            ]);

            if ($response->successful() && $response->json('status') === 'Completed') {
                return [
                    'verified' => true,
                    'transaction_id' => (string) ($response->json('transaction_id') ?? $pidx),
                    'payload' => $response->json(),
                ];
            }
        } catch (\Throwable $e) {
            return [
                'verified' => false,
                'message' => $e->getMessage(),
                'payload' => $params,
            ];
        }

        return [
            'verified' => false,
            'message' => __('Khalti payment verification failed.'),
            'payload' => $params,
        ];
    }
}
