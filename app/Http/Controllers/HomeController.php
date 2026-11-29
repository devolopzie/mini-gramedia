<?php

namespace App\Http\Controllers;
use App\Models\Book;
use App\Models\BookCategory;
use App\Models\Checkout;
use App\Models\SubscriptionPackage;
use App\Models\SubscriptionPackageUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        // Ambil 3 paket langganan terbaru (sesuai Tugas 6: hanya 3 data, berurutan terbaru)
        $subscriptionPackages = SubscriptionPackage::latest()->take(3)->get();
        $latestBooks = Book::orderBy('created_at', 'desc')->take(3)->get();
        $freeBooks = Book::where('price', 0)->orderBy('created_at', 'desc')->take(3)->get();

        return view('home', compact('subscriptionPackages', 'latestBooks', 'freeBooks'));
    }

    public function search(Request $request)
    {
        $query = trim((string) $request->input('q', ''));

        $books = Book::with('bookCategory')
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($q) use ($query) {
                    $q->where('title', 'like', '%' . $query . '%')
                      ->orWhere('writer', 'like', '%' . $query . '%');
                });
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('search_result', compact('books', 'query'));
    }

    // Tugas 6b: Halaman daftar buku berdasarkan kategori
    public function categoryBooks(Request $request, $id){
        $category = BookCategory::findOrFail($id);

        // Query buku berdasarkan kategori
        $query = Book::where('book_category_id', $id);

        // Search berdasarkan judul atau penulis
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('writer', 'like', '%' . $search . '%');
            });
        }

        // Sort buku (opsional)
        $sort = $request->get('sort', 'terbaru');
        if ($sort == 'termurah') {
            $query->orderBy('price', 'asc');
        } elseif ($sort == 'termahal') {
            $query->orderBy('price', 'desc');
        } else {
            // default: terbaru
            $query->orderBy('created_at', 'desc');
        }

        $books = $query->get();

        return view('category-books', compact('category', 'books', 'sort'));
    }

    // Halaman detail paket langganan & daftar buku yang tertaut
    public function packageDetail(Request $request, $id){
        $package = SubscriptionPackage::findOrFail($id);

        // Query buku yang tertaut pada paket langganan ini
        $query = Book::whereHas('subscriptionPackageBooks', function($q) use ($id) {
            $q->where('subscription_package_id', $id);
        })->with('bookCategory');

        // Search berdasarkan judul buku pada paket langganan
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('title', 'like', '%' . $search . '%');
        }

        $books = $query->get();

        return view('user.subscription-package.show', compact('package', 'books'));
    }

    // Halaman pembayaran / checkout QR code paket langganan
    public function packageCheckout($id){
        $package = SubscriptionPackage::findOrFail($id);
        $subscriptionPackage = $package;

        return view('user.subscription-package.checkout', compact('package', 'subscriptionPackage'));
    }

    // Proses konfirmasi pembayaran: mendeteksi siapa user yang beli dan mengambil ID paket
    public function processPayment(Request $request, $id){
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk menyelesaikan pembayaran.');
        }

        // 2. Mendeteksi siapa yang membeli (ID User yang sedang login)
        $userId = Auth::id();

        // 3. Mengambil data paket langganan berdasarkan ID
        $package = SubscriptionPackage::findOrFail($id);

        // 4. Hitung masa berlaku langganan (30 hari dari sekarang)
        $expiredDate = now()->addDays(30)->toDateString();

        // 5. Simpan data langganan user ke tabel subscription_package_users
        SubscriptionPackageUser::create([
            'user_id' => $userId, // Mendeteksi siapa yang membelinya
            'subscription_package_id' => $id, // Mengambil ID paket yang dibeli
            'expired_date' => $expiredDate,
        ]);

        return redirect()->route('home')->with('success', 'Pembayaran berhasil! Anda telah resmi berlangganan paket ' . $package->name . ' selama 30 hari.');
    }

    // Halaman profil user + riwayat pembelian paket & buku
    public function profile(){
        $user = Auth::user();

        $subscriptionHistory = SubscriptionPackageUser::with('subscriptionPackage')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $activeSubscriptionCount = $subscriptionHistory
            ->filter(fn ($item) => \Carbon\Carbon::parse($item->expired_date)->isFuture())
            ->count();

        $checkouts = Checkout::with(['checkoutBooks.book', 'checkoutBooks.subscriptionPackage'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $bookCount = $checkouts
            ->sum(fn ($checkout) => $checkout->checkoutBooks->sum('total_book'));

        return view('user.profile.index', compact(
            'user',
            'subscriptionHistory',
            'activeSubscriptionCount',
            'checkouts',
            'bookCount'
        ));
    }
}
