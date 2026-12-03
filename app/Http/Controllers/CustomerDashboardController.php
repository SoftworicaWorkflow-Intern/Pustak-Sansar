<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $orders = $user->orders()->with(['items', 'latestPayment'])->latest()->paginate(10);
        $wishlists = Wishlist::with('book.authors', 'book.formats')
            ->where('user_id', $user->id)
            ->latest()
            ->get();
        $addresses = $user->addresses()->latest()->get();

        $ebookItems = OrderItem::with(['order', 'format', 'book'])
            ->whereHas('order', fn ($q) => $q->where('user_id', $user->id)->where('payment_status', 'paid'))
            ->where('format_snapshot', 'ebook')
            ->latest()
            ->get()
            ->map(function (OrderItem $item) {
                $item->signed_download_url = URL::temporarySignedRoute(
                    'ebooks.download',
                    now()->addMinutes(30),
                    ['orderItem' => $item->id]
                );

                return $item;
            });

        $manuscripts = $user->manuscripts()->latest()->get();

        return view('customer.dashboard', compact('orders', 'wishlists', 'addresses', 'ebookItems', 'manuscripts'));
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:25'],
            'province' => ['nullable', 'string', 'max:80'],
            'district' => ['required', 'string', 'max:80'],
            'municipality' => ['required', 'string', 'max:120'],
            'ward_no' => ['nullable', 'string', 'max:20'],
            'street_address' => ['required', 'string', 'max:255'],
        ]);

        auth()->user()->addresses()->create($data);

        return back()->with('success', __('Address saved.'));
    }

    public function deleteAddress(Address $address): RedirectResponse
    {
        abort_unless($address->user_id === auth()->id(), 403);
        $address->delete();

        return back()->with('success', __('Address removed.'));
    }

    public function downloadEbook(OrderItem $orderItem)
    {
        $order = $orderItem->order;
        Gate::authorize('downloadEbook', $order);

        $path = $orderItem->format?->ebook_file ?: 'ebooks/pustak-sansar-digital-edition.pdf';
        if (! Storage::disk('local')->exists($path)) {
            abort(404, 'E-Book file unavailable.');
        }

        $orderItem->increment('ebook_downloads_count');

        return Storage::disk('local')->download(
            $path,
            str($orderItem->title_snapshot)->slug() . '-pustak-sansar.pdf'
        );
    }
}
