<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\LetterTemplateController;
use App\Http\Controllers\NavigationItemController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TransparencyController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VillageInfoController;
use App\Http\Controllers\VillageOfficialController;
use App\Http\Controllers\VillageProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'beranda'])->name('beranda');

// Village Info (Public - bisa diakses tanpa login)
Route::get('/profil-desa', [VillageInfoController::class, 'profilDesa']);
Route::get('/pemerintah-desa', [VillageInfoController::class, 'pemerintahDesa']);
Route::get('/layanan-desa', [VillageInfoController::class, 'layananDesa']);
Route::get('/galeri-desa', [GalleryController::class, 'publicIndex']);
Route::get('/transparansi', [TransparencyController::class, 'publicIndex']);
// News (Admin only for manage; public detail)
Route::get('/admin/news', [NewsController::class, 'adminIndex'])->middleware(['auth', 'role:Admin']);
Route::get('/admin/news/create', [NewsController::class, 'create'])->middleware(['auth', 'role:Admin']);
Route::post('/admin/news', [NewsController::class, 'store'])->middleware(['auth', 'role:Admin']);
Route::get('/admin/news/{news}/edit', [NewsController::class, 'edit'])->middleware(['auth', 'role:Admin']);
Route::put('/admin/news/{news}', [NewsController::class, 'update'])->middleware(['auth', 'role:Admin']);
Route::delete('/admin/news/{news}', [NewsController::class, 'destroy'])->middleware(['auth', 'role:Admin']);
Route::get('/berita/{news}', [NewsController::class, 'show']);
Route::get('/berita', [NewsController::class, 'publicIndex']);

