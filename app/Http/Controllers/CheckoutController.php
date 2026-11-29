<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Checkout;
use App\Models\CheckoutBook;
use App\Service\Midtrans\CallbackService;
use App\Service\Midtrans\CreateSnapTokenService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'selected_carts' => ['required', 'array', 'min:1'],
            'selected_carts.*' => ['required', 'exists:carts,id'],
        ], [
            'selected_carts.required' => 'Pilih minimal satu buku untuk checkout.',
        ]);

        $cartItems = Cart::whereIn('id', $request->selected_carts)
            ->with(['book', 'subscriptionPackage'])
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('carts')->with('error', 'Data keranjang kosong!');
        }

        $prices = $cartItems->mapWithKeys(fn ($row) => [
            $row->id => $row->subscriptionPackage
                ? (int) $row->subscriptionPackage->price
                : (int) $row->book->price,
        ]);

        $totalPrice = $prices->sum();
        $totalBooks = $cartItems->count();

        DB::beginTransaction();
        try {
            $checkout = Checkout::create([
                'user_id' => Auth::id(),
                'order_code' => 'ORD-' . now()->format('ymd') . '-' . strtoupper(Str::random(6)),
                'payment_method' => $totalPrice > 0 ? 'Midtrans' : 'Free',
                'total_books' => $totalBooks,
                'total_book_price' => $totalPrice,
                'total_price' => $totalPrice,
                'status' => $totalPrice > 0 ? 'pending' : 'paid',
                'paid_date' => $totalPrice > 0 ? null : now(),
            ]);

            foreach ($cartItems as $item) {
                CheckoutBook::create([
                    'checkout_id' => $checkout->id,
                    'book_id' => $item->book_id,
                    'subscription_package_id' => $item->subscription_package_id,
                    'price' => $prices[$item->id],
                    'total_book' => 1,
                ]);
            }

            Cart::whereIn('id', $cartItems->pluck('id'))
                ->where('user_id', Auth::id())
                ->delete();

            DB::commit();

            return redirect()->route('checkouts.show', $checkout->id);
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->route('carts')->with('error', 'Gagal memproses checkout: ' . $e->getMessage());
        }
    }

    public function show(string $id)
    {
        $checkout = Checkout::where('user_id', Auth::id())
            ->with(['checkoutBooks.book', 'checkoutBooks.subscriptionPackage', 'user'])
            ->findOrFail($id);

        $snapToken = $checkout->snap_token;
        $snapError = null;

        if ($checkout->status === 'pending' && $checkout->total_price > 0 && empty($snapToken)) {
            if (empty(config('midtrans.server_key')) || empty(config('midtrans.client_key'))) {
                $snapError = 'Konfigurasi Midtrans (MIDTRANS_SERVER_KEY & MIDTRANS_CLIENT_KEY) belum diisi di file .env.';
            } else {
                try {
                    $midtrans = new CreateSnapTokenService($checkout);
                    $snapToken = $midtrans->getSnapToken();
                    $checkout->update(['snap_token' => $snapToken]);
                } catch (\Throwable $e) {
                    $snapError = 'Gagal membuat Snap Token Midtrans: ' . $e->getMessage();
                }
            }
        }

        return view('user.checkouts.show', compact('checkout', 'snapToken', 'snapError'));
    }

    public function receive()
    {
        $callback = new CallbackService();

        if (!$callback->isSignatureKeyVerified()) {
            return response()->json([
                'error' => true,
                'message' => 'Signature key not verified',
            ], 403);
        }

        $checkout = $callback->getCheckout();

        if (!$checkout) {
            return response()->json([
                'error' => true,
                'message' => 'Order not found',
            ], 404);
        }

        if ($callback->isSuccess()) {
            $checkout->update([
                'status' => 'paid',
                'paid_date' => now(),
                'payment_method' => $callback->getPaymentType() ?? $checkout->payment_method,
            ]);
        } elseif ($callback->isExpire()) {
            $checkout->update([
                'status' => 'expired',
            ]);
        } elseif ($callback->isCancelled()) {
            $checkout->update([
                'status' => 'cancelled',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Notification successfully processed',
        ]);
    }

    public function struk(string $id)
    {
        $checkout = Checkout::where('user_id', Auth::id())
            ->with(['checkoutBooks.book', 'checkoutBooks.subscriptionPackage', 'user'])
            ->findOrFail($id);

        $pdf = Pdf::loadView('user.checkouts.pdf', compact('checkout'));

        return $pdf->download($checkout->order_code . '.pdf');
    }
}
