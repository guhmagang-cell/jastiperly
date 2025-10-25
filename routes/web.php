<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// Global Controllers
use App\Http\Controllers\{
    AuthenticationController,
    HomeController,
    AiapplicationController,
    ChartController,
    ComponentpageController,
    DashboardController,
    FormsController,
    InvoiceController,
    SettingsController,
    TableController,
    UsersController,
    BlogController,
    RoleandaccessController,
    CryptocurrencyController,
};

// Auth Controllers
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// ADMIN (Controller sudah dipisah per fitur)
use App\Http\Controllers\_admin\{
    DashboardController as AdminDashboardController,
    TransactionController as AdminTransactionController,
    UserController as AdminUserController,
    ProductController as AdminProductController,
    SettingController as AdminSettingController,
};

// FINANCE
use App\Http\Controllers\_finance\{
    DashboardController as FinanceDashboardController,
    TransactionController as FinanceTransactionController,
    CommissionController,
    PenitipController,
    RefundController,
    PengaturanController,
};

// SUPERADMIN
use App\Http\Controllers\_superadmin\SuperadminDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ------------------- AUTHENTICATION -------------------
Route::get('/login', [AuthenticatedSessionController::class, 'signIn'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'login']);
Route::post('/logout', [AuthenticatedSessionController::class, 'logout'])->name('logout');
Route::get('/register', [AuthenticatedSessionController::class, 'signUp']);

// Custom logout
Route::get('/logoutnih', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
});

// =========================== Landing Page ==============================
Route::get('/', function () {
    return redirect('/login');
});

// Redirect dashboard sesuai role
Route::get('/dashboard', function () {
    $user = Auth::user();
    return match ($user->role) {
        'admin' => redirect('/admin/dashboard'),
        'finance' => redirect('/finance/dashboard'),
        'superadmin' => redirect('/superadmin/dashboard'),
        default => view('dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';

// ======================================================================
// --------------------------- ADMIN ROUTES -----------------------------
Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('index');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Transaksi
    Route::prefix('transaksi')->name('transaksi.')->group(function () {
        Route::get('/', [AdminTransactionController::class, 'index'])->name('index');
        Route::get('/{id}', [AdminTransactionController::class, 'show'])->name('detail');
        Route::get('/{id}/edit', [AdminTransactionController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminTransactionController::class, 'update'])->name('update');
        Route::post('/{id}/approve', [AdminTransactionController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [AdminTransactionController::class, 'reject'])->name('reject');
    });

    // Users
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [AdminUserController::class, 'index'])->name('index');
        Route::get('/{id}', [AdminUserController::class, 'show'])->name('detail');
        Route::get('/{id}/edit', [AdminUserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminUserController::class, 'update'])->name('update');
        Route::post('/{id}/deactivate', [AdminUserController::class, 'deactivate'])->name('deactivate');
        Route::post('/{id}/verify', [AdminUserController::class, 'verify'])->name('verify');
        Route::post('/{id}/unverify', [AdminUserController::class, 'unverify'])->name('unverify');
        Route::delete('/{id}', [AdminUserController::class, 'destroy'])->name('destroy');
    });

    // Products
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', [AdminProductController::class, 'index'])->name('index');
        Route::get('/create', [AdminProductController::class, 'create'])->name('create');
        Route::post('/', [AdminProductController::class, 'store'])->name('store');
        Route::get('/download', [AdminProductController::class, 'download'])->name('download');
        Route::get('/{id}', [AdminProductController::class, 'show'])->name('detail');
        Route::get('/{id}/edit', [AdminProductController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminProductController::class, 'update'])->name('update');
        Route::patch('/{id}/validate', [AdminProductController::class, 'validateProduct'])->name('validate');
        Route::patch('/{id}/reject', [AdminProductController::class, 'reject'])->name('reject');
        Route::delete('/{id}', [AdminProductController::class, 'destroy'])->name('destroy');
    });

    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [AdminSettingController::class, 'index'])->name('index');
        Route::post('/profile', [AdminSettingController::class, 'updateProfile'])->name('updateProfile');
        Route::post('/password', [AdminSettingController::class, 'updatePassword'])->name('updatePassword');
    });

    Route::get('/profile', [AdminSettingController::class, 'profile'])->name('profile');
});

