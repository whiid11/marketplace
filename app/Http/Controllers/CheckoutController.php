<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Models\Order;
use App\Models\Voucher;
use App\Services\CartService;
use App\Services\CheckoutService;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Stripe;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CheckoutService $checkoutService
    ) {}

    public function index()
    {
        $user = auth()->user();
        $summary = $this->cartService->getSummary($user);

        if ($summary['items']->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        if ($summary['has_stock_issues']) {
            return redirect()->route('cart.index')->with('error', 'Beberapa produk melebihi stok tersedia. Mohon sesuaikan jumlah terlebih dahulu.');
        }

        $shippingOptions = CheckoutService::SHIPPING_OPTIONS;
        $freeShippingThreshold = CheckoutService::FREE_SHIPPING_THRESHOLD;
        $paymentMethods = PaymentMethod::cases();
        $stripeEnabled = ! empty(config('services.stripe.secret'));

        $availableVouchers = Voucher::where('is_active', true)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->get();

        return view('checkout.index', array_merge($summary, compact(
            'user',
            'shippingOptions',
            'freeShippingThreshold',
            'paymentMethods',
            'stripeEnabled',
            'availableVouchers'
        )));
    }

    /**
     * Validate a voucher code against current cart subtotal via AJAX.
     */
    public function applyVoucher(Request $request)
    {
        $request->validate([
            'voucher_code' => ['required', 'string', 'max:50'],
        ]);

        $summary = $this->cartService->getSummary(auth()->user());
        $code = strtoupper(trim($request->input('voucher_code')));
        $voucher = Voucher::where('code', $code)->first();

        if (! $voucher) {
            return response()->json(['valid' => false, 'message' => 'Kode voucher tidak ditemukan.'], 422);
        }

        if ($error = $voucher->validationError($summary['subtotal'])) {
            return response()->json(['valid' => false, 'message' => $error], 422);
        }

        $discount = $voucher->calculateDiscount($summary['subtotal']);

        return response()->json([
            'valid' => true,
            'code' => $voucher->code,
            'name' => $voucher->name,
            'discount' => $discount,
            'formatted_discount' => Money::format($discount),
            'message' => "Voucher {$voucher->code} berhasil diterapkan!",
        ]);
    }

    public function store(Request $request)
    {
        $allowedPayments = PaymentMethod::values();
        if (empty(config('services.stripe.secret'))) {
            $allowedPayments = array_values(array_diff($allowedPayments, [PaymentMethod::STRIPE->value]));
        }

        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:120'],
            'recipient_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_postal_code' => ['nullable', 'string', 'max:20'],
            'shipping_method' => ['required', Rule::in(array_keys(CheckoutService::SHIPPING_OPTIONS))],
            'payment_method' => ['required', Rule::in($allowedPayments)],
            'voucher_code' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $order = $this->checkoutService->placeOrder(auth()->user(), $validated);

        if ($order->payment_method === PaymentMethod::STRIPE->value && ! empty(config('services.stripe.secret'))) {
            Stripe::setApiKey(config('services.stripe.secret'));

            $lineItems = $order->items->map(fn ($item) => [
                'price_data' => [
                    'currency' => 'idr',
                    'product_data' => [
                        'name' => $item->product_name,
                    ],
                    'unit_amount' => (int) round((float) $item->unit_price * 100),
                ],
                'quantity' => $item->quantity,
            ])->all();

            if ((float) $order->shipping_cost > 0) {
                $lineItems[] = [
                    'price_data' => [
                        'currency' => 'idr',
                        'product_data' => ['name' => 'Biaya Pengiriman'],
                        'unit_amount' => (int) round((float) $order->shipping_cost * 100),
                    ],
                    'quantity' => 1,
                ];
            }

            $session = StripeSession::create([
                'mode' => 'payment',
                'client_reference_id' => (string) $order->id,
                'line_items' => $lineItems,
                'success_url' => route('checkout.success', ['order' => $order->id]),
                'cancel_url' => route('orders.show', $order),
            ]);

            $order->update(['stripe_session_id' => $session->id]);

            return redirect()->away($session->url);
        }

        $message = $order->payment_method === PaymentMethod::COD->value
            ? "Pesanan {$order->order_number} berhasil dibuat! Penjual akan segera mengemas pesanan Anda."
            : "Pesanan {$order->order_number} berhasil dibuat! Silakan selesaikan pembayaran di bawah ini.";

        return redirect()->route('orders.show', $order)->with('success', $message);
    }

    public function success(Request $request)
    {
        if ($orderId = $request->query('order')) {
            $order = Order::where('id', $orderId)->where('user_id', auth()->id())->first();
            if ($order) {
                return redirect()->route('orders.show', $order)
                    ->with('success', 'Terima kasih! Pembayaran Anda sedang diverifikasi.');
            }
        }

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat!');
    }
}
