<?php

namespace App\Providers;

use App\Interfaces\BranchRepositoryInterface;
use App\Interfaces\GuestRepositoryInterface;
use App\Interfaces\PermissionRepositoryInterface;
use App\Interfaces\PropertyRepositoryInterface;
use App\Interfaces\ReservationRepositoryInterface;
use App\Interfaces\RoleRepositoryInterface;
use App\Interfaces\RoomRepositoryInterface;
use App\Interfaces\UserRepositoryInterface;
use App\Repositories\BranchRepository;
use App\Repositories\GuestRepository;
use App\Repositories\PermissionRepository;
use App\Repositories\PropertyRepository;
use App\Repositories\ReservationRepository;
use App\Repositories\RoleRepository;
use App\Repositories\RoomRepository;
use App\Models\KOT;
use App\Models\MenuItem;
use App\Models\MenuCategory;
use App\Models\Outlet;
use App\Models\PosOrder;
use App\Models\PosPayment;
use App\Models\Recipe;
use App\Models\Table;
use App\Models\TableReservation;
use App\Policies\RestaurantPolicy;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PropertyRepositoryInterface::class, PropertyRepository::class);
        $this->app->bind(BranchRepositoryInterface::class, BranchRepository::class);
        $this->app->bind(RoomRepositoryInterface::class, RoomRepository::class);
        $this->app->bind(GuestRepositoryInterface::class, GuestRepository::class);
        $this->app->bind(ReservationRepositoryInterface::class, ReservationRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(PermissionRepositoryInterface::class, PermissionRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);

        // Super admin bypasses all authorization checks
        Gate::before(function ($user, $ability) {
            if ($user->hasRole('super-admin')) {
                return true;
            }

            // Grant access to restaurant-manager and cashier for all abilities
            if ($user->hasAnyRole(['restaurant-manager', 'cashier', 'property-admin'])) {
                return true;
            }

            if (method_exists($user, 'hasPermissionTo')) {
                try {
                    $result = $user->hasPermissionTo($ability);
                    if ($result !== null) {
                        return $result;
                    }
                } catch (\Spatie\Permission\Exceptions\PermissionDoesNotExist $e) {
                    return null;
                }
            }

            return null;
        });

        // Restaurant authorization: grant access to restaurant roles
        Gate::define('viewFinancialReports', function ($user) {
            return $user->hasAnyRole(['super-admin', 'property-admin', 'accountant']);
        });

        // Register restaurant policy for all restaurant models
        $restaurantModels = [
            Outlet::class,
            Table::class,
            MenuCategory::class,
            MenuItem::class,
            KOT::class,
            PosOrder::class,
            PosPayment::class,
            TableReservation::class,
            Recipe::class,
        ];

        foreach ($restaurantModels as $model) {
            Gate::policy($model, RestaurantPolicy::class);
        }
    }
}