// ======================================================================
// ---------------------------- FINANCE ROUTES ---------------------------
Route::middleware(['auth', 'role:finance'])
    ->prefix('finance')
    ->name('finance.')
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [FinanceDashboardController::class, 'index'])->name('dashboard');
    Route::get('/', [FinanceDashboardController::class, 'index'])->name('index');

    // Transaksi
    Route::prefix('transactions')->name('transactions.')->group(function () {
        Route::get('/', [FinanceTransactionController::class, 'index'])->name('index');
        Route::delete('/buy/{id}', [FinanceTransactionController::class, 'destroyBuy'])->name('buy.destroy');
        Route::delete('/send/{id}', [FinanceTransactionController::class, 'destroySend'])->name('send.destroy');
    });

    // Komisi
    Route::prefix('commissions')->name('commissions.')->group(function () {
        Route::get('/', [CommissionController::class, 'index'])->name('index');
        Route::post('/{id}/validate', [CommissionController::class, 'validateCommission'])->name('validate');
        Route::delete('/{id}', [CommissionController::class, 'destroy'])->name('destroy');
    });

    // Penitip
    Route::get('/penitip', [PenitipController::class, 'index'])->name('penitip.index');

    // Refund
    Route::prefix('refunds')->name('refunds.')->group(function () {
        Route::get('/', [RefundController::class, 'index'])->name('index');
        Route::put('/{id}', [RefundController::class, 'updateRefund'])->name('update');
    });

    // Pengaturan
    Route::prefix('pengaturan')->name('pengaturan.')->group(function () {
        Route::get('/', [PengaturanController::class, 'index'])->name('index');
        Route::post('/update-profile', [PengaturanController::class, 'updateProfile'])->name('updateProfile');
        Route::post('/update-password', [PengaturanController::class, 'updatePassword'])->name('updatePassword');
        Route::post('/update-profile-image', [PengaturanController::class, 'updateProfileImage'])->name('updateProfileImage');
        Route::post('/update-id-card', [PengaturanController::class, 'updateIdCard'])->name('updateIdCard');
        Route::post('/update-passport', [PengaturanController::class, 'updatePassport'])->name('updatePassport');
    });
});

