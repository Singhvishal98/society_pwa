<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function (\Illuminate\Http\Request $request) {
    if ($request->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($request->user()->role === 'gatekeeper') {
        return redirect()->route('gatekeeper.dashboard');
    }
    return redirect()->route('member.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('societies', \App\Http\Controllers\Admin\SocietyController::class);
    Route::resource('wings', \App\Http\Controllers\Admin\WingController::class);
    Route::resource('flats', \App\Http\Controllers\Admin\FlatController::class);
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::get('bills/{bill}/pdf', [\App\Http\Controllers\Admin\BillController::class, 'exportPdf'])->name('bills.pdf');
    Route::post('bills/{bill}/items', [\App\Http\Controllers\Admin\BillController::class, 'addItem'])->name('bills.items.store');
    Route::delete('bills/{bill}/items/{item}', [\App\Http\Controllers\Admin\BillController::class, 'destroyItem'])->name('bills.items.destroy');
    Route::resource('bills', \App\Http\Controllers\Admin\BillController::class);
    Route::resource('expenses', \App\Http\Controllers\Admin\ExpenseController::class);
    Route::resource('complaints', \App\Http\Controllers\Admin\ComplaintController::class)->except(['create', 'store', 'destroy']);
    Route::resource('meetings', \App\Http\Controllers\Admin\MeetingController::class);
    Route::resource('facilities', \App\Http\Controllers\FacilityController::class);
    Route::get('vehicles', [\App\Http\Controllers\VehicleController::class, 'adminIndex'])->name('vehicles.index');
    Route::resource('notices', \App\Http\Controllers\NoticeController::class);
    Route::resource('polls', \App\Http\Controllers\PollController::class);
    
    // Financial Reports
    Route::get('reports/balance-sheet', [\App\Http\Controllers\Admin\ReportController::class, 'balanceSheet'])->name('reports.balance_sheet');
    
    // Staff Management
    Route::resource('staff', \App\Http\Controllers\StaffController::class);
    Route::get('staff/{staff}/attendance', [\App\Http\Controllers\StaffAttendanceController::class, 'index'])->name('staff.attendance.index');
});

Route::middleware(['auth', 'role:member'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Member\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('bills', \App\Http\Controllers\Member\BillController::class)->only(['index', 'show']);
    Route::get('bills/{bill}/pdf', [\App\Http\Controllers\Admin\BillController::class, 'exportPdf'])->name('bills.pdf');
    Route::resource('complaints', \App\Http\Controllers\Member\ComplaintController::class);
    
    // Payments
    Route::post('payment/initiate/{bill}', [\App\Http\Controllers\Member\PaymentController::class, 'initiate'])->name('payment.initiate');
    Route::post('payment/callback/{bill}', [\App\Http\Controllers\Member\PaymentController::class, 'callback'])->name('payment.callback');

    // Visitor Approvals
    Route::post('visitors/{visitor}/status', [\App\Http\Controllers\Member\VisitorController::class, 'updateStatus'])->name('visitors.status');

    // Facilities
    Route::get('facilities', [\App\Http\Controllers\FacilityController::class, 'memberIndex'])->name('facilities.index');
    Route::post('facilities/{facility}/book', [\App\Http\Controllers\FacilityBookingController::class, 'store'])->name('facilities.book');
    Route::get('my-bookings', [\App\Http\Controllers\FacilityBookingController::class, 'memberBookings'])->name('bookings.index');

    // Vehicles
    Route::resource('vehicles', \App\Http\Controllers\VehicleController::class)->except(['show']);

    // Notice Board & Polling
    Route::get('notices', [\App\Http\Controllers\NoticeController::class, 'memberIndex'])->name('notices.index');
    Route::get('notices/{notice}', [\App\Http\Controllers\NoticeController::class, 'memberShow'])->name('notices.show');
    Route::get('polls', [\App\Http\Controllers\PollController::class, 'memberIndex'])->name('polls.index');
    Route::post('polls/{poll}/vote', [\App\Http\Controllers\PollController::class, 'castVote'])->name('polls.vote');
});


Route::middleware(['auth', 'role:gatekeeper'])->prefix('gatekeeper')->name('gatekeeper.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Gatekeeper\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('visitors', \App\Http\Controllers\Gatekeeper\VisitorController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
