<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProductRatingController;
use App\Http\Controllers\NotificationController;

use App\Http\Middleware\EnsureCustomerIsAuthenticated;

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');


Route::get('/login_user', [CustomerController::class, 'showLoginForm'])->name('login_user');
Route::post('/login_user', [CustomerController::class, 'login'])->name('login_user_post');
Route::get('/register_user', [CustomerController::class, 'showRegistrationForm'])->name('register_user');
Route::post('/register_user', [CustomerController::class, 'store'])->name('store_user');

Route::middleware([EnsureCustomerIsAuthenticated::class])->group(function () {
    Route::get('/account/edit', [CustomerController::class, 'edit'])->name('account.edit');
    Route::post('/account/update', [CustomerController::class, 'update'])->name('account.update');
    Route::delete('/account/delete', [CustomerController::class, 'destroy'])->name('account.delete');
    Route::post('/logout_user', [CustomerController::class, 'logout'])->name('logout.user');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{productId}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update/{cartItemId}', [CartController::class, 'updateQuantity'])->name('cart.update'); // تحديث الكمية
    Route::delete('/cart/remove/{cartItemId}', [CartController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::get('/myorders', [OrderController::class, 'index'])->name('customer.orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'view'])->name('orders.view');
    Route::resource('comments', CommentController::class);

    // مسار عرض التعليقات الخاصة بالمنتج
    Route::get('product/{product}/comments', [CommentController::class, 'index'])->name('comments.index');
    // مسار إضافة تعليق
    Route::post('product/{product}/comments', [CommentController::class, 'store'])->name('comments.store');
    // مسار تعديل تعليق
    Route::get('comments/{comment}/edit', [CommentController::class, 'edit'])->name('comments.edit');
    Route::put('comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    // مسار حذف تعليق
    Route::delete('comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});

Route::get('/dashboard', [OrderController::class, 'showOrders'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// عرض قائمة المستخدمين
Route::get('/users', [UserController::class, 'index'])->name('users.index');

Route::get('/sections', [SectionController::class, 'index'])->name('section.index');
Route::get('/sections/add', [SectionController::class, 'addindex'])->name('section.addindex');
Route::post('/sections', [SectionController::class, 'store'])->name('sections.store');
Route::get('/sections/{section}/edit', [SectionController::class, 'edit'])->name('sections.edit');
Route::put('/sections/{section}', [SectionController::class, 'update'])->name('sections.update');
Route::delete('/sections/{section}', [SectionController::class, 'destroy'])->name('sections.destroy');

Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
Route::get('/suppliers/add', [SupplierController::class, 'create'])->name('suppliers.create');
Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
Route::get('/suppliers/{id}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit');
Route::put('/suppliers/{id}', [SupplierController::class, 'update'])->name('suppliers.update');
Route::delete('/suppliers/{id}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');


Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
Route::get('/branches/create', [BranchController::class, 'create'])->name('branches.create');

Route::post('/branches', [BranchController::class, 'store'])->name('branches.store');
Route::get('/branches/{id}/edit', [BranchController::class, 'edit'])->name('branches.edit');
Route::put('/branches/{id}', [BranchController::class, 'update'])->name('branches.update');
Route::delete('/branches/{id}', [BranchController::class, 'destroy'])->name('branches.destroy');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');

Route::get('/orderstatistics', [OrderController::class, 'statistics'])->name('order.statistics');

Route::get('/supplier-statistics', [SupplierController::class, 'statistics'])->name('supplier.statistics');

Route::post('/product-rating', [ProductRatingController::class, 'store'])
    ->middleware('auth:customer')
    ->name('ratings.store');

    Route::get('/contact', function () {
        return view('Home_componat.conectwithus');
    })->name('contact');

    Route::get('/about', function () {
        return view('Home_componat.about');
    })->name('about');

    Route::get('/category/{id}/products', [WelcomeController::class, 'showCategoryProducts'])->name('category.products');

    route::get('/comments',[CommentController::class,'show'])->name('show.comments') ;
    Route::delete('/comments/{id}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::get('/out-of-stock', [ProductController::class, 'outOfStock'])->name('out_of_stock');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');

require __DIR__.'/auth.php';
