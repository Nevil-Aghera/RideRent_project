<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AgentController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\CommissionController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RideController;
use App\Http\Controllers\Admin\StatsController as AdminStatsController;
use App\Http\Controllers\Admin\SuperAdminController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VehicleController as AdminVehicleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\PaymentApiController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| RideRent REST API Routes
|--------------------------------------------------------------------------
*/

// --- Health Endpoints ---
Route::get('/', [HealthController::class, 'apiIndex']);
Route::get('/health', [HealthController::class, 'health']);
Route::get('/db-check', [HealthController::class, 'dbCheck']);

// --- Authentication Endpoints ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/agent/login', [AuthController::class, 'agentLogin']);
Route::post('/admin/login', [AuthController::class, 'superAdminLogin']);
Route::post('/super-admin/login', [AuthController::class, 'superAdminLogin']);
Route::post('/auth/google', [AuthController::class, 'googleLogin']);

// --- Public Vehicle & Catalog Endpoints ---
Route::get('/vehicles', [VehicleController::class, 'index']);
Route::get('/vehicles/{id}', [VehicleController::class, 'show']);
Route::get('/vehicle/{id}', [VehicleController::class, 'show']);
Route::get('/cities', [VehicleController::class, 'cities']);
Route::get('/city', [VehicleController::class, 'cities']);
Route::post('/contact', [ContactController::class, 'store']);
Route::post('/bookings/calculate-price', [BookingController::class, 'calculatePrice']);

// Public/Guest booking endpoint (store & check)
Route::post('/bookings', [BookingController::class, 'store']);
Route::post('/booking', [BookingController::class, 'store']);
Route::get('/my-bookings', [BookingController::class, 'myBookings']);
Route::get('/my-bookings/{id}/invoice', [BookingController::class, 'downloadInvoice']);
Route::delete('/my-bookings/{id}', [BookingController::class, 'destroyMyBooking']);
Route::post('/my-bookings/delete', [BookingController::class, 'destroyMyBooking']);
Route::delete('/bookings/{id}', [BookingController::class, 'destroyMyBooking']);
Route::patch('/bookings/{id}/cancel', [BookingController::class, 'cancel']);

// --- Payments & Gateway Endpoints ---
Route::post('/payments/calculate', [PaymentApiController::class, 'calculate']);
Route::post('/payments/create-order', [PaymentApiController::class, 'createOrder']);
Route::post('/payments/verify', [PaymentApiController::class, 'verifyPayment']);
Route::post('/payments/failed', [PaymentApiController::class, 'paymentFailed']);
Route::post('/webhooks/payment', [PaymentApiController::class, 'webhook']);

// --- Customer Authenticated Routes ---
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index']);
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle']);
    Route::post('/wishlist/sync', [WishlistController::class, 'sync']);
});

