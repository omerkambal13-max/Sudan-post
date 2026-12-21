<?php

namespace App\Providers;

use App\Models\ShipmentRequest;
use App\Models\SupportTicket;
use App\Models\User;
use App\Policies\ShipmentRequestPolicy;
use App\Policies\SupportTicketPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Gate::policy(ShipmentRequest::class, ShipmentRequestPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(SupportTicket::class, SupportTicketPolicy::class);
        \Illuminate\Support\Facades\Gate::define('admin.viewShipmentRequests', fn (User $user): bool => $user->is_active && $user->hasPermission('shipments.review'));
        \Illuminate\Support\Facades\Gate::define('admin.acceptShipmentRequest', fn (User $user, ShipmentRequest $request): bool => $user->is_active && $user->hasPermission('shipments.review') && $request->status === 'pending_review');
        \Illuminate\Support\Facades\Gate::define('admin.viewTransfers', fn (User $user): bool => $user->is_active && $user->hasPermission('shipments.operations'));
        \Illuminate\Support\Facades\Gate::define('admin.manageTransfers', fn (User $user): bool => $user->is_active && $user->hasPermission('shipments.operations'));
        \Illuminate\Support\Facades\Gate::define('admin.manageBranches', fn (User $user): bool => $user->is_active && $user->hasPermission('branches.manage') && $user->hasRole('super_admin'));
        \Illuminate\Support\Facades\Gate::define('admin.manageUsers', fn (User $user): bool => $user->is_active && $user->hasPermission('users.manage') && $user->hasRole('super_admin'));
        \Illuminate\Support\Facades\Gate::define('admin.viewDashboard', fn (User $user): bool => $user->is_active && ($user->hasPermission('shipments.review') || $user->hasPermission('shipments.operations')));
        \Illuminate\Support\Facades\Gate::define('admin.viewShipments', fn (User $user): bool => $user->is_active && ($user->hasPermission('shipments.review') || $user->hasPermission('shipments.operations')));
        \Illuminate\Support\Facades\Gate::define('admin.manageShipmentOperations', fn (User $user): bool => $user->is_active && $user->hasPermission('shipments.operations'));
        \Illuminate\Support\Facades\Gate::define('admin.viewDeliveryTasks', fn (User $user): bool => $user->is_active && $user->hasPermission('shipments.operations'));
        \Illuminate\Support\Facades\Gate::define('admin.manageDeliveryTasks', fn (User $user): bool => $user->is_active && $user->hasPermission('shipments.operations'));
        \Illuminate\Support\Facades\Gate::define('admin.managePayments', fn (User $user): bool => $user->is_active && $user->hasPermission('shipments.operations'));
        \Illuminate\Support\Facades\Gate::define('admin.managePricing', fn (User $user): bool => $user->is_active && $user->hasRole('super_admin') && $user->hasPermission('pricing.manage'));
        \Illuminate\Support\Facades\Gate::define('admin.manageServices', fn (User $user): bool => $user->is_active && $user->hasRole('super_admin') && $user->hasPermission('services.manage'));
        \Illuminate\Support\Facades\Gate::define('admin.viewPaymentReports', fn (User $user): bool => $user->is_active && ($user->hasPermission('shipments.operations') || $user->hasPermission('shipments.review')));
        \Illuminate\Support\Facades\Gate::define('admin.manageSupport', fn (User $user): bool => $user->is_active && $user->hasPermission('support.manage'));
        \Illuminate\Support\Facades\Gate::define('admin.viewAudit', fn (User $user): bool => $user->is_active && $user->hasPermission('audit.view'));
        \Illuminate\Support\Facades\Gate::define('admin.viewReviews', fn (User $user): bool => $user->is_active && ($user->hasPermission('shipments.review') || $user->hasPermission('shipments.operations')));

        RateLimiter::for('login', function (Request $request): Limit {
            return Limit::perMinute(5)->by(strtolower((string) $request->input('login')) . '|' . $request->ip());
        });

        RateLimiter::for('register', function (Request $request): Limit {
            return Limit::perMinute(3)->by($request->ip());
        });

        RateLimiter::for('password-reset', function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->ip() . '|' . strtolower((string) $request->input('email')));
        });
    }
}
