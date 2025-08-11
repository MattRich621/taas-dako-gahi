<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CreateAccountController;
use App\Http\Controllers\InfantInformationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HealthScreeningController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\Admin\AdminAvailabilityController;

// User Routes
Route::get('/', [LoginController::class, 'login'])->name('user-login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/create-account', [CreateAccountController::class, 'create_account'])->name('create-account');
Route::post('/create-account', [CreateAccountController::class, 'store'])->name('create-account.store');

Route::get('/infant-information', [InfantInformationController::class, 'infant_information'])->name('infant-information');
Route::post('/infant-information', [InfantInformationController::class, 'store'])->name('infant-information.store');
Route::get('/infant-information/current', [InfantInformationController::class, 'getCurrentUserInfant'])->name('infant-information.current');

Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
Route::get('/profile/current', [DashboardController::class, 'getProfile'])->name('profile.current');

// Health Screening Routes
Route::post('/health-screening/submit', [HealthScreeningController::class, 'submit'])->name('health-screening.submit');
Route::get('/health-screening/check-existing', [HealthScreeningController::class, 'checkExisting'])->name('health-screening.check-existing');
Route::post('/health-screening/{id}/update-status', [HealthScreeningController::class, 'updateStatus'])->name('health-screening.update-status');
Route::get('/health-screening/{id}/details', [HealthScreeningController::class, 'getScreeningDetails'])->name('health-screening.details');

// User Notifications Route
Route::get('/user/notifications', [DashboardController::class, 'getUserNotifications'])->name('user.notifications');
Route::post('/user/notifications/{id}/mark-read', [DashboardController::class, 'markUserNotificationAsRead'])->name('user.notifications.mark-read');

// Donation Routes
Route::post('/donation/walk-in', [DonationController::class, 'walkIn'])->name('donation.walk-in');
Route::post('/donation/home-collection', [DonationController::class, 'homeCollection'])->name('donation.home-collection');
Route::get('/donation/available-slots', [DonationController::class, 'getAvailableSlots'])->name('donation.available-slots');
Route::get('/donation/availability', [DonationController::class, 'getAvailability'])->name('donation.availability');

// Debug route to check availability data
Route::get('/debug/availability', function() {
    $availability = DB::table('admin_week_availability')
        ->where('is_available', true)
        ->get();

    $timeSlots = DB::table('admin_time_slots')
        ->where('is_available', true)
        ->get();

    return response()->json([
        'availability_days' => $availability,
        'time_slots' => $timeSlots,
        'count_days' => $availability->count(),
        'count_slots' => $timeSlots->count()
    ]);
});

// Test calendar route
Route::get('/test-calendar', function() {
    return view('test-calendar');
});

// Clear test data route (for admin to start fresh)
Route::get('/clear-availability', function() {
    DB::table('admin_time_slots')->delete();
    DB::table('admin_week_availability')->delete();

    return response()->json([
        'success' => true,
        'message' => 'All availability data cleared. Admin can now set their own schedule.'
    ]);
});




Route::get('/donation/history', [DonationController::class, 'getUserDonationHistory'])->name('donation.history');

// Breastmilk Request Routes
Route::post('/breastmilk-request', [App\Http\Controllers\BreastmilkRequestController::class, 'store'])->name('breastmilk-request.store');
Route::get('/breastmilk-request/history', [App\Http\Controllers\BreastmilkRequestController::class, 'getUserRequests'])->name('breastmilk-request.history');
Route::get('/donation/walk-in', function () {
    return view('user.walk-in');
})->name('donation.walk-in.form');

// Test route to check session
Route::get('/test-session', function() {
    return response()->json([
        'user_id' => session('user_id'),
        'user_name' => session('user_name'),
        'user_type' => session('user_type'),
        'all_session' => session()->all()
    ]);
});