// --- Unified Admin & Sub-Agent Portal Routes ---
// Handled by role.check middleware to support both Super Admins & module-permitted Sub-Agents
Route::middleware(['auth:sanctum', 'role.check:any_admin'])->prefix('admin')->group(function () {
    // 1. Dashboard Module
    Route::get('/stats', [AdminStatsController::class, 'stats'])
        ->middleware('role.check:permission,dashboard,view');

    // 2. Product List / Vehicles Module
    Route::get('/vehicles', [AdminVehicleController::class, 'index'])
        ->middleware('role.check:permission,vehicles,view');
    Route::post('/vehicles', [AdminVehicleController::class, 'store'])
        ->middleware('role.check:permission,vehicles,add');
    Route::get('/vehicles/{id}', [AdminVehicleController::class, 'show'])
        ->middleware('role.check:permission,vehicles,view');
    Route::match(['put', 'patch', 'post'], '/vehicles/{id}', [AdminVehicleController::class, 'update'])
        ->middleware('role.check:permission,vehicles,edit');
    Route::patch('/vehicles/{id}/toggle-status', [AdminVehicleController::class, 'toggleStatus'])
        ->middleware('role.check:permission,vehicles,edit');
    Route::delete('/vehicles/{id}', [AdminVehicleController::class, 'destroy'])
        ->middleware('role.check:permission,vehicles,delete');

    // 3. Customer Data Module
    Route::get('/customers', [CustomerController::class, 'index'])
        ->middleware('role.check:permission,customers,view');
    Route::get('/customers/{id}', [CustomerController::class, 'show'])
        ->middleware('role.check:permission,customers,view');
    Route::patch('/customers/{id}/toggle-block', [CustomerController::class, 'toggleBlock'])
        ->middleware('role.check:permission,customers,edit');

    // 4. Bookings Module
    Route::get('/bookings', [AdminBookingController::class, 'index']);
    Route::post('/bookings/create-offline', [AdminBookingController::class, 'createOffline'])
        ->middleware('role.check:can_create_booking');
    Route::get('/bookings/{id}', [AdminBookingController::class, 'show']);
    Route::patch('/bookings/{id}/status', [AdminBookingController::class, 'updateStatus'])
        ->middleware('role.check:can_accept_booking');
    Route::patch('/bookings/{id}/assign', [AdminBookingController::class, 'assign']);
    Route::delete('/bookings/{id}', [AdminBookingController::class, 'destroy'])
        ->middleware('role.check:super_admin');

    // 4.5 Payments Module
    Route::get('/payments', [PaymentApiController::class, 'adminList']);
    Route::get('/payments/{id}', [PaymentApiController::class, 'show']);
    Route::post('/payments/{id}/mark-paid', [PaymentApiController::class, 'markAsPaid']);
    Route::post('/payments/{id}/refund', [PaymentApiController::class, 'refund']);
    Route::post('/payments/{id}/resend-notification', [PaymentApiController::class, 'resendNotification']);

    // 5. Commission Module
    Route::get('/commissions', [CommissionController::class, 'index']);
    Route::patch('/commissions/{id}/pay', [CommissionController::class, 'markAsPaid'])
        ->middleware('role.check:super_admin');

    // 6. Reports Module
    Route::get('/reports/generate', [ReportController::class, 'generate'])
        ->middleware('role.check:can_view_reports');
    Route::get('/reports/export', [ReportController::class, 'export'])
        ->middleware('role.check:can_view_reports');

    // 7. Activity Logs Audit Trail
    Route::get('/activity-logs', [ActivityLogController::class, 'index']);

    // 8. Rides Module
    Route::get('/rides', [RideController::class, 'index']);
    Route::patch('/rides/{id}/cancel', [RideController::class, 'cancelRide']);

    // 9. Cities / Branches Module
    Route::get('/cities', [CityController::class, 'index']);
    Route::post('/cities', [CityController::class, 'store'])
        ->middleware('role.check:super_admin');
    Route::put('/cities/{id}', [CityController::class, 'update'])
        ->middleware('role.check:super_admin');
    Route::patch('/cities/{id}/toggle-status', [CityController::class, 'toggleStatus'])
        ->middleware('role.check:super_admin');
    Route::delete('/cities/{id}', [CityController::class, 'destroy'])
        ->middleware('role.check:super_admin');

    // 10. Agent & Sub-Agent Management Module (Super Admin & Agents)
    Route::get('/agents', [AgentController::class, 'index']);
    Route::post('/agents', [AgentController::class, 'store']);
    Route::put('/agents/{id}', [AgentController::class, 'update']);
    Route::patch('/agents/{id}/toggle-status', [AgentController::class, 'toggleStatus']);
    Route::delete('/agents/{id}', [AgentController::class, 'destroy']);

    // 11. Super Admin Management Module (Super Admin only)
    Route::get('/super-admins', [SuperAdminController::class, 'index'])
        ->middleware('role.check:super_admin');
    Route::post('/super-admins', [SuperAdminController::class, 'store'])
        ->middleware('role.check:super_admin');
    Route::delete('/super-admins/{id}', [SuperAdminController::class, 'destroy'])
        ->middleware('role.check:super_admin');

    // Secure Document Viewer (for Aadhar & Driving Licence)
    Route::get('/documents/{id}/view', [DocumentController::class, 'view']);

    // Messages & Users legacy endpoints
    Route::get('/messages', [AdminMessageController::class, 'index']);
    Route::get('/users', [AdminUserController::class, 'index']);
});
