<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicTrackingController;
use App\Http\Controllers\CustomerShipmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerSupportController;
use App\Http\Controllers\AdminShipmentRequestController;
use App\Http\Controllers\AdminTransferController;
use App\Http\Controllers\AdminBranchAssignmentController;
use App\Http\Controllers\AdminBranchController;
use App\Http\Controllers\AdminCityController;
use App\Http\Controllers\AdminStateController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminShipmentController;
use App\Http\Controllers\AdminDeliveryTaskController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\AdminPaymentReportController;
use App\Http\Controllers\AdminOperationsReportController;
use App\Http\Controllers\AdminBranchPerformanceReportController;
use App\Http\Controllers\AdminRoleController;
use App\Http\Controllers\AdminPricingRuleController;
use App\Http\Controllers\AdminServiceTypeController;
use App\Http\Controllers\AdminSupportController;
use App\Http\Controllers\AdminAuditController;
use App\Http\Controllers\AdminReviewController;
use App\Http\Controllers\AdminSortingCenterController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SystemHealthController;
use App\Http\Controllers\AdminSystemController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tracking', [PublicTrackingController::class, 'show'])->name('tracking.show');
Route::get('/health', [SystemHealthController::class, 'public'])->name('health.public');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:register')->name('register.store');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendPasswordResetLink'])->middleware('throttle:password-reset')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
});

Route::middleware(['auth', 'active'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerShipmentController::class, 'index'])->name('dashboard');
    Route::get('/shipments/create', [CustomerShipmentController::class, 'create'])->name('shipments.create');
    Route::post('/shipments', [CustomerShipmentController::class, 'store'])->name('shipments.store');
    Route::get('/shipments/{shipmentRequest}', [CustomerShipmentController::class, 'show'])->name('shipments.show');
    Route::post('/shipments/{shipmentRequest}/review', [CustomerShipmentController::class, 'review'])->name('shipments.review');
    Route::post('/shipments/{shipmentRequest}/documents', [CustomerShipmentController::class, 'uploadDocument'])->name('shipments.documents.store');
    Route::get('/shipments/{shipmentRequest}/documents/{document}/download', [CustomerShipmentController::class, 'downloadDocument'])->name('shipments.documents.download');
    Route::get('/support', [CustomerSupportController::class, 'index'])->name('support.index');
    Route::get('/support/create', [CustomerSupportController::class, 'create'])->name('support.create');
    Route::post('/support', [CustomerSupportController::class, 'store'])->name('support.store');
    Route::get('/support/{ticket}', [CustomerSupportController::class, 'show'])->name('support.show');
    Route::post('/support/{ticket}/messages', [CustomerSupportController::class, 'reply'])->name('support.reply');
});

Route::middleware(['auth', 'active', 'permission:shipments.review'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/shipment-requests', [AdminShipmentRequestController::class, 'index'])->name('shipment-requests.index');
        Route::get('/shipment-requests/{shipmentRequest}', [AdminShipmentRequestController::class, 'show'])->name('shipment-requests.show');
        Route::post('/shipment-requests/{shipmentRequest}/accept', [AdminShipmentRequestController::class, 'accept'])->name('shipment-requests.accept');
    });

Route::middleware(['auth', 'active'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    });

Route::middleware(['auth', 'active'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/shipments', [AdminShipmentController::class, 'index'])->name('shipments.index');
        Route::get('/shipments/{shipment}', [AdminShipmentController::class, 'show'])->name('shipments.show');
        Route::post('/shipments/{shipment}/receive-at-origin', [AdminShipmentController::class, 'receiveAtOrigin'])->name('shipments.receive-at-origin');
        Route::post('/shipments/{shipment}/start-sorting', [AdminShipmentController::class, 'startSorting'])->name('shipments.start-sorting');
        Route::post('/shipments/{shipment}/ready-for-dispatch', [AdminShipmentController::class, 'markReadyForDispatch'])->name('shipments.ready-for-dispatch');
        Route::post('/shipments/{shipment}/arrive-at-destination', [AdminShipmentController::class, 'arriveAtDestination'])->name('shipments.arrive-at-destination');
        Route::post('/shipments/{shipment}/ready-for-delivery', [AdminShipmentController::class, 'readyForDelivery'])->name('shipments.ready-for-delivery');
        Route::post('/shipments/{shipment}/delivery-task', [AdminShipmentController::class, 'assignDelivery'])->name('shipments.delivery-task.store');
        Route::post('/shipments/{shipment}/documents', [AdminShipmentController::class, 'uploadDocument'])->name('shipments.documents.store');
        Route::get('/shipments/{shipment}/documents/{document}/download', [AdminShipmentController::class, 'downloadDocument'])->name('shipments.documents.download');
    });

