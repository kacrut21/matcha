<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KasirController; // Pastikan baris ini ada
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MenuAdminController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\AddOnController;
use App\Http\Controllers\ChatBotController;
use App\Http\Controllers\ShopeeOrderController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\CouponController;

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.attempt');
});

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');

Route::redirect('/', '/kasir');

// 1. Halaman Kasir (GET)
Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');

// Mockup: Kasir Flow V2 (dummy data, tanpa database)
Route::get('/kasir/mockup', function () {
    return view('kasir-mockup');
})->name('kasir.mockup');

// 2. Proses Simpan Transaksi (POST) -> INI YANG KURANG TADI
Route::post('/kasir/transaksi', [KasirController::class, 'store'])->name('kasir.store');

Route::get('/pengeluaran', [ExpenseController::class, 'index'])->name('pengeluaran.index');
Route::post('/pengeluaran', [ExpenseController::class, 'store'])->name('pengeluaran.store');
Route::delete('/pengeluaran/{id}', [ExpenseController::class, 'destroy'])->name('pengeluaran.destroy');

Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::delete('/laporan/{id}', [LaporanController::class, 'destroy'])->name('laporan.destroy');

Route::get('/api/check-member', [KasirController::class, 'checkMember'])->name('api.check-member');

Route::get('/shopee', [ShopeeOrderController::class, 'index'])->name('shopee.index');
Route::post('/shopee/store', [ShopeeOrderController::class, 'store'])->name('shopee.store');


// Group Route Admin
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', [AdminAuthController::class, 'redirectHome'])->name('admin.home');

    Route::middleware('role:executive')->group(function () {
        Route::get('/dashboard', [AdminAuthController::class, 'redirectHome'])->name('admin.dashboard');
        Route::resource('/users', AdminUserController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->names('admin.users');
        Route::resource('menus', MenuAdminController::class, ['as' => 'admin']);
        Route::resource('categories', ExpenseCategoryController::class, ['as' => 'admin']);
        Route::resource('coupons', CouponController::class, ['as' => 'admin'])
            ->only(['index', 'store', 'update', 'destroy']);
        Route::post('ingredients', [IngredientController::class, 'store'])->name('admin.ingredients.store');
        Route::put('ingredients/{ingredient}', [IngredientController::class, 'update'])->name('admin.ingredients.update');
        Route::delete('ingredients/{ingredient}', [IngredientController::class, 'destroy'])->name('admin.ingredients.destroy');
        Route::get('/menus/{id}/recipe', [RecipeController::class, 'index'])->name('admin.menus.recipe');
        Route::post('/menus/{id}/recipe', [RecipeController::class, 'store'])->name('admin.menus.recipe.store');
        Route::delete('/recipe/{id}', [RecipeController::class, 'destroy'])->name('admin.recipe.destroy');
        Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports.index');
        Route::get('/reports/export', [ReportController::class, 'exportExcel'])->name('admin.reports.export');
        Route::resource('/addons', AddOnController::class)->names('admin.addons');
        Route::get('/check-data', [ChatBotController::class, 'index'])->name('admin.chatbot');
        Route::post('/chatbot/ask', [ChatBotController::class, 'ask']);
    });

    Route::middleware('role:executive,staff')->group(function () {
        Route::get('ingredients', [IngredientController::class, 'index'])->name('admin.ingredients.index');
        Route::resource('/members', MemberController::class)->names('admin.members');
    });
});
