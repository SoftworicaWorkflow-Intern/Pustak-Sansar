<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendOrderNotificationJob;
use App\Models\Order;
use App\Services\ActivityLogger;
use App\Services\OrderService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['latestPayment', 'items'])->latest();

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($q = $request->query('q')) {
            $query->where(function ($b) use ($q) {
                $b->where('order_number', 'like', "%{$q}%")
                    ->orWhere('customer_name', 'like', "%{$q}%")
                    ->orWhere('customer_phone', 'like', "%{$q}%");
            });
        }

        $orders = $query->paginate(20)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['items.book', 'payments', 'shippingZone', 'coupon']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order, OrderService $orderService): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', Order::STATUSES)],
            'payment_status' => ['nullable', 'in:pending,paid,failed,refunded'],
        ]);

        $updates = ['status' => $data['status']];
        if ($data['status'] === 'confirmed' && ! $order->confirmed_at) {
            $updates['confirmed_at'] = now();
        } elseif ($data['status'] === 'shipped' && ! $order->shipped_at) {
            $updates['shipped_at'] = now();
        } elseif ($data['status'] === 'delivered' && ! $order->delivered_at) {
            $updates['delivered_at'] = now();
        }

        $order->update($updates);

        if (($data['payment_status'] ?? null) === 'paid' && $order->payment_status !== 'paid') {
            $orderService->markPaid(
                $order,
                $order->payment_method,
                $order->latestPayment?->reference_id ?: ('ADMIN-' . now()->timestamp),
                ['verified_in_admin' => true],
                auth()->id()
            );
        } elseif (! empty($data['payment_status'])) {
            $order->update(['payment_status' => $data['payment_status']]);
        }

        SendOrderNotificationJob::dispatch($order->fresh(), 'status_updated');
        ActivityLogger::log('order.status_updated', "Order {$order->order_number} updated to {$data['status']}", $order);

        return back()->with('success', 'Order status updated.');
    }

    public function shippingLabel(Order $order)
    {
        $order->load(['items', 'shippingZone']);
        $pdf = Pdf::loadView('pdf.shipping-label', compact('order'));

        return $pdf->stream("Shipping-Label-{$order->order_number}.pdf");
    }

    public function exportCsv(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="pustak-sansar-orders-' . now()->format('Ymd') . '.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Order #', 'Customer', 'Phone', 'District', 'Total (NPR)', 'Method', 'Payment Status', 'Order Status', 'Date']);

            Order::latest()->chunk(100, function ($orders) use ($handle) {
                foreach ($orders as $order) {
                    fputcsv($handle, [
                        $order->order_number,
                        $order->customer_name,
                        $order->customer_phone,
                        $order->shipping_address['district'] ?? '',
                        $order->total,
                        $order->payment_method,
                        $order->payment_status,
                        $order->status,
                        $order->created_at?->toDateTimeString(),
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }
}
