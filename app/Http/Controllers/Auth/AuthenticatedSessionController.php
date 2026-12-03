<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $guestToken = session('ps_cart_token');
        $request->authenticate();

        if ($guestToken && auth()->check()) {
            $guestCart = \App\Models\Cart::where('session_id', $guestToken)->whereNull('user_id')->first();
            if ($guestCart) {
                $userCart = \App\Models\Cart::where('user_id', auth()->id())->first();
                if ($userCart) {
                    foreach ($guestCart->items as $item) {
                        $existing = $userCart->items()->where('book_format_id', $item->book_format_id)->first();
                        if ($existing) {
                            $existing->increment('quantity', $item->quantity);
                        } else {
                            $item->update(['cart_id' => $userCart->id]);
                        }
                    }
                    $guestCart->delete();
                } else {
                    $guestCart->update(['user_id' => auth()->id()]);
                }
            }
        }

        $request->session()->regenerate();

        if (auth()->user()?->hasAnyRole(['Admin', 'Editor'])) {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
