<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Member\DashboardController as MemberDashboard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::prefix('admin')->middleware('auth:admin')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('admin.dashboard');
    
    // Books
    Route::get('/books', [AdminDashboard::class, 'books'])->name('admin.books');
    Route::get('/books/create', [AdminDashboard::class, 'createBook'])->name('admin.books.create');
    Route::post('/books', [AdminDashboard::class, 'storeBook'])->name('admin.books.store');
    Route::get('/books/{book}/edit', [AdminDashboard::class, 'editBook'])->name('admin.books.edit');
    Route::put('/books/{book}', [AdminDashboard::class, 'updateBook'])->name('admin.books.update');
    Route::delete('/books/{book}', [AdminDashboard::class, 'deleteBook'])->name('admin.books.delete');
    Route::post('/books/{book}/restore', [AdminDashboard::class, 'restoreBook'])->name('admin.books.restore');
    Route::delete('/books/{book}/force-delete', [AdminDashboard::class, 'forceDeleteBook'])->name('admin.books.force-delete');
    
    // Members
    Route::get('/members', [AdminDashboard::class, 'members'])->name('admin.members');
    Route::get('/members/create', [AdminDashboard::class, 'createMember'])->name('admin.members.create');
    Route::post('/members', [AdminDashboard::class, 'storeMember'])->name('admin.members.store');
    Route::get('/members/{member}/edit', [AdminDashboard::class, 'editMember'])->name('admin.members.edit');
    Route::put('/members/{member}', [AdminDashboard::class, 'updateMember'])->name('admin.members.update');
    Route::delete('/members/{member}', [AdminDashboard::class, 'destroyMember'])->name('admin.members.destroy');
    
    // Transactions
    Route::get('/transactions', [AdminDashboard::class, 'transactions'])->name('admin.transactions');
    Route::get('/transactions/create', [AdminDashboard::class, 'createTransaction'])->name('admin.transactions.create');
    Route::post('/transactions', [AdminDashboard::class, 'storeTransaction'])->name('admin.transactions.store');
    Route::post('/transactions/{transaction}/return', [AdminDashboard::class, 'returnBook'])->name('admin.transactions.return');
    
    // Settings
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('admin.settings.index');
    Route::post('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('admin.settings.update');
    
    // Logs
    Route::get('/logs/user', [\App\Http\Controllers\Admin\LogController::class, 'userLogs'])->name('admin.logs.user');
    Route::get('/logs/activity', [\App\Http\Controllers\Admin\LogController::class, 'activityLogs'])->name('admin.logs.activity');
    Route::get('/logs/activity/search', [\App\Http\Controllers\Admin\LogController::class, 'searchActivityLogs'])->name('admin.logs.activity.search');
    Route::get('/logs/activity/preview', [\App\Http\Controllers\Admin\LogController::class, 'previewActivityLogs'])->name('admin.logs.activity.preview');
    Route::get('/logs/user/search', [\App\Http\Controllers\Admin\LogController::class, 'searchUserLogs'])->name('admin.logs.user.search');
    
    // Payments
    Route::get('/payments', [\App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('admin.payments.index');
    Route::get('/payments/{payment}', [\App\Http\Controllers\Admin\PaymentController::class, 'show'])->name('admin.payments.show');
    Route::post('/payments/{payment}/approve', [\App\Http\Controllers\Admin\PaymentController::class, 'approve'])->name('admin.payments.approve');
    Route::post('/payments/{payment}/reject', [\App\Http\Controllers\Admin\PaymentController::class, 'reject'])->name('admin.payments.reject');
    Route::get('/payments/pending', [\App\Http\Controllers\Admin\PaymentController::class, 'pending'])->name('admin.payments.pending');
    Route::get('/payments/approved', [\App\Http\Controllers\Admin\PaymentController::class, 'approved'])->name('admin.payments.approved');
    Route::get('/payments/rejected', [\App\Http\Controllers\Admin\PaymentController::class, 'rejected'])->name('admin.payments.rejected');
    
    // Reports
    Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('admin.reports.index');
    Route::get('/reports/transactions', [\App\Http\Controllers\Admin\ReportController::class, 'transactions'])->name('admin.reports.transactions');
    Route::get('/reports/transactions/preview', [\App\Http\Controllers\Admin\ReportController::class, 'previewTransactions'])->name('admin.reports.transactions.preview');
    Route::get('/reports/books', [\App\Http\Controllers\Admin\ReportController::class, 'books'])->name('admin.reports.books');
    Route::get('/reports/books/preview', [\App\Http\Controllers\Admin\ReportController::class, 'previewBooks'])->name('admin.reports.books.preview');
    Route::get('/reports/members', [\App\Http\Controllers\Admin\ReportController::class, 'members'])->name('admin.reports.members');
    Route::get('/reports/members/preview', [\App\Http\Controllers\Admin\ReportController::class, 'previewMembers'])->name('admin.reports.members.preview');
    Route::get('/reports/transactions/excel', [\App\Http\Controllers\Admin\ReportController::class, 'exportTransactionsExcel'])->name('admin.reports.transactions.excel');
    Route::get('/reports/transactions/pdf', [\App\Http\Controllers\Admin\ReportController::class, 'exportTransactionsPdf'])->name('admin.reports.transactions.pdf');
    Route::get('/reports/books/excel', [\App\Http\Controllers\Admin\ReportController::class, 'exportBooksExcel'])->name('admin.reports.books.excel');
    Route::get('/reports/books/pdf', [\App\Http\Controllers\Admin\ReportController::class, 'exportBooksPdf'])->name('admin.reports.books.pdf');
    Route::get('/reports/members/excel', [\App\Http\Controllers\Admin\ReportController::class, 'exportMembersExcel'])->name('admin.reports.members.excel');
    Route::get('/reports/members/pdf', [\App\Http\Controllers\Admin\ReportController::class, 'exportMembersPdf'])->name('admin.reports.members.pdf');
    Route::get('/reports/statistics', [\App\Http\Controllers\Admin\ReportController::class, 'getStatistics'])->name('admin.reports.statistics');
});

// Test route for payment proof
Route::get('/test-payment-proof/{filename}', function($filename) {
    $path = storage_path('app/public/payments/' . $filename);
    
    if (!file_exists($path)) {
        abort(404, 'File not found');
    }
    
    $mimeType = mime_content_type($path);
    
    return response()->file($path, [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=31536000'
    ]);
})->where('filename', '.*');

// Member Routes
Route::prefix('member')->middleware('auth:member')->group(function () {
    Route::get('/dashboard', [MemberDashboard::class, 'index'])->name('member.dashboard');
    Route::get('/borrow', [MemberDashboard::class, 'borrow'])->name('member.borrow');
    Route::post('/borrow/{book}', [MemberDashboard::class, 'borrowBook'])->name('member.borrow.book');
    Route::get('/books/{book}/detail', [MemberDashboard::class, 'bookDetail'])->name('member.books.detail');
    Route::get('/search-books', [MemberDashboard::class, 'searchBooks'])->name('member.search.books');
    Route::get('/return', [MemberDashboard::class, 'return'])->name('member.return');
    Route::post('/return/{transaction}', [MemberDashboard::class, 'returnBook'])->name('member.return.book');
    
    // Payments
    Route::get('/payments', [\App\Http\Controllers\Member\PaymentController::class, 'index'])->name('member.payments.index');
    Route::get('/payments/create/{transaction}', [\App\Http\Controllers\Member\PaymentController::class, 'create'])->name('member.payments.create');
    Route::post('/payments/{transaction}', [\App\Http\Controllers\Member\PaymentController::class, 'store'])->name('member.payments.store');
    Route::get('/payments/{payment}', [\App\Http\Controllers\Member\PaymentController::class, 'show'])->name('member.payments.show');
    
    // Member Logs
    Route::get('/logs', [\App\Http\Controllers\Member\LogController::class, 'index'])->name('member.logs');
    Route::get('/logs/search', [\App\Http\Controllers\Member\LogController::class, 'search'])->name('member.logs.search');
    
    // Profile
    Route::get('/profile/edit', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('member.profile.edit');
    Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('member.profile.update');
});

