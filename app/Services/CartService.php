<?php

namespace App\Services;

use App\Models\BookFormat;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\ShippingZone;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CartService
{
    private function getGuestToken(): string
    {
        if (! session()->has('ps_cart_token')) {
            session(['ps_cart_token' => Str::uuid()->toString()]);
        }

        return (string) session('ps_cart_token');
    }

    public function getCart(bool $create = false): ?Cart
    {
        $guestToken = $this->getGuestToken();
        $userId = Auth::id();

        $query = Cart::with(['items.book.authors', 'items.format', 'coupon']);

        $cart = $userId
            ? $query->where('user_id', $userId)->first()
            : $query->where('session_id', $guestToken)->whereNull('user_id')->first();

        if (! $cart && $userId) {
            $guestCart = Cart::with('items')->where('session_id', $guestToken)->whereNull('user_id')->first();
            if ($guestCart) {
                $guestCart->update(['user_id' => $userId]);
                $cart = $guestCart->fresh(['items.book.authors', 'items.format', 'coupon']);
            }
        }

        if (! $cart && $create) {
            $cart = Cart::create([
                'user_id' => $userId,
                'session_id' => $guestToken,
            ]);
            $cart->load(['items.book.authors', 'items.format', 'coupon']);
        }

        return $cart;
    }

    public function addItem(BookFormat $format, int $quantity = 1): CartItem
    {
        $quantity = max(1, $quantity);
        $cart = $this->getCart(true);

        $item = $cart->items()->where('book_format_id', $format->id)->first();
        $newQty = ($item?->quantity ?? 0) + $quantity;

        if ($format->format !== 'ebook' && ! ($format->book?->is_upcoming ?? false) && $format->stock > 0) {
            $newQty = min($newQty, $format->stock);
        }

        if ($item) {
            $item->update([
                'quantity' => $newQty,
                'unit_price' => $format->effective_price,
            ]);
        } else {
            $item = $cart->items()->create([
                'book_id' => $format->book_id,
                'book_format_id' => $format->id,
                'quantity' => $newQty,
                'unit_price' => $format->effective_price,
            ]);
        }

        return $item;
    }

    public function updateQuantity(int $cartItemId, int $quantity): void
    {
        $cart = $this->getCart();
        if (! $cart) {
            return;
        }

        $item = $cart->items()->with('format.book')->find($cartItemId);
        if (! $item) {
            return;
        }

        if ($quantity <= 0) {
            $item->delete();

            return;
        }

        $format = $item->format;
        if ($format && $format->format !== 'ebook' && ! ($format->book?->is_upcoming ?? false) && $format->stock > 0) {
            $quantity = min($quantity, $format->stock);
        }

        $item->update([
            'quantity' => $quantity,
            'unit_price' => $format?->effective_price ?? $item->unit_price,
        ]);
    }

    public function removeItem(int $cartItemId): void
    {
        $cart = $this->getCart();
        $cart?->items()->where('id', $cartItemId)->delete();
    }

    public function applyCoupon(string $code): array
    {
        $cart = $this->getCart(true);
        $coupon = Coupon::whereRaw('UPPER(code) = ?', [strtoupper(trim($code))])->first();

        if (! $coupon) {
            return ['ok' => false, 'message' => __('Invalid coupon code.')];
        }

        $summary = $this->summary();
        if (! $coupon->isValidFor($summary['subtotal'])) {
            return ['ok' => false, 'message' => __('This coupon is expired or minimum order amount is not met.')];
        }

        $cart->update(['coupon_id' => $coupon->id]);

        return ['ok' => true, 'message' => __('Coupon applied successfully!'), 'coupon' => $coupon];
    }

    public function removeCoupon(): void
    {
        $cart = $this->getCart();
        $cart?->update(['coupon_id' => null]);
    }

    public function clear(): void
    {
        $cart = $this->getCart();
        if ($cart) {
            $cart->items()->delete();
            $cart->update(['coupon_id' => null]);
        }
    }

    public function count(): int
    {
        $cart = $this->getCart();

        return $cart ? (int) $cart->items->sum('quantity') : 0;
    }

    public function summary(?string $district = null): array
    {
        $cart = $this->getCart();
        $items = $cart?->items ?? collect();

        $subtotal = (float) $items->sum(fn (CartItem $item) => $item->unit_price * $item->quantity);
        $coupon = $cart?->coupon;
        $discount = $coupon ? $coupon->calculateDiscount($subtotal) : 0.0;

        $hasPhysical = $items->contains(fn (CartItem $item) => $item->format?->format !== 'ebook');
        $isPreorder = $items->contains(fn (CartItem $item) => (bool) ($item->book?->is_upcoming ?? false));

        $zone = $district ? ShippingZone::resolveForDistrict($district) : ShippingZone::where('is_active', true)->first();
        $shipping = 0.0;

        if ($hasPhysical && $items->isNotEmpty()) {
            $shipping = $zone
                ? $zone->calculateShipping(max(0, $subtotal - $discount))
                : (($subtotal - $discount) >= (float) config('pustaksansar.free_shipping_threshold', 1500) ? 0.0 : 100.0);
        }

        $total = max(0, $subtotal - $discount + $shipping);

        return [
            'cart' => $cart,
            'items' => $items,
            'count' => (int) $items->sum('quantity'),
            'subtotal' => round($subtotal, 2),
            'discount' => round($discount, 2),
            'shipping' => round($shipping, 2),
            'total' => round($total, 2),
            'zone' => $zone,
            'coupon' => $discount > 0 ? $coupon : null,
            'has_physical' => $hasPhysical,
            'is_preorder' => $isPreorder,
        ];
    }
}
