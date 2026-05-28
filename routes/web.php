<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VendorRequestController;
use App\Http\Controllers\Vendor\DashboardController as VendorDashboard;
use App\Http\Controllers\Vendor\ProductController as VendorProduct;
use App\Http\Controllers\Vendor\OrderController as VendorOrder;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Admin\VendorRequestController as AdminVendorRequest;
use App\Http\Controllers\Admin\ProductController as AdminProduct;

/*
|--------------------------------------------------------------------------
| ROUTES PUBLIQUES — accessibles par tout le monde (visiteurs inclus)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produits', [ProductController::class, 'index'])->name('products.index');
Route::get('/produits/{slug}', [ProductController::class, 'show'])->name('products.show');

/*
|--------------------------------------------------------------------------
| ROUTES AUTHENTIFICATION — générées par Breeze
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| ROUTES PROTÉGÉES — utilisateur connecté obligatoire
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'is_active'])->group(function () {

    // Dashboard principal (acheteur)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profil utilisateur
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profil', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Panier
    Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
    Route::post('/panier/ajouter/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/panier/retirer/{product}', [CartController::class, 'remove'])->name('cart.remove');

    // Commandes acheteur
    Route::get('/mes-commandes', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/mes-commandes/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/commander', [OrderController::class, 'store'])->name('orders.store');

    // Demande pour devenir vendeur
    Route::get('/devenir-vendeur', [VendorRequestController::class, 'create'])->name('vendor.request.create');
    Route::post('/devenir-vendeur', [VendorRequestController::class, 'store'])->name('vendor.request.store');

    /*
    |----------------------------------------------------------------------
    | ROUTES VENDEUR — rôle vendor obligatoire
    |----------------------------------------------------------------------
    */
    Route::middleware(['vendor'])->prefix('vendeur')->name('vendor.')->group(function () {

        // Dashboard vendeur
        Route::get('/dashboard', [VendorDashboard::class, 'index'])->name('dashboard');

        // Gestion des produits
        Route::get('/produits', [VendorProduct::class, 'index'])->name('products.index');
        Route::get('/produits/ajouter', [VendorProduct::class, 'create'])->name('products.create');
        Route::post('/produits', [VendorProduct::class, 'store'])->name('products.store');
        Route::get('/produits/{product}/modifier', [VendorProduct::class, 'edit'])->name('products.edit');
        Route::patch('/produits/{product}', [VendorProduct::class, 'update'])->name('products.update');
        Route::delete('/produits/{product}', [VendorProduct::class, 'destroy'])->name('products.destroy');

        // Gestion des commandes reçues
        Route::get('/commandes', [VendorOrder::class, 'index'])->name('orders.index');
        Route::get('/commandes/{order}', [VendorOrder::class, 'show'])->name('orders.show');
        Route::patch('/commandes/{order}/statut', [VendorOrder::class, 'updateStatus'])->name('orders.updateStatus');
    });

    /*
    |----------------------------------------------------------------------
    | ROUTES ADMIN — rôle admin obligatoire
    |----------------------------------------------------------------------
    */
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {

        // Dashboard admin
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        // Gestion des utilisateurs
        Route::get('/utilisateurs', [AdminUser::class, 'index'])->name('users.index');
        Route::patch('/utilisateurs/{user}/bloquer', [AdminUser::class, 'toggleActive'])->name('users.toggleActive');

        // Validation des demandes vendeur
        Route::get('/demandes-vendeur', [AdminVendorRequest::class, 'index'])->name('vendor_requests.index');
        Route::get('/demandes-vendeur/{vendorRequest}', [AdminVendorRequest::class, 'show'])->name('vendor_requests.show');
        Route::patch('/demandes-vendeur/{vendorRequest}/approuver', [AdminVendorRequest::class, 'approve'])->name('vendor_requests.approve');
        Route::patch('/demandes-vendeur/{vendorRequest}/rejeter', [AdminVendorRequest::class, 'reject'])->name('vendor_requests.reject');

        // Modération des produits
        Route::get('/produits', [AdminProduct::class, 'index'])->name('products.index');
        Route::patch('/produits/{product}/visibilite', [AdminProduct::class, 'toggleActive'])->name('products.toggleActive');
    });
});
