<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCategory;
use App\Models\Checkout;
use App\Models\SubscriptionPackageUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    // Request $reqs -> mengambil value data dari form/input
    public function register(Request $reqs)
    {
        // 1. Validasi
        $validateData = $reqs->validate([
            'name'     => ['required', 'min:3'],
            'email'    => ['required', 'email:rfc,dns', 'unique:users,email'],
            'password' => ['required', 'min:8', 'max:10', 'confirmed', Password::min(8)->max(10)->uncompromised() ]
        ], [
            // Teks error kustom
            'name.required'     => 'Nama harus diisi',
            'name.min'          => 'Nama minimal 3 karakter',
            'email.required'    => 'Email harus diisi',
            'email.unique'      => 'Email harus diisi dengan data yang belum terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min'      => 'Password minimal 8 karakter',
            'password.max'      => 'Password maksimal 10 karakter',
            'password.confirmed'  => 'Konfirmasi Password Tidak Sesuai Dengan Password yang diberikan '
        ]);

        // 2. Simpan data ke database
        $createAccount = User::create([
            'name'     => $validateData['name'],
            'email'    => $validateData['email'],
            'password' => Hash::make($validateData['password'])
        ]);

        // 3. Redirect setelah berhasil
        return redirect()->route('login')->with('success', 'Akun berhasil dibuat!');

        }

    public function login(Request $reqs){
        // 1. Validasi
        $validateData = $reqs->validate([
            'email'    => ['required'],
            'password' => ['required']
        ], [
            // Teks error kustom
            'email.required'    => 'Email harus diisi',
            'password.required' => 'Password harus diisi',
            'password.min'      => 'Password minimal 8 karakter',
            'password.max'      => 'Password maksimal 10 karakter'
        ]);

        // Cek autentikasi dengan Auth::attempt
        if (Auth::attempt($validateData)) {
            // Login Berhasil
            $reqs->session()->regenerate();
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Login Berhasil sebagai Admin');
            } else {
                return redirect()->route('home')->with('success', 'Login Berhasil');
            }
        }

        // Jika email atau password salah
        return redirect()->route('login')
            ->withErrors(['email' => 'Email atau Password yang Anda masukkan salah.'])
            ->withInput();
    }

    public function logout(Request $reqs){
        Auth::logout();
        $reqs->session()->invalidate();
        return redirect()->route('home')->with('success', 'Logout Berhasil');
    }

    public function adminDashboard()
    {
        // Stats
        $totalBooks = Book::count();
        $totalActiveSubscriptions = SubscriptionPackageUser::whereDate('expired_date', '>', today())->count();
        $totalCheckouts = Checkout::count();

        // Chart 1: Jumlah Buku di Tiap Kategori
        $bookCategories = BookCategory::latest()->limit(10)->withCount('books')->get();
        $labels = $bookCategories->pluck('name');
        $data = $bookCategories->pluck('books_count');

        // Chart 2: Jumlah Pembelian Buku Tahun Ini (per bulan)
        $monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlyCounts = Checkout::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->pluck('total', 'month');

        $monthlyCheckoutCounts = array_map(
            fn ($month) => (int) ($monthlyCounts[$month] ?? 0),
            range(1, 12)
        );

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalActiveSubscriptions',
            'totalCheckouts',
            'labels',
            'data',
            'monthLabels',
            'monthlyCheckoutCounts'
        ));
    }
}