// ======================================================================
// -------------------------- SUPERADMIN ROUTES --------------------------
Route::middleware(['auth', 'role:superadmin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\_superadmin\SuperadminDashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::prefix('profile')->group(function () {
        Route::get('/', [\App\Http\Controllers\_superadmin\ProfileController::class, 'index'])->name('viewProfile');
        Route::post('/update', [\App\Http\Controllers\_superadmin\ProfileController::class, 'update'])->name('profile.update');
        Route::post('/password', [\App\Http\Controllers\_superadmin\ProfileController::class, 'updatePassword'])->name('profile.password');
    });

    // Users
    Route::prefix('users')->group(function () {
        Route::get('/', [\App\Http\Controllers\_superadmin\UserController::class, 'index'])->name('users.index');
        Route::get('/create', [\App\Http\Controllers\_superadmin\UserController::class, 'create'])->name('users.create');
        Route::post('/', [\App\Http\Controllers\_superadmin\UserController::class, 'store'])->name('users.store');
        Route::get('/export', [\App\Http\Controllers\_superadmin\UserController::class, 'export'])->name('users.export');
        Route::get('/{user}', [\App\Http\Controllers\_superadmin\UserController::class, 'show'])->name('users.show');
        Route::get('/{user}/edit', [\App\Http\Controllers\_superadmin\UserController::class, 'edit'])->name('users.edit');
        Route::put('/{user}', [\App\Http\Controllers\_superadmin\UserController::class, 'update'])->name('users.update');
        Route::delete('/{user}', [\App\Http\Controllers\_superadmin\UserController::class, 'destroy'])->name('users.destroy');
    });

    // Products
    Route::prefix('products')->group(function () {
        Route::get('/', [\App\Http\Controllers\_superadmin\ProductController::class, 'index'])->name('products.index');
        Route::get('/create', [\App\Http\Controllers\_superadmin\ProductController::class, 'create'])->name('products.create');
        Route::post('/', [\App\Http\Controllers\_superadmin\ProductController::class, 'store'])->name('products.store');
        Route::get('/{id}', [\App\Http\Controllers\_superadmin\ProductController::class, 'show'])->name('products.show');
        Route::get('/{id}/edit', [\App\Http\Controllers\_superadmin\ProductController::class, 'edit'])->name('products.edit');
        Route::put('/{id}', [\App\Http\Controllers\_superadmin\ProductController::class, 'update'])->name('products.update');
        Route::delete('/{id}', [\App\Http\Controllers\_superadmin\ProductController::class, 'destroy'])->name('products.destroy');
        Route::post('/{id}/validate', [\App\Http\Controllers\_superadmin\ProductController::class, 'validate'])->name('products.validate');
        Route::get('/export', [\App\Http\Controllers\_superadmin\ProductController::class, 'export'])->name('products.export');
    });

    // Transactions
    Route::prefix('transactions')->group(function () {
        Route::get('/', [\App\Http\Controllers\_superadmin\TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/export', [\App\Http\Controllers\_superadmin\TransactionController::class, 'export'])->name('transactions.export');
        Route::get('/{id}', [\App\Http\Controllers\_superadmin\TransactionController::class, 'show'])->name('transactions.show');
        Route::get('/{id}/edit', [\App\Http\Controllers\_superadmin\TransactionController::class, 'edit'])->name('transactions.edit');
        Route::put('/{id}', [\App\Http\Controllers\_superadmin\TransactionController::class, 'update'])->name('transactions.updateTransaction');
        Route::delete('/{id}', [\App\Http\Controllers\_superadmin\TransactionController::class, 'destroy'])->name('transactions.destroy');
    });

    // Refunds
    Route::prefix('refunds')->group(function () {
        Route::get('/', [\App\Http\Controllers\_superadmin\RefundController::class, 'index'])->name('refunds.index');
        Route::get('/export', [\App\Http\Controllers\_superadmin\RefundController::class, 'export'])->name('refunds.export');
        Route::get('/{id}', [\App\Http\Controllers\_superadmin\RefundController::class, 'show'])->name('refunds.show');
        Route::get('/{id}/edit', [\App\Http\Controllers\_superadmin\RefundController::class, 'edit'])->name('refunds.edit');
        Route::put('/{id}', [\App\Http\Controllers\_superadmin\RefundController::class, 'update'])->name('refunds.update');
        Route::delete('/{id}', [\App\Http\Controllers\_superadmin\RefundController::class, 'destroy'])->name('refunds.destroy');
    });

    // Settings
    Route::prefix('settings')->group(function () {
        Route::get('/', [\App\Http\Controllers\_superadmin\SettingController::class, 'index'])->name('settings.index');
        Route::post('/update', [\App\Http\Controllers\_superadmin\SettingController::class, 'update'])->name('settings.update');
        Route::post('/preference', [\App\Http\Controllers\_superadmin\SettingController::class, 'updatePreference'])->name('settings.preference');
        Route::post('/password', [\App\Http\Controllers\_superadmin\SettingController::class, 'updatePassword'])->name('settings.password');
    });

    // ♻️ Recycle Bin
    Route::prefix('recyclebin')->group(function () {
        Route::get('/', [\App\Http\Controllers\_superadmin\RecycleBinController::class, 'index'])->name('recyclebin.index');
        Route::post('/restore/{type}/{id}', [\App\Http\Controllers\_superadmin\RecycleBinController::class, 'restore'])->name('recyclebin.restore');
        Route::delete('/delete/{type}/{id}', [\App\Http\Controllers\_superadmin\RecycleBinController::class, 'destroy'])->name('recyclebin.destroy');
    });
});


// Custom logout fallback
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');


// -----------------------------------------------------------------------------------------------------------------
// =================================================================================================================

