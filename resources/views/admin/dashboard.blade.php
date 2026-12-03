@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('heading', 'Dashboard & Publishing Overview')

@section('content')
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Paid Revenue</p>
            <p class="mt-2 text-2xl font-bold text-brand-navy">{{ npr($totalSales, false) }}</p>
            <p class="mt-1 text-xs text-emerald-600 font-medium">Verified orders</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Orders</p>
            <p class="mt-2 text-2xl font-bold text-brand-navy">{{ number_format($ordersCount) }}</p>
            <p class="mt-1 text-xs text-amber-600 font-medium">{{ $pendingOrders }} awaiting processing</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Manuscript Queue</p>
            <p class="mt-2 text-2xl font-bold text-brand-red">{{ $manuscriptQueueCount }}</p>
            <a href="{{ route('admin.manuscripts.index') }}" class="mt-1 inline-block text-xs text-brand-navy hover:underline">Review submissions →</a>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Low Stock Alerts</p>
            <p class="mt-2 text-2xl font-bold text-amber-600">{{ $lowStockFormats->count() }}</p>
            <p class="mt-1 text-xs text-slate-500">Physical editions ≤ threshold</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- 7-Day Sales Chart -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-serif text-lg font-bold text-brand-navy">7-Day Order Volume (NPR)</h2>
                <a href="{{ route('admin.orders.export') }}" class="text-xs font-semibold text-brand-red hover:underline">Export Orders CSV</a>
            </div>
            @php $maxChart = max(array_merge([1], $chartValues)); @endphp
            <div class="h-52 flex items-end gap-3 pt-4 border-b border-slate-100">
                @foreach($chartValues as $i => $val)
                    @php $pct = max(6, (int) round(($val / $maxChart) * 100)); @endphp
                    <div class="flex-1 flex flex-col items-center gap-1.5 h-full justify-end">
                        <span class="text-[11px] font-semibold text-slate-600">{{ $val > 0 ? number_format($val) : '0' }}</span>
                        <div class="w-full max-w-[42px] rounded-t-md bg-brand-navy hover:bg-brand-red transition" style="height: {{ $pct }}%"></div>
                        <span class="text-[11px] text-slate-500 pb-1">{{ $chartLabels[$i] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Low Stock Alerts -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <h2 class="font-serif text-lg font-bold text-brand-navy mb-4">Low-Stock Editions</h2>
            <div class="space-y-3">
                @forelse($lowStockFormats as $fmt)
                    <div class="flex items-center justify-between gap-3 text-sm border-b border-slate-100 pb-2 last:border-none">
                        <div class="min-w-0">
                            <p class="font-semibold text-brand-navy truncate">{{ $fmt->book?->title_en }}</p>
                            <p class="text-xs text-slate-500 uppercase">{{ $fmt->format }} • {{ $fmt->sku }}</p>
                        </div>
                        <span class="shrink-0 rounded-full bg-red-100 text-brand-red px-2.5 py-0.5 text-xs font-bold">{{ $fmt->stock }} left</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">All editions have healthy stock.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Orders -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-serif text-lg font-bold text-brand-navy">Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-brand-navy hover:underline">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-left text-xs uppercase text-slate-500 border-b">
                        <tr>
                            <th class="py-2">Order</th>
                            <th class="py-2">Customer</th>
                            <th class="py-2">Total</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($recentOrders as $order)
                            <tr>
                                <td class="py-2.5 font-semibold"><a href="{{ route('admin.orders.show', $order) }}" class="text-brand-navy hover:underline">{{ $order->order_number }}</a></td>
                                <td class="py-2.5 text-slate-600">{{ $order->customer_name }}</td>
                                <td class="py-2.5 font-medium">{{ npr($order->total, false) }}</td>
                                <td class="py-2.5"><span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold capitalize">{{ $order->status }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top Books & Manuscript Queue -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <h2 class="font-serif text-lg font-bold text-brand-navy mb-3">Top Selling Books</h2>
                <div class="space-y-2.5 text-sm">
                    @foreach($topBooks as $tb)
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-medium text-brand-navy truncate">{{ $tb->title_ne }} ({{ $tb->title_en }})</span>
                            <span class="text-xs font-bold text-brand-gold shrink-0">{{ $tb->sales_count }} sold</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <h2 class="font-serif text-lg font-bold text-brand-navy mb-3">Recent Manuscripts</h2>
                <div class="space-y-2.5 text-sm">
                    @foreach($recentManuscripts as $ms)
                        <div class="flex items-center justify-between gap-2">
                            <a href="{{ route('admin.manuscripts.show', $ms) }}" class="font-medium text-brand-navy hover:underline truncate">{{ $ms->tracking_code }} — {{ $ms->title_en }}</a>
                            <span class="rounded bg-amber-50 text-amber-800 px-2 py-0.5 text-xs font-semibold capitalize shrink-0">{{ str_replace('_', ' ', $ms->status) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
