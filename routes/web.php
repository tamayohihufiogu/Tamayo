<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ConfirmPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

use App\Http\Controllers\UserController;
use App\Http\Controllers\ReviewController;

use App\Models\Product;

Route::view("/", "about")->name('welcome');
Route::get("/tienda", [ProductController::class , "welcome"])->name('tienda');
Route::get("/producto/{id}", [ProductController::class , "showDetails"])->name('product.details');

// Custom auth routes with better control
Route::get("login", [LoginController::class , "showLoginForm"])->name("login");
Route::post("login", [LoginController::class , "login"]);
Route::match (["get", "post"], "logout", [LoginController::class , "logout"])
    ->name("logout")
    ->middleware(["auth", "security:logout"]);

Route::get("register", [
    RegisterController::class ,
    "showRegistrationForm",
])->name("register");
Route::post("register", [RegisterController::class , "register"]);

Route::get("password/reset", [
    ForgotPasswordController::class ,
    "showLinkRequestForm",
])->name("password.request");
Route::post("password/email", [
    ForgotPasswordController::class ,
    "sendResetLinkEmail",
])->name("password.email");
Route::get("password/reset/{token}", [
    ResetPasswordController::class ,
    "showResetForm",
])->name("password.reset");
Route::post("password/reset", [ResetPasswordController::class , "reset"])->name(
    "password.update",
);
Route::get("password/confirm", [
    ConfirmPasswordController::class ,
    "showConfirmForm",
])->name("password.confirm");
Route::post("password/confirm", [ConfirmPasswordController::class , "confirm"]);

Route::middleware(["auth", "security:auth"])->group(function () {
    Route::get("/home", [HomeController::class , "index"])->name("home");

    // Rutas de productos
    Route::resource("products", ProductController::class)->except([
        "show",
        "update",
    ]);
    
    // Rutas del Carrito
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('cart.index');
        Route::post('/add/{product}', [CartController::class, 'add'])->name('cart.add');
        Route::patch('/update/{id}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    });

    // Rutas de Checkout
    Route::prefix('checkout')->group(function () {
        Route::get('/', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/stripe', [CheckoutController::class, 'processStripe'])->name('checkout.stripe');
        Route::post('/paypal', [CheckoutController::class, 'processPayPal'])->name('checkout.paypal');
        Route::get('/success', [CheckoutController::class, 'success'])->name('checkout.success');
        Route::get('/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');
        Route::get('/print', [CheckoutController::class, 'printReceipt'])->name('checkout.print');
    });

    // Rutas del Historial de Compras
    Route::get('/mis-compras', [\App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');
    Route::get('/mis-compras/{order}', [\App\Http\Controllers\OrderController::class, 'show'])->name('orders.show');

    // Validar comentarios
    Route::post('/producto/{id}/review', [ReviewController::class, 'store'])->name('product.review.store');
    
    Route::get("productos", [ProductController::class , "index"])->name(
        "productos.index",
    );
    Route::get("productos/agregar", [ProductController::class , "create"])->name(
        "productos.create",
    );
    Route::get("products/data", [ProductController::class , "dataTable"])->name(
        "products.data",
    );
    Route::get("products/{product}/download-image", [
        ProductController::class ,
        "downloadImage",
    ])->name("products.download-image");

    // Rutas de empresas
    Route::resource('companies', CompanyController::class)->except(['show', 'update']);
    Route::get('companies/data', [CompanyController::class , 'dataTable'])->name('companies.data');

    // Rutas de usuarios (Solo Admin)
    Route::middleware(["role:admin"])->group(function () {
            Route::resource("users", UserController::class)->except([
                "show",
                "update",
            ]);
            Route::get("users/data", [UserController::class , "dataTable"])->name(
                "users.data",
            );
            Route::get("users/{user}/download-avatar", [
                UserController::class ,
                "downloadAvatar",
            ])->name("users.download-avatar");
        }
        );
    });
