<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\Sms\SmsGatewayInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendOrderNotificationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Order $order,
        public string $event = 'created'
    ) {
    }

    public function handle(SmsGatewayInterface $sms): void
    {
        $statusLabel = ucfirst($this->order->status);
        $subject = "Pustak Sansar — Order {$this->order->order_number} ({$statusLabel})";
        $body = "Namaste {$this->order->customer_name},\n\n"
            . "Your Pustak Sansar order #{$this->order->order_number} status is now: {$statusLabel}.\n"
            . "Payment Status: " . ucfirst($this->order->payment_status) . "\n"
            . "Total: NPR " . number_format($this->order->total, 2) . "\n\n"
            . "Thank you for reading with Pustak Sansar (Nepali Books • Better Tomorrows).";

        try {
            Mail::raw($body, function ($message) use ($subject) {
                $message->to($this->order->customer_email, $this->order->customer_name)
                    ->subject($subject);
            });
        } catch (\Throwable $e) {
            Log::warning('Order email notification failed: ' . $e->getMessage());
        }

        if ($this->order->customer_phone) {
            $sms->send(
                $this->order->customer_phone,
                "Pustak Sansar: Order {$this->order->order_number} is {$statusLabel}. Total NPR " . number_format($this->order->total)
            );
        }
    }
}
