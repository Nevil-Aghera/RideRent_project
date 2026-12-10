<?php

use App\Http\Controllers\AdminWeb\ActivityLogController as AdminWebActivityLogController;
use App\Http\Controllers\AdminWeb\AgentController as AdminWebAgentController;
use App\Http\Controllers\AdminWeb\AuthController as AdminWebAuthController;
use App\Http\Controllers\AdminWeb\BookingController as AdminWebBookingController;
use App\Http\Controllers\AdminWeb\CityAreaController as AdminWebCityAreaController;
use App\Http\Controllers\AdminWeb\CommissionController as AdminWebCommissionController;
use App\Http\Controllers\AdminWeb\DashboardController as AdminWebDashboardController;
use App\Http\Controllers\AdminWeb\DocumentController as AdminWebDocumentController;
use App\Http\Controllers\AdminWeb\EmployeeController as AdminWebEmployeeController;
use App\Http\Controllers\AdminWeb\MessageController as AdminWebMessageController;
use App\Http\Controllers\AdminWeb\OwnerController as AdminWebOwnerController;
use App\Http\Controllers\AdminWeb\PaymentController as AdminWebPaymentController;
use App\Http\Controllers\AdminWeb\OwnerPermissionController as AdminWebOwnerPermissionController;
use App\Http\Controllers\AdminWeb\ReportController as AdminWebReportController;
use App\Http\Controllers\AdminWeb\SettingController as AdminWebSettingController;
use App\Http\Controllers\AdminWeb\SubAgentController as AdminWebSubAgentController;
use App\Http\Controllers\AdminWeb\UserAdminController as AdminWebUserAdminController;
use App\Http\Controllers\AdminWeb\UserController as AdminWebUserController;
use App\Http\Controllers\AdminWeb\VehicleController as AdminWebVehicleController;
use App\Http\Controllers\AgentWeb\AuthController as AgentWebAuthController;
use App\Http\Controllers\AgentWeb\DashboardController as AgentWebDashboardController;
use App\Http\Controllers\OwnerWeb\AuthController as OwnerWebAuthController;
use App\Http\Controllers\OwnerWeb\BookingController as OwnerWebBookingController;
use App\Http\Controllers\OwnerWeb\CustomerController as OwnerWebCustomerController;
use App\Http\Controllers\OwnerWeb\DashboardController as OwnerWebDashboardController;
use App\Http\Controllers\OwnerWeb\PaymentController as OwnerWebPaymentController;
use App\Http\Controllers\OwnerWeb\ProfileController as OwnerWebProfileController;
use App\Http\Controllers\OwnerWeb\ReportController as OwnerWebReportController;
use App\Http\Controllers\OwnerWeb\SettingController as OwnerWebSettingController;
use App\Http\Controllers\OwnerWeb\VehicleController as OwnerWebVehicleController;
use App\Http\Controllers\UserAdminWeb\AuthController as UserAdminWebAuthController;
use App\Http\Controllers\UserAdminWeb\BookingController as UserAdminWebBookingController;
use App\Http\Controllers\UserAdminWeb\ContactController as UserAdminWebContactController;
use App\Http\Controllers\UserAdminWeb\CustomerController as UserAdminWebCustomerController;
use App\Http\Controllers\UserAdminWeb\DashboardController as UserAdminWebDashboardController;
use App\Http\Controllers\UserAdminWeb\OwnerController as UserAdminWebOwnerController;
use App\Http\Controllers\UserAdminWeb\PaymentController as UserAdminWebPaymentController;
use App\Http\Controllers\UserAdminWeb\ProfileController as UserAdminWebProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes: Super Admin (/super-admin), User Admin (/user-admin), Owner (/owner)
|--------------------------------------------------------------------------
*/

// Root http://127.0.0.1:8000/ routing: Always show Login page first on server startup
Route::get('/', function () {
    return redirect()->route('super-admin.login');
})->name('home');

// Direct PDF Viewers
Route::get('/my-bookings/{id}/invoice', [\App\Http\Controllers\BookingController::class, 'downloadInvoice'])->name('my-bookings.invoice');
Route::get('/super-admin/bookings/{id}/invoice', [\App\Http\Controllers\BookingController::class, 'downloadInvoice'])->name('admin.bookings.invoice');
Route::get('/owner/bookings/{id}/invoice', [\App\Http\Controllers\BookingController::class, 'downloadInvoice'])->name('owner.bookings.invoice');
Route::get('/user-admin/bookings/{id}/invoice', [\App\Http\Controllers\BookingController::class, 'downloadInvoice'])->name('user-admin.bookings.invoice');
Route::get('/admin/payments/{payment}/invoice', [AdminWebPaymentController::class, 'invoice'])->name('admin.payments.invoice');

