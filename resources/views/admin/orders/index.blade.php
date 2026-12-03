@extends('layouts.admin')
@section('title', 'Orders')
@section('heading', 'Orders Management')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap gap-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Order #, Customer, Phone..." class="rounded-lg border-slate-300 text-sm">
            <select name="status" class="rounded-lg border-slate-300 text-sm">
                <option value="">All Statuses</option>
                @foreach(\App\Models\Order::STATUSES as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-navy text-xs">Filter</button>
        </form>
        <a href="{{ route('admin.orders.export') }}" class="btn-outline text-xs">Export Orders CSV</a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500 border-b">
                <tr>
                    <th class="px-4 py-3">Order #</th>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">District</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Payment</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($orders as $order)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-brand-navy"><a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">{{ $order->order_number }}</a></td>
                        <td class="px-4 py-3">
                            <div>{{ $order->customer_name }}</div>
                            <div class="text-xs text-slate-500">{{ $order->customer_phone }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">{{ $order->shipping_address['district'] ?? '—' }}</td>
                        <td class="px-4 py-3 font-semibold">{{ npr($order->total, false) }}</td>
                        <td class="px-4 py-3 text-xs uppercase">{{ $order->payment_method }} ({{ $order->payment_status }})</td>
                        <td class="px-4 py-3"><span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold capitalize">{{ $order->status }}</span></td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-semibold text-brand-navy hover:underline">Manage</a>
                            <a href="{{ route('admin.orders.label', $order) }}" target="_blank" class="text-xs font-semibold text-brand-red hover:underline">Label</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
@endsection