Route::middleware(['auth', 'active', 'permission:shipments.operations'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/transfers', [AdminTransferController::class, 'index'])->name('transfers.index');
        Route::get('/transfers/create', [AdminTransferController::class, 'create'])->name('transfers.create');
        Route::post('/transfers', [AdminTransferController::class, 'store'])->name('transfers.store');
        Route::get('/transfers/{transfer}', [AdminTransferController::class, 'show'])->name('transfers.show');
        Route::post('/transfers/{transfer}/shipments', [AdminTransferController::class, 'addShipment'])->name('transfers.shipments.store');
        Route::post('/transfers/{transfer}/dispatch', [AdminTransferController::class, 'dispatch'])->name('transfers.dispatch');
        Route::post('/transfers/{transfer}/receive', [AdminTransferController::class, 'receive'])->name('transfers.receive');
        Route::post('/transfers/{transfer}/close', [AdminTransferController::class, 'close'])->name('transfers.close');
    });

Route::middleware(['auth', 'active'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/payment-reports', [AdminPaymentReportController::class, 'index'])->name('payment-reports.index');
    });

Route::middleware(['auth', 'active', 'permission:shipments.operations'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/delivery-tasks', [AdminDeliveryTaskController::class, 'index'])->name('delivery-tasks.index');
        Route::get('/delivery-tasks/{task}', [AdminDeliveryTaskController::class, 'show'])->name('delivery-tasks.show');
        Route::get('/operations-reports', [AdminOperationsReportController::class, 'index'])->name('operations-reports.index');
        Route::get('/branch-performance-reports', [AdminBranchPerformanceReportController::class, 'index'])->name('branch-performance-reports.index');
        Route::post('/delivery-tasks/{task}/start', [AdminDeliveryTaskController::class, 'start'])->name('delivery-tasks.start');
        Route::post('/delivery-tasks/{task}/attempts', [AdminDeliveryTaskController::class, 'attempt'])->name('delivery-tasks.attempts.store');
        Route::post('/delivery-tasks/{task}/resume', [AdminDeliveryTaskController::class, 'resume'])->name('delivery-tasks.resume');
        Route::post('/delivery-tasks/{task}/complete', [AdminDeliveryTaskController::class, 'complete'])->name('delivery-tasks.complete');
        Route::get('/delivery-tasks/{task}/proof', [AdminDeliveryTaskController::class, 'downloadProof'])->name('delivery-tasks.proof');
    });

Route::middleware(['auth', 'active', 'permission:shipments.operations'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::post('/shipments/{shipment}/payments/cash', [AdminPaymentController::class, 'collect'])->name('shipments.payments.cash');
        Route::post('/payments/{payment}/reverse', [AdminPaymentController::class, 'reverse'])->name('payments.reverse');
    });

