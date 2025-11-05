<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;

// Admin Controllers
use App\Http\Controllers\Dashboard\PemesananController as AdminPemesananController;
use App\Http\Controllers\Dashboard\LayananController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\TestimoniController;
use App\Http\Controllers\Dashboard\DashboardController;

// Pengguna Controllers
use App\Http\Controllers\Pengguna\HomeController;
use App\Http\Controllers\Pengguna\PemesananController as PenggunaPemesananController;

// --------------------
// Redirect Root ke Login
// --------------------
Route::get('/', fn () => redirect('/login'));

// --------------------
// Admin Routes
// --------------------
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    // 🆕 Tambahkan route dashboard admin
    Route::get('/', function () {
        return view('welcome'); // Ganti 'welcome' jika punya view dashboard lain, misalnya 'admin.dashboard'
    })->name('dashboard');

    // Resource routes
    Route::resource('pemesanan', AdminPemesananController::class);
    Route::resource('layanan', LayananController::class);
    Route::resource('akun', UserController::class);
    Route::resource('testimoni', TestimoniController::class);
});

// --------------------
// Login & Register
// --------------------
Route::get('/login', fn () => view('auth.login'))->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $user = auth()->user();

        return match ($user->role) {
            // 🆕 Ubah redirect admin ke route dashboard
            'admin' => redirect()->route('admin.dashboard'),
            'pengguna' => redirect()->route('pengguna.home'),
            default => tap(Auth::logout(), fn () => back()->withErrors(['email' => 'Role tidak dikenali.']))
        };
    }

    return back()->withErrors(['email' => 'Email atau password salah.']);
})->name('login.process');

Route::get('/register', fn () => view('auth.register'))->name('register');

Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6|confirmed',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'role' => 'pengguna'
    ]);

    Auth::login($user);
    return redirect()->route('pengguna.home');
})->name('register.process');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// --------------------
// Pengguna Routes
// --------------------
Route::prefix('pengguna')->name('pengguna.')->middleware('auth')->group(function () {

    // Home pengguna (frontend)
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Pemesanan layanan oleh pengguna
    Route::get('/pesan/{layanan}', [PenggunaPemesananController::class, 'create'])
        ->name('pemesanan.create');

    Route::post('/pesan', [PenggunaPemesananController::class, 'store'])
        ->name('pemesanan.store');
});