// ----------------------------------------- ROUTE LAMA (dibungkus auth) -------------------------------------------
Route::middleware(['auth'])->group(function () {

    Route::get('/', function () {
    return view('welcome'); // atau halaman utama kamu
})->name('index');

    // Home
    Route::controller(HomeController::class)->group(function () {
        Route::get('calendar', 'calendar')->name('calendar');
        Route::get('chatmessage', 'chatMessage')->name('chatMessage');
        Route::get('chatempty', 'chatempty')->name('chatempty');
        Route::get('email', 'email')->name('email');
        Route::get('error', 'error1')->name('error');
        Route::get('faq', 'faq')->name('faq');
        Route::get('gallery', 'gallery')->name('gallery');
        Route::get('kanban', 'kanban')->name('kanban');
        Route::get('pricing', 'pricing')->name('pricing');
        Route::get('termscondition', 'termsCondition')->name('termsCondition');
        Route::get('widgets', 'widgets')->name('widgets');
        Route::get('chatprofile', 'chatProfile')->name('chatProfile');
        Route::get('veiwdetails', 'veiwDetails')->name('veiwDetails');
        Route::get('blankPage', 'blankPage')->name('blankPage');
        Route::get('comingSoon', 'comingSoon')->name('comingSoon');
        Route::get('maintenance', 'maintenance')->name('maintenance');
        Route::get('starred', 'starred')->name('starred');
        Route::get('testimonials', 'testimonials')->name('testimonials');
    });

    // aiApplication
    Route::prefix('aiapplication')->controller(AiapplicationController::class)->group(function () {
        Route::get('/codegenerator', 'codeGenerator')->name('codeGenerator');
        Route::get('/codegeneratornew', 'codeGeneratorNew')->name('codeGeneratorNew');
        Route::get('/imagegenerator', 'imageGenerator')->name('imageGenerator');
        Route::get('/textgeneratornew', 'textGeneratorNew')->name('textGeneratorNew');
        Route::get('/textgenerator', 'textGenerator')->name('textGenerator');
        Route::get('/videogenerator', 'videoGenerator')->name('videoGenerator');
        Route::get('/voicegenerator', 'voiceGenerator')->name('voiceGenerator');
    });

    // Authentication UI
    Route::prefix('authentication')->controller(AuthenticationController::class)->group(function () {
        Route::get('/forgotpassword', 'forgotPassword')->name('forgotPassword');
        Route::get('/signin', 'signin')->name('signin');
        Route::get('/signup', 'signup')->name('signup');
    });

    // Chart
    Route::prefix('chart')->controller(ChartController::class)->group(function () {
        Route::get('/columnchart', 'columnChart')->name('columnChart');
        Route::get('/linechart', 'lineChart')->name('lineChart');
        Route::get('/piechart', 'pieChart')->name('pieChart');
    });

    // Componentpage
    Route::prefix('componentspage')->controller(ComponentpageController::class)->group(function () {
        Route::get('/alert', 'alert')->name('alert');
        Route::get('/avatar', 'avatar')->name('avatar');
        Route::get('/badges', 'badges')->name('badges');
        Route::get('/button', 'button')->name('button');
        Route::get('/calendar', 'calendar')->name('home.calendar');
        Route::get('/card', 'card')->name('card');
        Route::get('/carousel', 'carousel')->name('carousel');
        Route::get('/colors', 'colors')->name('colors');
        Route::get('/dropdown', 'dropdown')->name('dropdown');
        Route::get('/imageupload', 'imageUpload')->name('imageUpload');
        Route::get('/list', 'list')->name('list');
        Route::get('/pagination', 'pagination')->name('pagination');
        Route::get('/progress', 'progress')->name('progress');
        Route::get('/radio', 'radio')->name('radio');
        Route::get('/starrating', 'starRating')->name('starRating');
        Route::get('/switch', 'switch')->name('switch');
        Route::get('/tabs', 'tabs')->name('tabs');
        Route::get('/tags', 'tags')->name('tags');
        Route::get('/tooltip', 'tooltip')->name('tooltip');
        Route::get('/typography', 'typography')->name('typography');
        Route::get('/videos', 'videos')->name('videos');
    });

    // Forms
    Route::prefix('forms')->controller(FormsController::class)->group(function () {
        Route::get('/form-layout', 'formLayout')->name('formLayout');
        Route::get('/form-validation', 'formValidation')->name('formValidation');
        Route::get('/form', 'form')->name('form');
        Route::get('/wizard', 'wizard')->name('wizard');
    });

    // Invoice
    Route::prefix('invoice')->controller(InvoiceController::class)->group(function () {
        Route::get('/invoice-add', 'invoiceAdd')->name('invoiceAdd');
        Route::get('/invoice-edit', 'invoiceEdit')->name('invoiceEdit');
        Route::get('/invoice-list', 'invoiceList')->name('invoiceList');
        Route::get('/invoice-preview', 'invoicePreview')->name('invoicePreview');
    });

    // Table
    Route::prefix('table')->controller(TableController::class)->group(function () {
        Route::get('/tablebasic', 'tableBasic')->name('tableBasic');
        Route::get('/tabledata', 'tableData')->name('tableData');
    });

    // Blog
    Route::prefix('blog')->controller(BlogController::class)->group(function () {
        Route::get('/addBlog', 'addBlog')->name('addBlog');
        Route::get('/blog', 'blog')->name('blog');
        Route::get('/blogDetails', 'blogDetails')->name('blogDetails');
    });

    // Role & Access
    Route::prefix('roleandaccess')->controller(RoleandaccessController::class)->group(function () {
        Route::get('/assignRole', 'assignRole')->name('assignRole');
        Route::get('/roleAaccess', 'roleAaccess')->name('roleAaccess');
    });

    
});