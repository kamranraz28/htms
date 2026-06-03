<?php

namespace App\Services;

use App\Repositories\UserRepository;
use App\Repositories\PropertyRepository;
use App\Repositories\ReservationRepository;
use App\Repositories\InvoiceRepository;

class SuperAdminModuleService extends BaseService
{
    public function __construct(
        protected UserRepository $userRepo,
        protected PropertyRepository $propertyRepo,
        protected ReservationRepository $reservationRepo,
        protected InvoiceRepository $invoiceRepo,
    ) {}

    public function getDashboardData(): array
    {
        return $this->tryCatch(function () {
            return $this->success([
                'total_properties'    => $this->propertyRepo->all()->count(),
                'total_users'         => $this->userRepo->all()->count(),
                'total_reservations'  => $this->reservationRepo->all()->count(),
                'total_revenue'       => $this->invoiceRepo->all()->sum('total_amount'),
                'active_properties'   => $this->propertyRepo->getActiveProperties()->count(),
            ]);
        });
    }

    public function getUserAnalytics(): array
    {
        return $this->tryCatch(function () {
            $users = $this->userRepo->all();
            return $this->success([
                'total'            => $users->count(),
                'by_role'          => $users->groupBy(fn($u) => $u->roles->first()?->name ?? 'unassigned')->map->count(),
                'recent_registrations' => $this->userRepo->paginate(10),
            ]);
        });
    }

    public function getPropertyAnalytics(): array
    {
        return $this->tryCatch(function () {
            $properties = $this->propertyRepo->all();
            return $this->success([
                'total'           => $properties->count(),
                'active'          => $properties->where('status', 'active')->count(),
                'inactive'        => $properties->where('status', '!=', 'active')->count(),
                'revenue_by_property' => $properties->mapWithKeys(fn($p) => [
                    $p->name => $this->invoiceRepo->findByField('property_id', $p->id)->sum('total_amount')
                ]),
            ]);
        });
    }
}