// -------------------------------------------------------------
// 1. SUPER ADMIN AUTHENTICATION (http://127.0.0.1:8000/super-admin/login)
// -------------------------------------------------------------
// Redirect common typos like 'supar-admin', 'superadmin', 'useradmin'
Route::any('/supar-admin/{any?}', function ($any = null) {
    return redirect('/super-admin/' . ($any ? ltrim($any, '/') : 'login'));
})->where('any', '.*');

Route::any('/suparadmin/{any?}', function ($any = null) {
    return redirect('/super-admin/' . ($any ? ltrim($any, '/') : 'login'));
})->where('any', '.*');

Route::any('/superadmin/{any?}', function ($any = null) {
    return redirect('/super-admin/' . ($any ? ltrim($any, '/') : 'login'));
})->where('any', '.*');

Route::any('/useradmin/{any?}', function () {
    return redirect()->route('super-admin.login');
})->where('any', '.*');

Route::any('/userr-admin/{any?}', function () {
    return redirect()->route('super-admin.login');
})->where('any', '.*');

Route::any('/uer-admin/{any?}', function () {
    return redirect()->route('super-admin.login');
})->where('any', '.*');

Route::any('/ueradmin/{any?}', function () {
    return redirect()->route('super-admin.login');
})->where('any', '.*');

Route::any('/userradmin/{any?}', function () {
    return redirect()->route('super-admin.login');
})->where('any', '.*');

Route::any('/user-admin/{any?}', function () {
    return redirect()->route('super-admin.login');
})->where('any', '.*');

Route::get('/super-admin/login/', fn() => redirect()->route('super-admin.login'));
Route::prefix('super-admin')->name('super-admin.')->group(function () {
    Route::get('/login', [AdminWebAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminWebAuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AdminWebAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AdminWebAuthController::class, 'register'])->name('register.submit');
    Route::post('/logout', [AdminWebAuthController::class, 'logout'])->name('logout');
    Route::get('/logout', [AdminWebAuthController::class, 'logout'])->name('logout.get');
});

// Admin aliases for backward compatibility
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminWebAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminWebAuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AdminWebAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AdminWebAuthController::class, 'register'])->name('register.submit');
    Route::post('/logout', [AdminWebAuthController::class, 'logout'])->name('logout');
    Route::get('/logout', [AdminWebAuthController::class, 'logout'])->name('logout.get');
});

// Fallback login route: Always redirects to Super Admin Login
Route::get('/login', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->isSuperAdmin()) return redirect()->route('super-admin.dashboard');
        if ($user->isOwner()) return redirect()->route('user.dashboard');
    }
    return redirect()->route('super-admin.login');
})->name('login');

// -------------------------------------------------------------
// 2. USER ADMIN PERMANENTLY REMOVED
// All user-admin requests are redirected to Super Admin Login
// -------------------------------------------------------------

