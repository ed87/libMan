<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminMemberController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\ReturnBookController;
use App\Http\Controllers\BookSearchController;
use App\Http\Controllers\CataloguerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\MemberReservationController;
use App\Http\Controllers\AdminReservationController;

use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsCataloguer;
use App\Http\Middleware\IsMember;

Route::get('/', function () {
    return redirect('/login');
});

// ==========================================
// PUBLIC AUTHENTICATION ROUTES
// ==========================================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/catalog/search', [BookSearchController::class, 'index'])->name('books.search');
Route::get('/dashboard', [HomeController::class, 'index'])->middleware('auth')->name('dashboard');

// ==========================================
// PROTECTED ADMIN ROUTES
// ==========================================
Route::middleware(['auth', IsAdmin::class])->group(function () {
    
    // Admin Dashboard
    Route::get('/admin/admin_dashboard', function () {
        $totalBorrowed = \App\Models\Borrow::where('status', 'active')->count();
        $totalMembers = \App\Models\User::whereIn('role', ['member', 'Member'])->count();
        $availableBooks = \App\Models\Book::where('number_of_copies', '>', 0)->sum('number_of_copies');

        $totalBooks = $availableBooks + $totalBorrowed;
        $limit = request()->has('view_all') ? 15 : 5;

        // Eager load BOTH 'user' and 'book' so we can display their details in the modal
        $recentActivities = \App\Models\Borrow::with(['user', 'book'])
            ->orderBy('updated_at', 'desc')
            ->take($limit)
            ->get();

        // Count total borrows to know if we even need a "View All" button
        $totalActivityCount = \App\Models\Borrow::count();
        
        return view('admin.admin_dashboard', compact('totalBooks', 'totalMembers', 'totalBorrowed', 'availableBooks', 'recentActivities', 'totalActivityCount'));
    })->name('admin.admin_dashboard');

    // Member Management
    Route::get('/admin/members', [AdminMemberController::class, 'index'])->name('admin.members');
    Route::get('/admin/members/create', [AdminMemberController::class, 'create'])->name('admin.members.create');
    Route::post('/admin/members', [AdminMemberController::class, 'store'])->name('admin.members.store');
    
    // ======= ADDED FOR UPDATE FUNCTIONALITY =======
    Route::get('/admin/members/{id}/edit', [AdminMemberController::class, 'edit'])->name('admin.members.edit');
    Route::put('/admin/members/{id}', [AdminMemberController::class, 'update'])->name('admin.members.update');
    // ==============================================

    // Borrow Book Action Routing Architecture
    Route::get('/admin/borrows/create', [BorrowController::class, 'create'])->name('admin.borrows.create');
    Route::post('/admin/borrows', [BorrowController::class, 'store'])->name('admin.borrows.store');

    Route::get('/admin/returns', [ReturnBookController::class, 'index'])->name('admin.returns.index');
    Route::post('/admin/returns/{id}/process', [ReturnBookController::class, 'process'])->name('admin.returns.process');
    Route::get('/admin/reports', [ReportController::class, 'index'])->name('admin.reports');
    Route::get('/admin/reports/export', [ReportController::class, 'export'])->name('admin.reports.export');
    Route::get('/reservations', [AdminReservationController::class, 'index'])->name('admin.reservations.index');
    Route::delete('/admin/members/{id}', [AdminMemberController::class, 'destroy'])->name('admin.members.destroy');
});


// ==========================================
// PROTECTED CATALOGUER ROUTES
// ==========================================
Route::middleware(['auth', IsCataloguer::class])->group(function () {
    
    // Cataloguer Dashboard
    Route::get('/cataloguer/dashboard', function () {
        // Count total books in the database
        $totalBooks = \App\Models\Book::count();
        return view('cataloguer.dashboard', compact('totalBooks'));
    })->name('cataloguer.dashboard');

    // Add Book Management
    Route::get('/cataloguer/books/create', [BookController::class, 'create'])->name('cataloguer.books.create');
    Route::post('/cataloguer/books', [BookController::class, 'store'])->name('cataloguer.books.store');
    Route::get('/cataloguer/change-password', [CataloguerController::class, 'showChangePasswordForm'])->name('cataloguer.password.form');
    Route::put('/cataloguer/change-password', [CataloguerController::class, 'updatePassword'])->name('cataloguer.password.update');
});

// ==========================================
// PROTECTED MEMBER ROUTES
// ==========================================
Route::middleware(['auth', IsMember::class])->group(function () { // <--- 2. APPLIED HERE
    
    Route::get('/member/dashboard', function () {
        $totalBorrowed = \App\Models\Borrow::where('status', 'active')->count();
        $availableBooks = \App\Models\Book::where('number_of_copies', '>', 0)->sum('number_of_copies');
        $totalBooks = $availableBooks + $totalBorrowed;

        return view('member.dashboard', compact('totalBooks', 'availableBooks'));
    })->name('member.dashboard');

    Route::get('/member/reservations', [MemberReservationController::class, 'index'])->name('member.reservations.index');
    Route::post('/member/reservations', [MemberReservationController::class, 'store'])->name('member.reservations.store');
    Route::patch('/member/reservations/{id}/cancel', [MemberReservationController::class, 'cancel'])->name('member.reservations.cancel');
});