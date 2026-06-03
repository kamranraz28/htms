<?php

namespace App\Services;

use App\Models\Visitor;

class VisitorManagementService extends BaseService
{
    public function registerVisitor(array $data): array
    {
        return $this->tryCatch(function () use ($data) {
            $visitor = Visitor::create([
                'name'              => $data['name'],
                'contact_number'    => $data['contact_number'],
                'email'             => $data['email'] ?? null,
                'company'           => $data['company'] ?? null,
                'purpose'           => $data['purpose'],
                'host'              => $data['host'] ?? null,
                'department'        => $data['department'] ?? null,
                'expected_check_in' => $data['expected_check_in'] ?? now(),
                'expected_check_out' => $data['expected_check_out'] ?? null,
                'status'            => 'checked_in',
                'checked_in_at'     => now(),
                'property_id'       => $data['property_id'],
                'badge_number'      => 'VIS-' . str_pad(Visitor::max('id') + 1, 6, '0', STR_PAD_LEFT),
            ]);

            return $this->success($visitor, 'Visitor registered');
        });
    }

    public function checkOutVisitor($visitorId): array
    {
        return $this->tryCatch(function () use ($visitorId) {
            $visitor = Visitor::findOrFail($visitorId);
            $visitor->update([
                'status'          => 'checked_out',
                'checked_out_at'  => now(),
            ]);

            return $this->success($visitor, 'Visitor checked out');
        });
    }

    public function generateVisitorPass($visitorId): array
    {
        return $this->tryCatch(function () use ($visitorId) {
            $visitor = Visitor::findOrFail($visitorId);

            $pass = [
                'badge_number'  => $visitor->badge_number,
                'visitor_name'  => $visitor->name,
                'company'       => $visitor->company,
                'host'          => $visitor->host,
                'purpose'       => $visitor->purpose,
                'check_in'      => $visitor->checked_in_at->format('Y-m-d H:i'),
                'valid_until'   => $visitor->expected_check_out?->format('Y-m-d H:i') ?? 'End of day',
            ];

            return $this->success($pass, 'Visitor pass generated');
        });
    }
}