Route::middleware(['auth', 'active', 'permission:branches.manage'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/branches', [AdminBranchController::class, 'index'])->name('branches.index');
        Route::get('/branches/create', [AdminBranchController::class, 'create'])->name('branches.create');
        Route::post('/branches', [AdminBranchController::class, 'store'])->name('branches.store');
        Route::get('/branches/{branch}/edit', [AdminBranchController::class, 'edit'])->name('branches.edit');
        Route::put('/branches/{branch}', [AdminBranchController::class, 'update'])->name('branches.update');
            Route::get('/geography/states', [AdminStateController::class, 'index'])->name('geography.states.index');
            Route::get('/geography/states/create', [AdminStateController::class, 'create'])->name('geography.states.create');
            Route::post('/geography/states', [AdminStateController::class, 'store'])->name('geography.states.store');
            Route::get('/geography/states/{state}/edit', [AdminStateController::class, 'edit'])->name('geography.states.edit');
            Route::put('/geography/states/{state}', [AdminStateController::class, 'update'])->name('geography.states.update');
            Route::get('/geography/cities', [AdminCityController::class, 'index'])->name('geography.cities.index');
            Route::get('/geography/cities/create', [AdminCityController::class, 'create'])->name('geography.cities.create');
            Route::post('/geography/cities', [AdminCityController::class, 'store'])->name('geography.cities.store');
            Route::get('/geography/cities/{city}/edit', [AdminCityController::class, 'edit'])->name('geography.cities.edit');
            Route::put('/geography/cities/{city}', [AdminCityController::class, 'update'])->name('geography.cities.update');
        Route::get('/branch-assignments', [AdminBranchAssignmentController::class, 'index'])->name('branch-assignments.index');
        Route::put('/branch-assignments/{user}', [AdminBranchAssignmentController::class, 'update'])->name('branch-assignments.update');
        Route::get('/sorting-centers', [AdminSortingCenterController::class, 'index'])->name('sorting-centers.index');
        Route::get('/sorting-centers/create', [AdminSortingCenterController::class, 'create'])->name('sorting-centers.create');
        Route::post('/sorting-centers', [AdminSortingCenterController::class, 'store'])->name('sorting-centers.store');
        Route::get('/sorting-centers/{sortingCenter}/edit', [AdminSortingCenterController::class, 'edit'])->name('sorting-centers.edit');
        Route::put('/sorting-centers/{sortingCenter}', [AdminSortingCenterController::class, 'update'])->name('sorting-centers.update');
    });

Route::middleware(['auth', 'active', 'permission:users.manage'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/system-status', [AdminSystemController::class, 'status'])->name('system-status');
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::get('/roles', [AdminRoleController::class, 'index'])->name('roles.index');
        Route::get('/roles/create', [AdminRoleController::class, 'create'])->name('roles.create');
        Route::post('/roles', [AdminRoleController::class, 'store'])->name('roles.store');
        Route::get('/roles/{role}/edit', [AdminRoleController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/{role}', [AdminRoleController::class, 'update'])->name('roles.update');
        Route::delete('/roles/{role}', [AdminRoleController::class, 'destroy'])->name('roles.destroy');
    });

Route::middleware(['auth', 'active', 'permission:pricing.manage'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/pricing-rules', [AdminPricingRuleController::class, 'index'])->name('pricing-rules.index');
        Route::get('/pricing-rules/create', [AdminPricingRuleController::class, 'create'])->name('pricing-rules.create');
        Route::post('/pricing-rules', [AdminPricingRuleController::class, 'store'])->name('pricing-rules.store');
        Route::get('/pricing-rules/{pricingRule}/edit', [AdminPricingRuleController::class, 'edit'])->name('pricing-rules.edit');
        Route::put('/pricing-rules/{pricingRule}', [AdminPricingRuleController::class, 'update'])->name('pricing-rules.update');
    });

Route::middleware(['auth', 'active', 'permission:services.manage'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/service-types', [AdminServiceTypeController::class, 'index'])->name('service-types.index');
        Route::get('/service-types/create', [AdminServiceTypeController::class, 'create'])->name('service-types.create');
        Route::post('/service-types', [AdminServiceTypeController::class, 'store'])->name('service-types.store');
        Route::get('/service-types/{serviceType}/edit', [AdminServiceTypeController::class, 'edit'])->name('service-types.edit');
        Route::put('/service-types/{serviceType}', [AdminServiceTypeController::class, 'update'])->name('service-types.update');
    });

Route::middleware(['auth', 'active', 'permission:support.manage'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/support-tickets', [AdminSupportController::class, 'index'])->name('support.index');
        Route::get('/support-tickets/{ticket}', [AdminSupportController::class, 'show'])->name('support.show');
        Route::put('/support-tickets/{ticket}/assign', [AdminSupportController::class, 'assign'])->name('support.assign');
        Route::post('/support-tickets/{ticket}/reply', [AdminSupportController::class, 'reply'])->name('support.reply');
        Route::post('/support-tickets/{ticket}/close', [AdminSupportController::class, 'close'])->name('support.close');
    });

Route::middleware(['auth', 'active', 'permission:audit.view'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/audit', [AdminAuditController::class, 'index'])->name('audit.index');
    });

Route::middleware(['auth', 'active'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    });
