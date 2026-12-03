<?php

namespace App\Services;

use App\Jobs\SendOrderNotificationJob;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(protected CartService $cartService)
    {
    }

    public function createFromCart(array $checkoutData): Order
    {
        $district = $checkoutData['district'] ?? 'Kathmandu';
        $summary = $this->cartService->summary($district);

        if ($summary['items']->isEmpty()) {
            throw new \RuntimeException(__('Your cart is empty.'));
        }

        return DB::transaction(function () use ($checkoutData, $summary) {
            $orderNumber = 'PS-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => auth()->id(),
                'shipping_zone_id' => $summary['zone']?->id,
                'coupon_id' => $summary['coupon']?->id,
                'customer_name' => $checkoutData['full_name'],
                'customer_email' => $checkoutData['email'],
                'customer_phone' => $checkoutData['phone'],
                'shipping_address' => [
                    'full_name' => $checkoutData['full_name'],
                    'phone' => $checkoutData['phone'],
                    'province' => $checkoutData['province'] ?? null,
                    'district' => $checkoutData['district'],
                    'municipality' => $checkoutData['municipality'],
                    'ward_no' => $checkoutData['ward_no'] ?? null,
                    'street_address' => $checkoutData['street_address'],
                    'landmark' => $checkoutData['landmark'] ?? null,
                ],
                'subtotal' => $summary['subtotal'],
                'discount_amount' => $summary['discount'],
                'shipping_cost' => $summary['shipping'],
                'total' => $summary['total'],
                'payment_method' => $checkoutData['payment_method'],
                'payment_status' => 'pending',
                'status' => $checkoutData['payment_method'] === 'cod' ? 'confirmed' : 'pending',
                'is_preorder' => $summary['is_preorder'],
                'notes' => $checkoutData['notes'] ?? null,
                'tracking_code' => 'TRK-' . strtoupper(Str::random(8)),
                'confirmed_at' => $checkoutData['payment_method'] === 'cod' ? now() : null,
            ]);

            foreach ($summary['items'] as $item) {
                $order->items()->create([
                    'book_id' => $item->book_id,
                    'book_format_id' => $item->book_format_id,
                    'title_snapshot' => $item->book->localized('title') ?? $item->book->title_en,
                    'format_snapshot' => $item->format->format,
                    'sku_snapshot' => $item->format->sku,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'total_price' => $item->unit_price * $item->quantity,
                ]);

                if ($item->format->format !== 'ebook' && $item->format->stock >= $item->quantity) {
                    $item->format->decrement('stock', $item->quantity);
                }

                $item->book?->increment('sales_count', $item->quantity);
            }

            if ($summary['coupon']) {
                $summary['coupon']->increment('used_count');
            }

            Payment::create([
                'order_id' => $order->id,
                'gateway' => $checkoutData['payment_method'],
                'amount' => $order->total,
                'status' => 'pending',
                'reference_id' => $order->order_number,
            ]);

            $this->cartService->clear();

            $guestOrders = session('guest_order_numbers', []);
            $guestOrders[] = $order->order_number;
            session(['guest_order_numbers' => array_unique($guestOrders)]);

            SendOrderNotificationJob::dispatch($order, 'created');
            ActivityLogger::log('order.created', "Order {$order->order_number} placed via {$order->payment_method}", $order);

            return $order;
        });
    }

    public function markPaid(Order $order, string $gateway, string $transactionId, array $payload = [], ?int $verifiedBy = null): void
    {
        DB::transaction(function () use ($order, $gateway, $transactionId, $payload, $verifiedBy) {
            $order->update([
                'payment_status' => 'paid',
                'status' => $order->status === 'pending' ? 'confirmed' : $order->status,
                'confirmed_at' => $order->confirmed_at ?? now(),
            ]);

            $payment = $order->latestPayment;
            if ($payment) {
                $payment->update([
                    'gateway' => $gateway,
                    'transaction_id' => $transactionId,
                    'status' => 'verified',
                    'payload' => $payload,
                    'verified_by' => $verifiedBy,
                    'verified_at' => now(),
                ]);
            } else {
                Payment::create([
                    'order_id' => $order->id,
                    'gateway' => $gateway,
                    'transaction_id' => $transactionId,
                    'reference_id' => $order->order_number,
                    'amount' => $order->total,
                    'status' => 'verified',
                    'payload' => $payload,
                    'verified_by' => $verifiedBy,
                    'verified_at' => now(),
                ]);
            }

            SendOrderNotificationJob::dispatch($order->fresh(), 'paid');
            ActivityLogger::log('order.paid', "Order {$order->order_number} marked paid via {$gateway} ({$transactionId})", $order);
        });
    }
}
