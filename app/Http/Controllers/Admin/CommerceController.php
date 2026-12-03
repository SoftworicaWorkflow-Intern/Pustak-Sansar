<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Review;
use App\Models\ShippingZone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CommerceController extends Controller
{
    public function coupons()
    {
        $coupons = Coupon::latest()->get();
        $zones = ShippingZone::orderBy('id')->get();

        return view('admin.commerce.coupons', compact('coupons', 'zones'));
    }

    public function storeCoupon(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'type' => ['required', 'in:percentage,fixed'],
            'value' => ['required', 'numeric', 'min:1'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $data['code'] = strtoupper(trim($data['code']));
        $data['min_order_amount'] = $data['min_order_amount'] ?? 0;
        $data['is_active'] = true;

        Coupon::updateOrCreate(['code' => $data['code']], $data);

        return back()->with('success', 'Coupon saved.');
    }

    public function storeShippingZone(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name_ne' => ['required', 'string', 'max:120'],
            'name_en' => ['required', 'string', 'max:120'],
            'districts_csv' => ['required', 'string'],
            'base_rate' => ['required', 'numeric', 'min:0'],
            'free_shipping_threshold' => ['nullable', 'numeric', 'min:0'],
            'estimated_days' => ['required', 'string', 'max:50'],
        ]);

        $districts = array_values(array_filter(array_map('trim', explode(',', $data['districts_csv']))));
        $slug = Str::slug($data['name_en']);

        ShippingZone::updateOrCreate(['slug' => $slug], [
            'name_ne' => $data['name_ne'],
            'name_en' => $data['name_en'],
            'districts' => $districts,
            'base_rate' => $data['base_rate'],
            'free_shipping_threshold' => $data['free_shipping_threshold'] ?: null,
            'estimated_days' => $data['estimated_days'],
            'is_active' => true,
        ]);

        return back()->with('success', 'Shipping zone updated.');
    }

    public function reviews()
    {
        $reviews = Review::with(['book', 'user'])->latest()->paginate(20);

        return view('admin.commerce.reviews', compact('reviews'));
    }

    public function updateReviewStatus(Request $request, Review $review): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:pending,approved,rejected']]);
        $review->update(['status' => $data['status']]);
        $review->book?->recalculateRating();

        return back()->with('success', 'Review status updated.');
    }
}
