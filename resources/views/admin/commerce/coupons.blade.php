@extends('layouts.admin')
@section('title', 'Coupons & Shipping')
@section('heading', 'Coupons & Nepal Shipping Zones')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-4">
            <h2 class="font-serif font-bold text-brand-navy">Coupons</h2>
            <table class="w-full text-sm">
                <thead class="text-left text-xs uppercase text-slate-500 border-b"><tr><th class="py-2">Code</th><th class="py-2">Discount</th><th class="py-2">Min Order</th><th class="py-2">Used</th></tr></thead>
                <tbody class="divide-y">
                    @foreach($coupons as $c)
                        <tr>
                            <td class="py-2 font-bold text-brand-navy">{{ $c->code }}</td>
                            <td class="py-2">{{ $c->type === 'percentage' ? $c->value . '%' : npr($c->value, false) }}</td>
                            <td class="py-2">{{ npr($c->min_order_amount, false) }}</td>
                            <td class="py-2">{{ $c->used_count }} / {{ $c->usage_limit ?: '∞' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <form action="{{ route('admin.coupons.store') }}" method="POST" class="grid grid-cols-2 gap-2 pt-3 border-t">
                @csrf
                <input type="text" name="code" placeholder="CODE (e.g. DASHAIN15)" required class="rounded-lg border-slate-300 text-sm">
                <select name="type" class="rounded-lg border-slate-300 text-sm"><option value="percentage">Percentage (%)</option><option value="fixed">Fixed (NPR)</option></select>
                <input type="number" step="0.01" name="value" placeholder="Value" required class="rounded-lg border-slate-300 text-sm">
                <input type="number" step="0.01" name="min_order_amount" placeholder="Min Order NPR" class="rounded-lg border-slate-300 text-sm">
                <button type="submit" class="col-span-2 btn-primary text-xs">Save Coupon</button>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-4">
            <h2 class="font-serif font-bold text-brand-navy">Shipping Zones (District-based)</h2>
            <div class="space-y-3 text-sm">
                @foreach($zones as $z)
                    <div class="p-3 rounded-lg bg-slate-50 border">
                        <div class="flex justify-between font-semibold text-brand-navy">
                            <span>{{ $z->name_ne }} ({{ $z->name_en }})</span>
                            <span>{{ npr($z->base_rate, false) }}</span>
                        </div>
                        <p class="text-xs text-slate-600 mt-1">Free above: {{ $z->free_shipping_threshold ? npr($z->free_shipping_threshold, false) : '—' }} • ETA: {{ $z->estimated_days }}</p>
                        <p class="text-xs text-slate-500 mt-1">{{ implode(', ', $z->districts ?? []) }}</p>
                    </div>
                @endforeach
            </div>
            <form action="{{ route('admin.shipping-zones.store') }}" method="POST" class="space-y-2 pt-3 border-t">
                @csrf
                <div class="grid grid-cols-2 gap-2">
                    <input type="text" name="name_ne" placeholder="Zone (NE)" required class="rounded-lg border-slate-300 text-sm">
                    <input type="text" name="name_en" placeholder="Zone (EN)" required class="rounded-lg border-slate-300 text-sm">
                </div>
                <input type="text" name="districts_csv" placeholder="Districts comma-separated (e.g. Kathmandu, Lalitpur)" required class="w-full rounded-lg border-slate-300 text-sm">
                <div class="grid grid-cols-3 gap-2">
                    <input type="number" name="base_rate" placeholder="Rate NPR" required class="rounded-lg border-slate-300 text-sm">
                    <input type="number" name="free_shipping_threshold" placeholder="Free above" class="rounded-lg border-slate-300 text-sm">
                    <input type="text" name="estimated_days" placeholder="1-2 days" required class="rounded-lg border-slate-300 text-sm">
                </div>
                <button type="submit" class="btn-navy text-xs">Save Shipping Zone</button>
            </form>
        </div>
    </div>
@endsection