// Auth
Route::get('/login', [AuthController::class, 'loginView'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->middleware(['throttle:5,1']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/register', [AuthController::class, 'registerView']);
Route::post('/register', [AuthController::class, 'register'])->middleware(['throttle:10,1']);

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'role:Admin,User']);

// Resident
Route::get('/resident', [ResidentController::class, 'index'])->middleware(['auth', 'role:Admin']);
Route::get('/resident/print', [ResidentController::class, 'print'])->middleware(['auth', 'role:Admin']);
Route::get('/resident/statistik', [ResidentController::class, 'statistik'])->middleware(['auth', 'role:Admin']);
Route::get('/resident/statistik/export', [ResidentController::class, 'statistikExport'])->middleware(['auth', 'role:Admin']);
Route::get('/resident/create', [ResidentController::class, 'create'])->middleware(['auth', 'role:Admin']);
Route::post('/resident', [ResidentController::class, 'store'])->middleware(['auth', 'role:Admin']);
Route::post('/resident/import', [ResidentController::class, 'import'])->middleware(['auth', 'role:Admin']);
Route::get('/resident/import/sample', [ResidentController::class, 'importSample'])->middleware(['auth', 'role:Admin']);
Route::get('/resident/{id}/edit', [ResidentController::class, 'edit'])->middleware(['auth', 'role:Admin']);
Route::put('/resident/{id}', [ResidentController::class, 'update'])->middleware(['auth', 'role:Admin']);
Route::delete('/resident/{id}', [ResidentController::class, 'destroy'])->middleware(['auth', 'role:Admin']);

// User Accounts
Route::get('/account-list', [UserController::class, 'account_list_view'])->middleware(['auth', 'role:Admin']);
Route::get('/account-request', [UserController::class, 'account_request_view'])->middleware(['auth', 'role:Admin']);
Route::post('/user/{id}/approve-simple', [AuthController::class, 'approveSimple'])->middleware(['auth', 'role:Admin']);
Route::get('/user/{id}/approve', [AuthController::class, 'approveView'])->middleware(['auth', 'role:Admin']);
Route::post('/user/{id}/approve', [AuthController::class, 'approve'])->middleware(['auth', 'role:Admin']);
Route::post('/user/{id}/reject', [AuthController::class, 'reject'])->middleware(['auth', 'role:Admin']);

// Profile
Route::get('/profile', [UserController::class, 'profile_view'])->middleware(['auth', 'role:Admin,User']);
Route::put('/profile', [UserController::class, 'update_profile'])->middleware(['auth', 'role:Admin,User']);

// Change Password
Route::get('/change-password', [UserController::class, 'change_password_view'])->middleware(['auth', 'role:Admin,User']);
Route::post('/change-password', [UserController::class, 'change_password'])->middleware(['auth', 'role:Admin,User']);

// complaint - User
Route::get('/complaint', [ComplaintController::class, 'index'])->middleware(['auth', 'role:User']);
Route::get('/complaint/create', [ComplaintController::class, 'create'])->middleware(['auth', 'role:User']);
Route::post('/complaint', [ComplaintController::class, 'store'])->middleware(['auth', 'role:User']);
Route::get('/complaint/{id}', [ComplaintController::class, 'show'])->middleware(['auth', 'role:User']);
Route::post('/complaint/{id}/message', [ComplaintController::class, 'reply'])->middleware(['auth', 'role:User']);
Route::get('/complaint/{id}/edit', [ComplaintController::class, 'edit'])->middleware(['auth', 'role:User']);
Route::put('/complaint/{id}', [ComplaintController::class, 'update'])->middleware(['auth', 'role:User']);
Route::delete('/complaint/{id}', [ComplaintController::class, 'destroy'])->middleware(['auth', 'role:User']);

// complaint - Admin
Route::get('/admin/complaint', [ComplaintController::class, 'adminIndex'])->middleware(['auth', 'role:Admin']);
Route::get('/admin/complaint/{id}', [ComplaintController::class, 'adminShow'])->middleware(['auth', 'role:Admin']);
Route::post('/admin/complaint/{id}/status', [ComplaintController::class, 'updateStatus'])->middleware(['auth', 'role:Admin']);
Route::post('/admin/complaint/{id}/message', [ComplaintController::class, 'reply'])->middleware(['auth', 'role:Admin']);
Route::delete('/admin/complaint/{id}', [ComplaintController::class, 'destroy'])->middleware(['auth', 'role:Admin']);

// Layanan Surat (Admin)
Route::get('/admin/surat', [LetterTemplateController::class, 'index'])->middleware(['auth', 'role:Admin']);
Route::get('/admin/surat/create', [LetterTemplateController::class, 'create'])->middleware(['auth', 'role:Admin']);
Route::post('/admin/surat', [LetterTemplateController::class, 'store'])->middleware(['auth', 'role:Admin']);
Route::post('/admin/surat/convert-docx', [LetterTemplateController::class, 'convertDocx'])->middleware(['auth', 'role:Admin']);
Route::post('/admin/surat/pratinjau', [LetterTemplateController::class, 'previewDraft'])->middleware(['auth', 'role:Admin']);
Route::get('/admin/surat/penduduk', [LetterTemplateController::class, 'residents'])->middleware(['auth', 'role:Admin']);
Route::get('/admin/surat/{template}/preview', [LetterTemplateController::class, 'preview'])->middleware(['auth', 'role:Admin']);
Route::post('/admin/surat/{template}/render', [LetterTemplateController::class, 'render'])->middleware(['auth', 'role:Admin']);
Route::get('/admin/surat/{template}/edit', [LetterTemplateController::class, 'edit'])->middleware(['auth', 'role:Admin']);
Route::put('/admin/surat/{template}', [LetterTemplateController::class, 'update'])->middleware(['auth', 'role:Admin']);
Route::delete('/admin/surat/{template}', [LetterTemplateController::class, 'destroy'])->middleware(['auth', 'role:Admin']);

// Search
Route::get('/search', [SearchController::class, 'search'])->middleware(['auth', 'role:Admin,User']);

// Finance (Admin-only)
Route::get('/finance/income', [FinanceController::class, 'incomeIndex'])->middleware(['auth', 'role:Admin']);
Route::post('/finance/income', [FinanceController::class, 'storeIncome'])->middleware(['auth', 'role:Admin']);
Route::delete('/finance/income/{id}', [FinanceController::class, 'deleteIncome'])->middleware(['auth', 'role:Admin']);
Route::get('/finance/income/print', [FinanceController::class, 'printIncome'])->middleware(['auth', 'role:Admin']);
Route::get('/finance/expense', [FinanceController::class, 'expenseIndex'])->middleware(['auth', 'role:Admin']);
Route::post('/finance/expense', [FinanceController::class, 'storeExpense'])->middleware(['auth', 'role:Admin']);
Route::delete('/finance/expense/{id}', [FinanceController::class, 'deleteExpense'])->middleware(['auth', 'role:Admin']);
Route::get('/finance/expense/print', [FinanceController::class, 'printExpense'])->middleware(['auth', 'role:Admin']);
Route::get('/kontak-operasional', [VillageInfoController::class, 'kontak']);

// Profil Desa & Perangkat Desa (Admin)
Route::get('/admin/profil-desa', [VillageProfileController::class, 'edit'])->middleware(['auth', 'role:Admin']);
Route::put('/admin/profil-desa', [VillageProfileController::class, 'update'])->middleware(['auth', 'role:Admin']);
Route::get('/admin/perangkat-desa', [VillageOfficialController::class, 'index'])->middleware(['auth', 'role:Admin']);
Route::get('/admin/perangkat-desa/create', [VillageOfficialController::class, 'create'])->middleware(['auth', 'role:Admin']);
Route::post('/admin/perangkat-desa', [VillageOfficialController::class, 'store'])->middleware(['auth', 'role:Admin']);
Route::get('/admin/perangkat-desa/{official}/edit', [VillageOfficialController::class, 'edit'])->middleware(['auth', 'role:Admin']);
Route::put('/admin/perangkat-desa/{official}', [VillageOfficialController::class, 'update'])->middleware(['auth', 'role:Admin']);
Route::delete('/admin/perangkat-desa/{official}', [VillageOfficialController::class, 'destroy'])->middleware(['auth', 'role:Admin']);

// Transparency / PPID (Admin)
Route::get('/admin/transparansi', [TransparencyController::class, 'adminIndex'])->middleware(['auth', 'role:Admin']);
Route::get('/admin/transparansi/create', [TransparencyController::class, 'create'])->middleware(['auth', 'role:Admin']);
Route::post('/admin/transparansi', [TransparencyController::class, 'store'])->middleware(['auth', 'role:Admin']);
Route::get('/admin/transparansi/{document}/edit', [TransparencyController::class, 'edit'])->middleware(['auth', 'role:Admin']);
Route::put('/admin/transparansi/{document}', [TransparencyController::class, 'update'])->middleware(['auth', 'role:Admin']);
Route::delete('/admin/transparansi/{document}', [TransparencyController::class, 'destroy'])->middleware(['auth', 'role:Admin']);

// Gallery (Admin)
Route::get('/admin/gallery', [GalleryController::class, 'adminIndex'])->middleware(['auth', 'role:Admin']);
Route::get('/admin/gallery/create', [GalleryController::class, 'create'])->middleware(['auth', 'role:Admin']);
Route::post('/admin/gallery', [GalleryController::class, 'store'])->middleware(['auth', 'role:Admin']);
Route::get('/admin/gallery/{gallery}/edit', [GalleryController::class, 'edit'])->middleware(['auth', 'role:Admin']);
Route::put('/admin/gallery/{gallery}', [GalleryController::class, 'update'])->middleware(['auth', 'role:Admin']);
Route::delete('/admin/gallery/{gallery}', [GalleryController::class, 'destroy'])->middleware(['auth', 'role:Admin']);

// Navigation (Admin)
Route::get('/admin/navigasi', [NavigationItemController::class, 'index'])->middleware(['auth', 'role:Admin']);
Route::get('/admin/navigasi/create', [NavigationItemController::class, 'create'])->middleware(['auth', 'role:Admin']);
Route::post('/admin/navigasi', [NavigationItemController::class, 'store'])->middleware(['auth', 'role:Admin']);
Route::get('/admin/navigasi/{navigation}/edit', [NavigationItemController::class, 'edit'])->middleware(['auth', 'role:Admin']);
Route::put('/admin/navigasi/{navigation}', [NavigationItemController::class, 'update'])->middleware(['auth', 'role:Admin']);
Route::delete('/admin/navigasi/{navigation}', [NavigationItemController::class, 'destroy'])->middleware(['auth', 'role:Admin']);

// Homepage content (Admin)
Route::get('/admin/beranda', [HomepageController::class, 'index'])->middleware(['auth', 'role:Admin']);
Route::put('/admin/beranda', [HomepageController::class, 'update'])->middleware(['auth', 'role:Admin']);
Route::get('/admin/beranda/rute/create', [HomepageController::class, 'createStop'])->middleware(['auth', 'role:Admin']);
Route::post('/admin/beranda/rute', [HomepageController::class, 'storeStop'])->middleware(['auth', 'role:Admin']);
Route::get('/admin/beranda/rute/{stop}/edit', [HomepageController::class, 'editStop'])->middleware(['auth', 'role:Admin']);
Route::put('/admin/beranda/rute/{stop}', [HomepageController::class, 'updateStop'])->middleware(['auth', 'role:Admin']);
Route::delete('/admin/beranda/rute/{stop}', [HomepageController::class, 'destroyStop'])->middleware(['auth', 'role:Admin']);
