<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PencarianController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\RiwayatController;

// Tambahan untuk admin CRUD
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;

// ============================
// Halaman utama
// ============================
Route::get('/', fn() => view('welcome'));

// ============================
// Dashboard User
// ============================
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');
});

// ============================
// Dashboard & CRUD Admin
// ============================
Route::middleware(['auth', 'admin']) // ganti 'admin' sesuai middleware yang kamu pakai
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', fn() => view('admin.dashboard'))->name('dashboard');

        Route::resource('products', ProductController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('orders', OrderController::class)->only(['index', 'show', 'update']);
    });
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/products', [ProductController::class, 'index'])->name('admin.products.index');
Route::get('/admin/products/create', [ProductController::class, 'create'])
    ->name('admin.products.create');
Route::post('/admin/products', [ProductController::class, 'store'])
    ->name('admin.products.store');
Route::get('/admin/orders', [OrderController::class, 'index'])->name('admin.orders.index');
Route::get('/admin/orders/{order}', [OrderController::class, 'show'])->name('admin.orders.show');
Route::put('/admin/orders/{order}', [OrderController::class, 'update'])->name('admin.orders.update');
Route::get('/admin/categories', [CategoryController::class, 'index'])->name('admin.categories.index');

// ============================
// Profil user
// ============================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

// ============================
// Halaman toko & produk
// ============================
Route::get('/toko-sepatu', fn() => view('toko_sepatu'));
Route::get('/sepatu', [ProdukController::class, 'index'])->name('sepatu.index');
Route::get('/produk/{id}', [ProdukController::class, 'show'])->name('produk.show');
Route::get('/riwayat/{id}', [CheckoutController::class, 'detail'])->name('riwayat.detail');
Route::get('/riwayat/{id}', [RiwayatController::class, 'show'])->name('riwayat.detail');

// ============================
// Keranjang
// ============================
Route::post('/keranjang/tambah', function (Request $request) {
    $produk = [
        'id' => $request->id,
        'nama' => $request->nama,
        'harga' => $request->harga,
        'gambar' => $request->gambar,
        'jumlah' => $request->jumlah,
    ];
    $keranjang = session()->get('keranjang', []);
    $keranjang[$produk['id']] = $produk;
    session()->put('keranjang', $keranjang);

    return redirect('/keranjang');
});

Route::post('/keranjang/update', function (Request $request) {
    $keranjang = session()->get('keranjang', []);

    if ($request->has('increase')) {
        $id = $request->input('increase');
        if (isset($keranjang[$id])) {
            $keranjang[$id]['jumlah']++;
        }
    } elseif ($request->has('decrease')) {
        $id = $request->input('decrease');
        if (isset($keranjang[$id]) && $keranjang[$id]['jumlah'] > 1) {
            $keranjang[$id]['jumlah']--;
        }
    } elseif ($request->has('hapus')) {
        $id = $request->input('hapus');
        unset($keranjang[$id]);
    }

    session(['keranjang' => $keranjang]);

    return redirect('/keranjang');
});

Route::get('/cari', [PencarianController::class, 'cari'])->name('pencarian');

Route::get('/keranjang', fn() => view('keranjang', ['keranjang' => session('keranjang', [])]));
Route::get('/keranjang/hapus/{id}', function ($id) {
    $keranjang = session()->get('keranjang', []);
    unset($keranjang[$id]);
    session(['keranjang' => $keranjang]);

    return redirect('/keranjang')->with('success', 'Produk berhasil dihapus.');
});

// ============================
// Checkout
// ============================
Route::get('/checkout', [CheckoutController::class, 'form']);
Route::post('/checkout', [CheckoutController::class, 'prosesCheckout']);
Route::get('/checkout/riwayat', [CheckoutController::class, 'riwayat']);
Route::get('/riwayat', [CheckoutController::class, 'riwayat']);
Route::get('/checkout/sukses/{id}', function ($id) {
    $pembelian = \App\Models\Pembelian::findOrFail($id);
    return view('checkout_sukses', compact('pembelian'));
})->name('checkout.sukses');

use Illuminate\Support\Facades\Auth;

// ============================
// Login & Logout
// ============================

// Halaman login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Proses login
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required','email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // Arahkan sesuai role
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('dashboard');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ]);
});

// Logout
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
})->name('logout');
