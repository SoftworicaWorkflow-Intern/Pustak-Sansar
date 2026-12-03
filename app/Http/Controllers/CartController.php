<?php

namespace App\Http\Controllers;

use App\Models\BookFormat;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(protected CartService $cartService)
    {
    }

    public function index()
    {
        $summary = $this->cartService->summary();

        return view('cart.index', compact('summary'));
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'book_format_id' => ['required', 'integer', 'exists:book_formats,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
            'buy_now' => ['nullable', 'boolean'],
        ]);

        $format = BookFormat::with('book')->findOrFail($data['book_format_id']);
        if (! $format->is_in_stock) {
            return back()->with('error', __('Sorry, this edition is currently out of stock.'));
        }

        $this->cartService->addItem($format, (int) ($data['quantity'] ?? 1));

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.index');
        }

        return back()->with('success', __('Book added to your cart!'));
    }

    public function update(Request $request, int $itemId): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $this->cartService->updateQuantity($itemId, (int) $data['quantity']);

        return back()->with('success', __('Cart updated.'));
    }

    public function remove(int $itemId): RedirectResponse
    {
        $this->cartService->removeItem($itemId);

        return back()->with('success', __('Item removed from cart.'));
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:50']]);
        $result = $this->cartService->applyCoupon($data['code']);

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function removeCoupon(): RedirectResponse
    {
        $this->cartService->removeCoupon();

        return back()->with('success', __('Coupon removed.'));
    }
}
