<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Pages (Guest)
|--------------------------------------------------------------------------
*/
use App\Livewire\HomePage;
use App\Livewire\CatalogPage;
use App\Livewire\ProductDetailPage;

/*
|--------------------------------------------------------------------------
| Auth Pages
|--------------------------------------------------------------------------
*/
use App\Livewire\LoginPage;
use App\Livewire\RegisterPage;

/*
|--------------------------------------------------------------------------
| User Pages
|--------------------------------------------------------------------------
*/
use App\Livewire\CartPage;
use App\Livewire\CheckoutPage;
use App\Livewire\UserDashboard;
use App\Livewire\UserProfile;
use App\Livewire\UserOrders;

/*
|--------------------------------------------------------------------------
| Payment Pages (Livewire)
|--------------------------------------------------------------------------
*/
use App\Livewire\PaymentSuccessPage;
use App\Livewire\PaymentFailedPage;

/*
|--------------------------------------------------------------------------
| Admin Pages
|--------------------------------------------------------------------------
*/
use App\Livewire\Admin\AdminDashboard;
use App\Livewire\Admin\ProductManagement;
use App\Livewire\Admin\CategoryManagement;
use App\Livewire\Admin\UserManagement;
use App\Livewire\Admin\OrderManagement;
use App\Livewire\Admin\VoucherManagement;

/*
|--------------------------------------------------------------------------
| Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\PaymentController;


/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', HomePage::class)->name('home');
Route::get('/catalog', CatalogPage::class)->name('catalog');
Route::get('/product/{id}', ProductDetailPage::class)->name('product.detail');


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/login', LoginPage::class)->name('login');
Route::get('/register', RegisterPage::class)->name('register');

Route::post('/logout', function () {
    auth()->logout();
    return redirect()->route('home');
})->name('logout');


/*
|--------------------------------------------------------------------------
| USER ROUTES (Only for Logged in Users)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/cart', CartPage::class)->name('cart');
    Route::get('/checkout', CheckoutPage::class)->name('checkout');

    // ✔ ROUTE MIDTRANS
    Route::post('/payment/process', [PaymentController::class, 'process'])
        ->name('payment.process');

    Route::post('/payment/notification', [PaymentController::class, 'notification'])
        ->name('payment.notification');

    Route::get('/payment/success', PaymentSuccessPage::class)->name('payment.success');
    Route::get('/payment/failed', PaymentFailedPage::class)->name('payment.failed');

    // USER DASHBOARD
    Route::prefix('dashboard')->group(function () {
        Route::get('/', UserDashboard::class)->name('user.dashboard');
        Route::get('/profile', UserProfile::class)->name('user.profile');
        Route::get('/orders', UserOrders::class)->name('user.orders');
    });

});


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (Only for Admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth']) // tambah middleware admin kalau ada
    ->prefix('admin')
    ->group(function () {

        Route::get('/', AdminDashboard::class)->name('admin.dashboard');

        Route::get('/products', ProductManagement::class)->name('admin.products');
        Route::get('/admin/categories/{id}', CategoryManagement::class);
        Route::get('/users', UserManagement::class)->name('admin.users');
        Route::get('/orders', OrderManagement::class)->name('admin.orders');
        Route::get('/vouchers', VoucherManagement::class)->name('admin.vouchers');
    });
