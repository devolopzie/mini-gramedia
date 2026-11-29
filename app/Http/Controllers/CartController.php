<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\SubscriptionPackage;
use App\Models\SubscriptionPackageUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $carts = Cart::with(['book', 'subscriptionPackage'])
            ->where('user_id', $userId)
            ->latest()
            ->get();

        // Paket langganan aktif milik pengguna
        $activePackageIds = SubscriptionPackageUser::where('user_id', $userId)
            ->whereDate('expired_date', '>', today())
            ->pluck('subscription_package_id');

        // Paket di keranjang yang belum dibeli pengguna
        $packageUserNotBought = $carts
            ->whereNotNull('subscription_package_id')
            ->pluck('subscription_package_id')
            ->unique()
            ->diff($activePackageIds)
            ->values();

        // Hitung harga tampilan dan status kebutuhan paket
        $carts->each(function ($cart) use ($packageUserNotBought) {
            $cart->display_price = $cart->subscriptionPackage
                ? $cart->subscriptionPackage->price
                : $cart->book->price;

            $cart->needs_package = $cart->subscription_package_id !== null
                && $packageUserNotBought->contains($cart->subscription_package_id);
        });

        $totalPrice = $carts->sum('display_price');

        return view('user.carts.index', compact('carts', 'totalPrice'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'purchase_option' => ['required'],
            'action' => ['nullable', 'in:add_to_cart,buy_now'],
        ], [
            'purchase_option.required' => 'Pilih opsi pembelian terlebih dahulu.',
        ]);

        $packageId = null;
        if (!in_array($request->purchase_option, ['satuan', 'none'], true)) {
            $package = SubscriptionPackage::findOrFail($request->purchase_option);
            $packageId = $package->id;
        }

        $cart = Cart::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'book_id' => $request->book_id,
            ],
            [
                'subscription_package_id' => $packageId,
            ]
        );

        if ($request->action === 'buy_now') {
            $request->merge([
                'selected_carts' => [$cart->id],
            ]);

            return app(CheckoutController::class)->store($request);
        }

        return redirect()->route('carts')->with('success', 'Buku berhasil ditambahkan ke keranjang.');
    }

    public function destroy(string $id)
    {
        Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return redirect()->route('carts')->with('success', 'Buku berhasil dihapus dari keranjang.');
    }
}