// Admin Routes
Route::prefix('admin')->group(function () {
    Route::get('/pin', [App\Http\Controllers\Admin\AdminLoginController::class, 'showPinVerification'])->name('admin.pin');
    Route::post('/pin/verify', [App\Http\Controllers\Admin\AdminLoginController::class, 'verifyPin'])->name('admin.pin.verify');
    Route::get('/login', [App\Http\Controllers\Admin\AdminLoginController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [App\Http\Controllers\Admin\AdminLoginController::class, 'authenticate'])->name('admin.authenticate');
    Route::post('/logout', [App\Http\Controllers\Admin\AdminLoginController::class, 'logout'])->name('admin.logout');
    Route::get('/clear-session', [App\Http\Controllers\Admin\AdminLoginController::class, 'clearPinSession'])->name('admin.clear-session');
    
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminDashboardController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/health-screening', [App\Http\Controllers\Admin\HealthScreeningController::class, 'index'])->name('admin.health-screening');
    Route::get('/health-screening/{id}', [App\Http\Controllers\Admin\HealthScreeningController::class, 'show'])->name('admin.health-screening.show');
    Route::post('/health-screening/{id}/update-status', [App\Http\Controllers\Admin\HealthScreeningController::class, 'updateStatus'])->name('admin.health-screening.update-status');
    Route::get('/donor-reports', [App\Http\Controllers\Admin\DonorReportsController::class, 'index'])->name('admin.donor-reports');
    Route::get('/milk-requests', [App\Http\Controllers\Admin\MilkRequestsController::class, 'index'])->name('admin.milk-requests');
    Route::get('/milk-inventory', [App\Http\Controllers\Admin\MilkInventoryController::class, 'index'])->name('admin.milk-inventory');
    Route::get('/reports', [App\Http\Controllers\Admin\ReportsController::class, 'index'])->name('admin.reports');
    
    // Donation Management Routes
    Route::get('/donations', [App\Http\Controllers\Admin\AdminDonationController::class, 'index'])->name('admin.donations');
    Route::get('/donations/all', [App\Http\Controllers\Admin\AdminDonationController::class, 'getAllDonations'])->name('admin.donations.all');
    Route::get('/donations/{type}', [App\Http\Controllers\Admin\AdminDonationController::class, 'getDonationsByType'])->name('admin.donations.by-type');
    Route::put('/donations/{id}/status', [App\Http\Controllers\Admin\AdminDonationController::class, 'updateDonationStatus'])->name('admin.donations.update-status');
    Route::get('/donations/{id}/details', [App\Http\Controllers\Admin\AdminDonationController::class, 'getDonationDetails'])->name('admin.donations.details');
    Route::get('/donations/stats', [App\Http\Controllers\Admin\AdminDonationController::class, 'getDonationStats'])->name('admin.donations.stats');

    // Walk-in Request Routes
    Route::get('/walk-in-requests/pending', [App\Http\Controllers\Admin\AdminDonationController::class, 'getPendingWalkInRequests'])->name('admin.walk-in-requests.pending');
    Route::post('/walk-in-requests/{id}/confirm', [App\Http\Controllers\Admin\AdminDonationController::class, 'confirmWalkInDonation'])->name('admin.walk-in-requests.confirm');
    
    // Report Routes
    Route::get('/reports/breastmilk-requests/all', [App\Http\Controllers\Admin\ReportsController::class, 'getAllBreastmilkRequests'])->name('admin.reports.breastmilk-requests.all');
    Route::get('/reports/breastmilk-requests/accepted', [App\Http\Controllers\Admin\ReportsController::class, 'getAcceptedBreastmilkRequests'])->name('admin.reports.breastmilk-requests.accepted');
    Route::get('/reports/breastmilk-requests/declined', [App\Http\Controllers\Admin\ReportsController::class, 'getDeclinedBreastmilkRequests'])->name('admin.reports.breastmilk-requests.declined');
    
    Route::get('/reports/breastmilk-donations/all', [App\Http\Controllers\Admin\ReportsController::class, 'getAllBreastmilkDonations'])->name('admin.reports.breastmilk-donations.all');
    Route::get('/reports/breastmilk-donations/walk-in', [App\Http\Controllers\Admin\ReportsController::class, 'getWalkInDonations'])->name('admin.reports.breastmilk-donations.walk-in');
    Route::get('/reports/breastmilk-donations/pickup', [App\Http\Controllers\Admin\ReportsController::class, 'getPickupDonations'])->name('admin.reports.breastmilk-donations.pickup');
    
    Route::get('/reports/inventory/unpasteurized', [App\Http\Controllers\Admin\ReportsController::class, 'getUnpasteurizedDonations'])->name('admin.reports.inventory.unpasteurized');
    Route::get('/reports/inventory/pasteurized', [App\Http\Controllers\Admin\ReportsController::class, 'getPasteurizedDonations'])->name('admin.reports.inventory.pasteurized');
    Route::get('/reports/inventory/dispensed', [App\Http\Controllers\Admin\ReportsController::class, 'getDispensedDonations'])->name('admin.reports.inventory.dispensed');
    
    Route::get('/reports/monthly', [App\Http\Controllers\Admin\ReportsController::class, 'getMonthlyReports'])->name('admin.reports.monthly');
    
    // Admin Availability Settings
    Route::post('/availability/update', [AdminAvailabilityController::class, 'update'])->name('admin.availability.update');
    Route::get('/availability', [AdminAvailabilityController::class, 'get'])->name('admin.availability.get');
    Route::get('/availability/week', [AdminAvailabilityController::class, 'getWeek'])->name('admin.availability.week');
    Route::post('/availability/week', [AdminAvailabilityController::class, 'saveWeek'])->name('admin.availability.week.save');

    Route::post('/availability/day', [AdminAvailabilityController::class, 'updateDayAvailability'])->name('admin.availability.day.update');
    Route::get('/availability/day', [AdminAvailabilityController::class, 'getDayAvailability'])->name('admin.availability.day.get');
});

// Admin Dashboard Data Routes
Route::get('/admin/health-screening-data/{status?}', [App\Http\Controllers\Admin\AdminDashboardController::class, 'getHealthScreeningData'])->name('admin.health-screening-data');
Route::get('/admin/notifications', [App\Http\Controllers\Admin\AdminDashboardController::class, 'getNotifications'])->name('admin.notifications');
Route::post('/admin/notifications/{id}/mark-read', [App\Http\Controllers\Admin\AdminDashboardController::class, 'markNotificationAsRead'])->name('admin.notifications.mark-read');
Route::get('/admin/donation-data/{type?}', [App\Http\Controllers\Admin\AdminDashboardController::class, 'getDonationData'])->name('admin.donation-data');