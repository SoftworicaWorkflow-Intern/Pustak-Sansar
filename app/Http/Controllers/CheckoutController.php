<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Address;
use App\Models\Order;
use App\Models\ShippingZone;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\Payment\BankTransferService;
use App\Services\Payment\EsewaService;
use App\Services\Payment\KhaltiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cartService,
        protected OrderService $orderService,
        protected EsewaService $esewa,
        protected KhaltiService $khalti,
        protected BankTransferService $bankTransfer
    ) {
    }

    public function index()
    {
        $summary = $this->cartService->summary('Kathmandu');
        if ($summary['items']->isEmpty()) {
            return redirect()->route('shop.index')->with('error', __('Your cart is empty. Add some books first!'));
        }

        $zones = ShippingZone::where('is_active', true)->get();
        $districts = collect([
            'Kathmandu', 'Lalitpur', 'Bhaktapur', 'Kaski', 'Chitwan', 'Morang', 'Sunsari', 'Jhapa',
            'Rupandehi', 'Banke', 'Kailali', 'Kavrepalanchok', 'Makwanpur', 'Dang', 'Dhanusha', 'Parsa',
            'Palpa', 'Ilam', 'Gorkha', 'Syangja', 'Tanahun', 'Baglung', 'Mustang', 'Jumla',
        ])->sort()->values();

        $addresses = auth()->check() ? auth()->user()->addresses()->latest()->get() : collect();

        return view('checkout.index', compact('summary', 'zones', 'districts', 'addresses'));
    }

    public function shippingEstimate(Request $request): JsonResponse
    {
        $district = (string) $request->query('district', 'Kathmandu');
        $summary = $this->cartService->summary($district);

        return response()->json([
            'zone_name' => $summary['zone']?->localized('name') ?? __('Nationwide Delivery'),
            'estimated_days' => $summary['zone']?->estimated_days ?? '2-5 days',
            'shipping' => $summary['shipping'],
            'shipping_formatted' => $summary['shipping'] > 0 ? npr($summary['shipping']) : __('Free'),
            'total' => $summary['total'],
            'total_formatted' => npr($summary['total']),
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (auth()->check() && $request->boolean('save_address')) {
            Address::create([
                'user_id' => auth()->id(),
                'label' => 'Saved Checkout',
                'full_name' => $data['full_name'],
                'phone' => $data['phone'],
                'province' => $data['province'] ?? null,
                'district' => $data['district'],
                'municipality' => $data['municipality'],
                'ward_no' => $data['ward_no'] ?? null,
                'street_address' => $data['street_address'],
                'landmark' => $data['landmark'] ?? null,
            ]);
        }

        $order = $this->orderService->createFromCart($data);

        return match ($order->payment_method) {
            'esewa' => redirect()->route('payment.esewa.redirect', $order),
            'khalti' => redirect()->route('payment.khalti.redirect', $order),
            'bank_transfer' => redirect()->route('payment.bank.instructions', $order),
            default => redirect()->route('orders.confirmation', $order)->with('success', __('Order placed successfully!')),
        };
    }

    public function esewaRedirect(Order $order)
    {
        $payload = $this->esewa->buildPaymentPayload($order);

        return view('checkout.esewa-redirect', compact('order', 'payload'));
    }

    public function esewaSandbox(Order $order)
    {
        return view('checkout.esewa-sandbox', compact('order'));
    }

    public function esewaCallback(Request $request, Order $order): RedirectResponse
    {
        $result = $this->esewa->verifyCallback($order, $request->all());
        if ($result['verified']) {
            $this->orderService->markPaid($order, 'esewa', $result['transaction_id'], $result['payload'] ?? []);

            return redirect()->route('orders.confirmation', $order)->with('success', __('eSewa payment verified successfully!'));
        }

        return redirect()->route('orders.confirmation', $order)->with('error', $result['message'] ?? __('eSewa verification failed.'));
    }

    public function esewaFailure(Order $order): RedirectResponse
    {
        $order->update(['payment_status' => 'failed']);

        return redirect()->route('orders.confirmation', $order)->with('error', __('eSewa payment was cancelled or failed.'));
    }

    public function khaltiRedirect(Order $order): RedirectResponse
    {
        $res = $this->khalti->initiate($order);
        if (! $res['ok']) {
            return redirect()->route('orders.confirmation', $order)->with('error', $res['message']);
        }

        return redirect()->away($res['payment_url']);
    }

    public function khaltiSandbox(Request $request, Order $order)
    {
        $pidx = (string) $request->query('pidx', $order->latestPayment?->reference_id);

        return view('checkout.khalti-sandbox', compact('order', 'pidx'));
    }

    public function khaltiCallback(Request $request, Order $order): RedirectResponse
    {
        $pidx = (string) ($request->query('pidx') ?? $request->input('pidx') ?? $order->latestPayment?->reference_id);
        $result = $this->khalti->verify($order, $pidx, $request->all());

        if ($result['verified']) {
            $this->orderService->markPaid($order, 'khalti', $result['transaction_id'], $result['payload'] ?? []);

            return redirect()->route('orders.confirmation', $order)->with('success', __('Khalti payment verified successfully!'));
        }

        $order->update(['payment_status' => 'failed']);

        return redirect()->route('orders.confirmation', $order)->with('error', $result['message'] ?? __('Khalti verification failed.'));
    }

    public function bankInstructions(Order $order)
    {
        $bank = config('pustaksansar.payments.bank');

        return view('checkout.bank-transfer', compact('order', 'bank'));
    }

    public function bankProofSubmit(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'reference_id' => ['required', 'string', 'max:120'],
            'proof_image' => ['nullable', 'image', 'max:4096'],
            'bank_note' => ['nullable', 'string', 'max:500'],
        ]);

        $this->bankTransfer->submitProof(
            $order,
            $data['reference_id'],
            $request->file('proof_image'),
            $data['bank_note'] ?? null
        );

        return redirect()->route('orders.confirmation', $order)
            ->with('success', __('Payment reference submitted! Our team will verify it shortly.'));
    }

    public function confirmation(Order $order)
    {
        Gate::authorize('view', $order);
        $order->load(['items.book', 'latestPayment', 'shippingZone']);

        return view('checkout.confirmation', compact('order'));
    }

    public function track(Request $request)
    {
        $order = null;
        if ($orderNumber = $request->query('order_number')) {
            $order = Order::with(['items', 'latestPayment', 'shippingZone'])
                ->where('order_number', trim((string) $orderNumber))
                ->first();
        }

        return view('checkout.track', compact('order'));
    }

    public function invoice(Order $order)
    {
        Gate::authorize('view', $order);
        $order->load(['items', 'latestPayment', 'shippingZone']);

        $pdf = Pdf::loadView('pdf.invoice', compact('order'));

        return $pdf->download("PustakSansar-Invoice-{$order->order_number}.pdf");
    }
}