// -------------------------------------------------------------
// 3. USER CONSOLE & PORTAL (http://127.0.0.1:8000/user)
// -------------------------------------------------------------
Route::get('/user/login/', fn() => redirect()->route('super-admin.login'));
Route::prefix('user')->name('user.')->group(function () {
    Route::get('/login', fn() => redirect()->route('super-admin.login'))->name('login');
    Route::post('/login', [OwnerWebAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [OwnerWebAuthController::class, 'logout'])->name('logout');
    Route::get('/logout', [OwnerWebAuthController::class, 'logout'])->name('logout.get');
});

Route::prefix('user')->name('user.')->middleware(['auth', 'owner'])->group(function () {
    Route::get('/', fn() => redirect()->route('user.dashboard'));
    Route::get('/dashboard', [OwnerWebDashboardController::class, 'index'])->name('dashboard');

    // Fleet Management (Only Own Vehicles)
    Route::get('/vehicles', [OwnerWebVehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/vehicles/create', [OwnerWebVehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/vehicles', [OwnerWebVehicleController::class, 'store'])->name('vehicles.store');
    Route::get('/vehicles/{vehicle}/edit', [OwnerWebVehicleController::class, 'edit'])->name('vehicles.edit');
    Route::put('/vehicles/{vehicle}', [OwnerWebVehicleController::class, 'update'])->name('vehicles.update');
    Route::delete('/vehicles/{vehicle}', [OwnerWebVehicleController::class, 'destroy'])->name('vehicles.destroy');
    Route::post('/vehicles/{vehicle}/status', [OwnerWebVehicleController::class, 'updateStatus'])->name('vehicles.status');
    Route::post('/vehicles/{vehicle}/toggle-available', [OwnerWebVehicleController::class, 'toggleAvailable'])->name('vehicles.toggle-available');
    Route::post('/vehicles/{vehicle}/toggle-visibility', [OwnerWebVehicleController::class, 'toggleVisibility'])->name('vehicles.toggle-visibility');

    // Bookings for User's Vehicles
    Route::get('/bookings', [OwnerWebBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [OwnerWebBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [OwnerWebBookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [OwnerWebBookingController::class, 'show'])->name('bookings.show');
    Route::put('/bookings/{booking}', [OwnerWebBookingController::class, 'update'])->name('bookings.update');
    Route::post('/bookings/{booking}/approve', [OwnerWebBookingController::class, 'approve'])->name('bookings.approve');
    Route::post('/bookings/{booking}/complete', [OwnerWebBookingController::class, 'complete'])->name('bookings.complete');
    Route::post('/bookings/{booking}/reject', [OwnerWebBookingController::class, 'reject'])->name('bookings.reject');
    Route::post('/bookings/{booking}/cancel', [OwnerWebBookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{booking}/update-status', [OwnerWebBookingController::class, 'updateStatus'])->name('bookings.update-status');
    Route::delete('/bookings/{booking}', [OwnerWebBookingController::class, 'destroy'])->name('bookings.destroy');

    // Payments for User's Fleet
    Route::get('/payments', [OwnerWebPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/export', [OwnerWebPaymentController::class, 'export'])->name('payments.export');
    Route::get('/payments/{payment}', [OwnerWebPaymentController::class, 'show'])->name('payments.show');
    Route::get('/payments/{payment}/invoice', [OwnerWebPaymentController::class, 'invoice'])->name('payments.invoice');
    Route::post('/payments/{payment}/mark-paid', [OwnerWebPaymentController::class, 'markAsPaid'])->name('payments.mark-paid');
    Route::post('/payments/{payment}/refund', [OwnerWebPaymentController::class, 'refund'])->name('payments.refund');
    Route::delete('/payments/{payment}', [OwnerWebPaymentController::class, 'destroy'])->name('payments.destroy');

    // Customers who rented from User's Fleet
    Route::get('/customers', [OwnerWebCustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [OwnerWebCustomerController::class, 'show'])->name('customers.show');

    // Fleet Reports
    Route::get('/reports', [OwnerWebReportController::class, 'index'])->name('reports.index');

    // Fleet Settings
    Route::get('/settings', [OwnerWebSettingController::class, 'index'])->name('settings.index');

    // Profile
    Route::get('/profile', [OwnerWebProfileController::class, 'index'])->name('profile');
    Route::match(['put', 'post'], '/profile', [OwnerWebProfileController::class, 'update'])->name('profile.update');
});

// Automatic Redirect: Any legacy /owner/* URL immediately 301-redirects to /user/*
Route::get('/owner/bookings/{id}/invoice', [\App\Http\Controllers\BookingController::class, 'downloadInvoice'])->name('owner.bookings.invoice');
Route::any('/owner/{any?}', function ($any = null) {
    return redirect('/user/' . ($any ? $any : 'dashboard'), 301);
})->where('any', '.*');

// Backward-compatibility aliases for route('owner.*') so old references never throw RouteNotFoundException
Route::name('owner.')->middleware(['auth', 'owner'])->group(function () {
    Route::get('/user-alias/dashboard', fn() => redirect()->route('user.dashboard'))->name('dashboard');
    Route::get('/user-alias/vehicles', fn() => redirect()->route('user.vehicles.index'))->name('vehicles.index');
    Route::get('/user-alias/vehicles/create', fn() => redirect()->route('user.vehicles.create'))->name('vehicles.create');
    Route::get('/user-alias/bookings', fn() => redirect()->route('user.bookings.index'))->name('bookings.index');
    Route::get('/user-alias/payments', fn() => redirect()->route('user.payments.index'))->name('payments.index');
    Route::get('/user-alias/customers', fn() => redirect()->route('user.customers.index'))->name('customers.index');
    Route::get('/user-alias/reports', fn() => redirect()->route('user.reports.index'))->name('reports.index');
    Route::get('/user-alias/settings', fn() => redirect()->route('user.settings.index'))->name('settings.index');
    Route::get('/user-alias/profile', fn() => redirect()->route('user.profile'))->name('profile');
    Route::post('/user-alias/profile', [OwnerWebProfileController::class, 'update'])->name('profile.update');
    Route::post('/user-alias/logout', [OwnerWebAuthController::class, 'logout'])->name('logout');
    Route::get('/user-alias/logout', [OwnerWebAuthController::class, 'logout'])->name('logout.get');
});

// -------------------------------------------------------------
// 4. SUB-AGENT PORTAL (http://127.0.0.1:8000/agent/)
// -------------------------------------------------------------
Route::get('/agent/login/', fn() => redirect()->route('agent.login'));
Route::prefix('agent')->name('agent.')->group(function () {
    Route::get('/login', [AgentWebAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AgentWebAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AgentWebAuthController::class, 'logout'])->name('logout');
    Route::get('/logout', [AgentWebAuthController::class, 'logout'])->name('logout.get');
});

Route::prefix('agent')->name('agent.')->middleware(['auth', 'sub_agent'])->group(function () {
    Route::get('/', [AgentWebDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [AgentWebDashboardController::class, 'index'])->name('dashboard.view');
    Route::get('/pending-approvals', [AgentWebDashboardController::class, 'pendingApprovals'])->name('pending');
    Route::get('/bookings', [AgentWebDashboardController::class, 'bookings'])->name('bookings');
    Route::post('/bookings/{booking}/approve', [AgentWebDashboardController::class, 'approveBooking'])->name('bookings.approve');
    Route::post('/bookings/{booking}/reject', [AgentWebDashboardController::class, 'rejectBooking'])->name('bookings.reject');
    Route::get('/customers', [AgentWebDashboardController::class, 'customers'])->name('customers');
    Route::get('/vehicles', [AgentWebDashboardController::class, 'vehicles'])->name('vehicles');
    Route::get('/reports', [AgentWebDashboardController::class, 'reports'])->name('reports');
    Route::get('/profile', [AgentWebDashboardController::class, 'profile'])->name('profile');
});

// -------------------------------------------------------------
// 5. SUPER ADMIN PROTECTED ROUTES (/super-admin/*)
// -------------------------------------------------------------
Route::prefix('super-admin')->name('super-admin.')->middleware(['auth:super_admin', 'super_admin'])->group(function () {
    // 1. Dashboard
    Route::get('/', [AdminWebDashboardController::class, 'index']);
    Route::get('/dashboard', [AdminWebDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/live-stats', [AdminWebDashboardController::class, 'liveStats'])->name('dashboard.live-stats');

    // 2. Owners Module
    Route::get('/owners', [AdminWebOwnerController::class, 'index'])->name('owners.index');
    Route::get('/owners/create', [AdminWebOwnerController::class, 'create'])->name('owners.create');
    Route::post('/owners', [AdminWebOwnerController::class, 'store'])->name('owners.store');
    Route::get('/owners/{owner}', [AdminWebOwnerController::class, 'show'])->name('owners.show');
    Route::get('/owners/{owner}/edit', [AdminWebOwnerController::class, 'edit'])->name('owners.edit');
    Route::put('/owners/{owner}', [AdminWebOwnerController::class, 'update'])->name('owners.update');
    Route::post('/owners/{owner}/toggle-status', [AdminWebOwnerController::class, 'toggleStatus'])->name('owners.toggle-status');
    Route::post('/owners/{owner}/block', [AdminWebOwnerController::class, 'block'])->name('owners.block');
    Route::post('/owners/{owner}/unblock', [AdminWebOwnerController::class, 'unblock'])->name('owners.unblock');
    Route::delete('/owners/{owner}', [AdminWebOwnerController::class, 'destroy'])->name('owners.destroy');

    // 3. Manage Fleet (Cars/Bikes)
    Route::get('/fleet', [AdminWebVehicleController::class, 'index'])->name('fleet.index');
    Route::get('/vehicles', [AdminWebVehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/vehicles/create', [AdminWebVehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/vehicles', [AdminWebVehicleController::class, 'store'])->name('vehicles.store');
    Route::get('/vehicles/{vehicle}/edit', [AdminWebVehicleController::class, 'edit'])->name('vehicles.edit');
    Route::put('/vehicles/{vehicle}', [AdminWebVehicleController::class, 'update'])->name('vehicles.update');
    Route::delete('/vehicles/{vehicle}', [AdminWebVehicleController::class, 'destroy'])->name('vehicles.destroy');
    Route::post('/vehicles/{vehicle}/toggle-visibility', [AdminWebVehicleController::class, 'toggleVisibility'])->name('vehicles.toggle-visibility');
    Route::post('/vehicles/{vehicle}/update-status', [AdminWebVehicleController::class, 'updateStatus'])->name('vehicles.update-status');
    Route::post('/vehicles/{vehicle}/status', [AdminWebVehicleController::class, 'updateStatus'])->name('vehicles.status');
    Route::post('/vehicles/{vehicle}/approve', [AdminWebVehicleController::class, 'approve'])->name('vehicles.approve');
    Route::post('/vehicles/{vehicle}/reject', [AdminWebVehicleController::class, 'reject'])->name('vehicles.reject');
    Route::post('/vehicles/{vehicle}/toggle-available', [AdminWebVehicleController::class, 'toggleAvailable'])->name('vehicles.toggle-available');

    // 4. Bookings Module
    Route::get('/bookings', [AdminWebBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [AdminWebBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings/check-availability', [AdminWebBookingController::class, 'checkAvailability'])->name('bookings.check-availability');
    Route::match(['get', 'post'], '/bookings/available-vehicles', [AdminWebBookingController::class, 'getAvailableVehicles'])->name('bookings.available-vehicles');
    Route::post('/bookings', [AdminWebBookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [AdminWebBookingController::class, 'show'])->name('bookings.show');
    Route::put('/bookings/{booking}', [AdminWebBookingController::class, 'update'])->name('bookings.update');
    Route::post('/bookings/{booking}/approve', [AdminWebBookingController::class, 'approve'])->name('bookings.approve');
    Route::post('/bookings/{booking}/reject', [AdminWebBookingController::class, 'reject'])->name('bookings.reject');
    Route::get('/bookings/{booking}/print', [AdminWebBookingController::class, 'print'])->name('bookings.print');
    Route::post('/bookings/{booking}/status', [AdminWebBookingController::class, 'updateStatus'])->name('bookings.status');
    Route::delete('/bookings/{booking}', [AdminWebBookingController::class, 'destroy'])->name('bookings.destroy');

    // 5. Payments Module
    Route::get('/payments', [AdminWebPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/export', [AdminWebPaymentController::class, 'export'])->name('payments.export');
    Route::get('/payments/{payment}', [AdminWebPaymentController::class, 'show'])->name('payments.show');
    Route::delete('/payments/{payment}', [AdminWebPaymentController::class, 'destroy'])->name('payments.destroy');
    Route::post('/payments/{payment}/mark-paid', [AdminWebPaymentController::class, 'markAsPaid'])->name('payments.mark-paid');
    Route::post('/payments/{payment}/refund', [AdminWebPaymentController::class, 'refund'])->name('payments.refund');

    // 6. Customers Module
    Route::get('/customers', [AdminWebUserController::class, 'index'])->name('customers.index');
    Route::get('/users', [AdminWebUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [AdminWebUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminWebUserController::class, 'update'])->name('users.update');
    Route::post('/users/{user}/toggle-block', [AdminWebUserController::class, 'toggleBlock'])->name('users.toggle-block');
    Route::delete('/users/{user}', [AdminWebUserController::class, 'destroy'])->name('users.destroy');

    // 7. User Permissions Module (Canonical URL: /super-admin/user-permissions)
    Route::get('/user-permissions', [AdminWebOwnerPermissionController::class, 'index'])->name('user-permissions.index');
    Route::post('/user-permissions', [AdminWebOwnerPermissionController::class, 'store'])->name('user-permissions.store');
    Route::get('/user-permissions/{owner}/edit', [AdminWebOwnerPermissionController::class, 'edit'])->name('user-permissions.edit');
    Route::put('/user-permissions/{owner}', [AdminWebOwnerPermissionController::class, 'update'])->name('user-permissions.update');
    Route::post('/user-permissions/{owner}/save-permissions', [AdminWebOwnerPermissionController::class, 'savePermissions'])->name('user-permissions.save-permissions');
    Route::delete('/user-permissions/{owner}', [AdminWebOwnerPermissionController::class, 'destroy'])->name('user-permissions.destroy');
    Route::post('/user-permissions/bulk-action', [AdminWebOwnerPermissionController::class, 'bulkAction'])->name('user-permissions.bulk-action');
    Route::post('/user-permissions/{owner}/toggle-login', [AdminWebOwnerPermissionController::class, 'toggleLogin'])->name('user-permissions.toggle-login');

    // Backward compatibility redirects & aliases for owner-permissions
    Route::get('/owner-permissions', fn() => redirect()->route('super-admin.user-permissions.index'))->name('owner-permissions.index');
    Route::post('/owner-permissions', [AdminWebOwnerPermissionController::class, 'store'])->name('owner-permissions.store');
    Route::get('/owner-permissions/{owner}/edit', fn($owner) => redirect()->route('super-admin.user-permissions.edit', $owner))->name('owner-permissions.edit');
    Route::put('/owner-permissions/{owner}', [AdminWebOwnerPermissionController::class, 'update'])->name('owner-permissions.update');
    Route::post('/owner-permissions/{owner}/save-permissions', [AdminWebOwnerPermissionController::class, 'savePermissions'])->name('owner-permissions.save-permissions');
    Route::delete('/owner-permissions/{owner}', [AdminWebOwnerPermissionController::class, 'destroy'])->name('owner-permissions.destroy');
    Route::post('/owner-permissions/bulk-action', [AdminWebOwnerPermissionController::class, 'bulkAction'])->name('owner-permissions.bulk-action');
    Route::post('/owner-permissions/{owner}/toggle-login', [AdminWebOwnerPermissionController::class, 'toggleLogin'])->name('owner-permissions.toggle-login');

    Route::get('/user-admin', fn() => redirect()->route('super-admin.user-permissions.index'))->name('user-admin.index');
    Route::get('/user-admins', fn() => redirect()->route('super-admin.user-permissions.index'))->name('user-admins.index');

    // 8. City & Areas Module
    Route::get('/cities', [AdminWebCityAreaController::class, 'index'])->name('cities.index');
    Route::get('/cities-areas', [AdminWebCityAreaController::class, 'index'])->name('cities-areas.index');
    Route::post('/cities', [AdminWebCityAreaController::class, 'storeCity'])->name('cities.store');
    Route::put('/cities/{city}', [AdminWebCityAreaController::class, 'updateCity'])->name('cities.update');
    Route::delete('/cities/{city}', [AdminWebCityAreaController::class, 'destroyCity'])->name('cities.destroy');
    Route::post('/areas', [AdminWebCityAreaController::class, 'storeArea'])->name('areas.store');
    Route::put('/areas/{area}', [AdminWebCityAreaController::class, 'updateArea'])->name('areas.update');
    Route::delete('/areas/{area}', [AdminWebCityAreaController::class, 'destroyArea'])->name('areas.destroy');

    // 9. Reports & Analytics
    Route::get('/reports', [AdminWebReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [AdminWebReportController::class, 'export'])->name('reports.export');

    // 10. Contact Us Module
    Route::get('/contact-us', [AdminWebMessageController::class, 'index'])->name('contact.index');
    Route::get('/messages', [AdminWebMessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{message}', [AdminWebMessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{message}/mark-read', [AdminWebMessageController::class, 'markRead'])->name('messages.mark-read');
    Route::delete('/messages/{message}', [AdminWebMessageController::class, 'destroy'])->name('messages.destroy');

    // 11. Settings Module
    Route::get('/settings', [AdminWebSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [AdminWebSettingController::class, 'update'])->name('settings.update');
});

// -------------------------------------------------------------
// 6. LEGACY ADMIN PREFIX BACKWARD COMPATIBILITY ALIASES (/admin/*)
// -------------------------------------------------------------
Route::prefix('admin')->name('admin.')->middleware(['auth:super_admin', 'super_admin'])->group(function () {
    Route::get('/', [AdminWebDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [AdminWebDashboardController::class, 'index'])->name('dashboard.view');
    Route::get('/dashboard/live-stats', [AdminWebDashboardController::class, 'liveStats'])->name('dashboard.live-stats');

    Route::get('/user-permissions', [AdminWebOwnerPermissionController::class, 'index'])->name('user-permissions.index');
    Route::get('/user-permissions/{owner}/edit', [AdminWebOwnerPermissionController::class, 'edit'])->name('user-permissions.edit');
    Route::get('/owner-permissions', fn() => redirect()->route('admin.user-permissions.index'))->name('owner-permissions.index');
    Route::get('/owner-permissions/{owner}/edit', fn($owner) => redirect()->route('admin.user-permissions.edit', $owner))->name('owner-permissions.edit');
    Route::put('/owner-permissions/{owner}', [AdminWebOwnerPermissionController::class, 'update'])->name('owner-permissions.update');
    Route::delete('/owner-permissions/{owner}', [AdminWebOwnerPermissionController::class, 'destroy'])->name('owner-permissions.destroy');
    Route::post('/owner-permissions/bulk-action', [AdminWebOwnerPermissionController::class, 'bulkAction'])->name('owner-permissions.bulk-action');
    Route::post('/owner-permissions/{owner}/toggle-login', [AdminWebOwnerPermissionController::class, 'toggleLogin'])->name('owner-permissions.toggle-login');

    Route::get('/user-admins', fn() => redirect()->route('super-admin.user-permissions.index'))->name('user-admins.index');

    Route::get('/owners', [AdminWebOwnerController::class, 'index'])->name('owners.index');
    Route::get('/owners/create', [AdminWebOwnerController::class, 'create'])->name('owners.create');
    Route::post('/owners', [AdminWebOwnerController::class, 'store'])->name('owners.store');
    Route::get('/owners/{owner}', [AdminWebOwnerController::class, 'show'])->name('owners.show');
    Route::get('/owners/{owner}/edit', [AdminWebOwnerController::class, 'edit'])->name('owners.edit');
    Route::put('/owners/{owner}', [AdminWebOwnerController::class, 'update'])->name('owners.update');
    Route::post('/owners/{owner}/toggle-status', [AdminWebOwnerController::class, 'toggleStatus'])->name('owners.toggle-status');
    Route::delete('/owners/{owner}', [AdminWebOwnerController::class, 'destroy'])->name('owners.destroy');

    Route::get('/vehicles', [AdminWebVehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/vehicles/create', [AdminWebVehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/vehicles', [AdminWebVehicleController::class, 'store'])->name('vehicles.store');
    Route::get('/vehicles/{vehicle}/edit', [AdminWebVehicleController::class, 'edit'])->name('vehicles.edit');
    Route::put('/vehicles/{vehicle}', [AdminWebVehicleController::class, 'update'])->name('vehicles.update');
    Route::delete('/vehicles/{vehicle}', [AdminWebVehicleController::class, 'destroy'])->name('vehicles.destroy');
    Route::post('/vehicles/{vehicle}/toggle-visibility', [AdminWebVehicleController::class, 'toggleVisibility'])->name('vehicles.toggle-visibility');
    Route::post('/vehicles/{vehicle}/update-status', [AdminWebVehicleController::class, 'updateStatus'])->name('vehicles.update-status');
    Route::post('/vehicles/{vehicle}/status', [AdminWebVehicleController::class, 'updateStatus'])->name('vehicles.status');
    Route::post('/vehicles/{vehicle}/approve', [AdminWebVehicleController::class, 'approve'])->name('vehicles.approve');
    Route::post('/vehicles/{vehicle}/reject', [AdminWebVehicleController::class, 'reject'])->name('vehicles.reject');
    Route::post('/vehicles/{vehicle}/toggle-available', [AdminWebVehicleController::class, 'toggleAvailable'])->name('vehicles.toggle-available');

    Route::get('/bookings', [AdminWebBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [AdminWebBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings/check-availability', [AdminWebBookingController::class, 'checkAvailability'])->name('bookings.check-availability');
    Route::match(['get', 'post'], '/bookings/available-vehicles', [AdminWebBookingController::class, 'getAvailableVehicles'])->name('bookings.available-vehicles');
    Route::post('/bookings', [AdminWebBookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [AdminWebBookingController::class, 'show'])->name('bookings.show');
    Route::put('/bookings/{booking}', [AdminWebBookingController::class, 'update'])->name('bookings.update');
    Route::post('/bookings/{booking}/approve', [AdminWebBookingController::class, 'approve'])->name('bookings.approve');
    Route::post('/bookings/{booking}/reject', [AdminWebBookingController::class, 'reject'])->name('bookings.reject');
    Route::get('/bookings/{booking}/print', [AdminWebBookingController::class, 'print'])->name('bookings.print');
    Route::post('/bookings/{booking}/status', [AdminWebBookingController::class, 'updateStatus'])->name('bookings.status');
    Route::delete('/bookings/{booking}', [AdminWebBookingController::class, 'destroy'])->name('bookings.destroy');

    Route::get('/users', [AdminWebUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [AdminWebUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminWebUserController::class, 'update'])->name('users.update');
    Route::post('/users/{user}/toggle-block', [AdminWebUserController::class, 'toggleBlock'])->name('users.toggle-block');
    Route::delete('/users/{user}', [AdminWebUserController::class, 'destroy'])->name('users.destroy');

    Route::get('/employees', [AdminWebEmployeeController::class, 'index'])->name('employees.index');
    Route::post('/employees', [AdminWebEmployeeController::class, 'store'])->name('employees.store');
    Route::put('/employees/{employee}', [AdminWebEmployeeController::class, 'update'])->name('employees.update');
    Route::delete('/employees/{employee}', [AdminWebEmployeeController::class, 'destroy'])->name('employees.destroy');
    Route::post('/employees/{employee}/toggle-status', [AdminWebEmployeeController::class, 'toggleStatus'])->name('employees.toggle-status');

    Route::get('/payments', [AdminWebPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/export', [AdminWebPaymentController::class, 'export'])->name('payments.export');
    Route::get('/payments/{payment}', [AdminWebPaymentController::class, 'show'])->name('payments.show');
    Route::delete('/payments/{payment}', [AdminWebPaymentController::class, 'destroy'])->name('payments.destroy');
    Route::post('/payments/{payment}/mark-paid', [AdminWebPaymentController::class, 'markAsPaid'])->name('payments.mark-paid');
    Route::post('/payments/{payment}/refund', [AdminWebPaymentController::class, 'refund'])->name('payments.refund');

    Route::get('/cities-areas', [AdminWebCityAreaController::class, 'index'])->name('cities.index');
    Route::post('/cities', [AdminWebCityAreaController::class, 'storeCity'])->name('cities.store');
    Route::put('/cities/{city}', [AdminWebCityAreaController::class, 'updateCity'])->name('cities.update');
    Route::delete('/cities/{city}', [AdminWebCityAreaController::class, 'destroyCity'])->name('cities.destroy');
    Route::post('/areas', [AdminWebCityAreaController::class, 'storeArea'])->name('areas.store');
    Route::put('/areas/{area}', [AdminWebCityAreaController::class, 'updateArea'])->name('areas.update');
    Route::delete('/areas/{area}', [AdminWebCityAreaController::class, 'destroyArea'])->name('areas.destroy');

    Route::get('/reports', [AdminWebReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [AdminWebReportController::class, 'export'])->name('reports.export');

    Route::get('/messages', [AdminWebMessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{message}', [AdminWebMessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{message}/mark-read', [AdminWebMessageController::class, 'markRead'])->name('messages.mark-read');
    Route::delete('/messages/{message}', [AdminWebMessageController::class, 'destroy'])->name('messages.destroy');

    Route::get('/settings', [AdminWebSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [AdminWebSettingController::class, 'update'])->name('settings.update');

    Route::get('/agents', [AdminWebAgentController::class, 'index'])->name('agents.index');
    Route::post('/agents', [AdminWebAgentController::class, 'store'])->name('agents.store');
    Route::put('/agents/{user}', [AdminWebAgentController::class, 'update'])->name('agents.update');
    Route::post('/agents/{user}/toggle-status', [AdminWebAgentController::class, 'toggleStatus'])->name('agents.toggle-status');
    Route::get('/sub-agents', [AdminWebSubAgentController::class, 'index'])->name('sub-agents.index');
    Route::post('/sub-agents', [AdminWebSubAgentController::class, 'store'])->name('sub-agents.store');
    Route::get('/sub-agents/export', [AdminWebSubAgentController::class, 'export'])->name('sub-agents.export');
    Route::get('/commissions', [AdminWebCommissionController::class, 'index'])->name('commissions.index');
    Route::post('/commissions/{commission}/pay', [AdminWebCommissionController::class, 'markAsPaid'])->name('commissions.pay');
    Route::get('/activity-logs', [AdminWebActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/documents', [AdminWebDocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/{document}', [AdminWebDocumentController::class, 'show'])->name('documents.show');
    Route::post('/documents/{document}/verify', [AdminWebDocumentController::class, 'verify'])->name('documents.verify');
    Route::post('/documents/{document}/reject', [AdminWebDocumentController::class, 'reject'])->name('documents.reject');
});
