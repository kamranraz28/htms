<?php

namespace App\Services;

use App\Models\ActivityBooking;
use App\Models\Activity;
use App\Models\TherapistSchedule;

class RecreationService extends BaseService
{
    public function bookActivity(array $data): array
    {
        return $this->tryCatch(function () use ($data) {
            $booking = ActivityBooking::create([
                'guest_id'     => $data['guest_id'],
                'activity_id'  => $data['activity_id'],
                'booking_date' => $data['booking_date'],
                'start_time'   => $data['start_time'],
                'end_time'     => $data['end_time'],
                'participants' => $data['participants'] ?? 1,
                'status'       => 'confirmed',
                'total_amount' => $data['total_amount'] ?? 0,
                'notes'        => $data['notes'] ?? null,
            ]);

            return $this->success($booking->load('activity', 'guest'), 'Activity booked');
        });
    }

    public function checkAvailability($activityId, $date): array
    {
        return $this->tryCatch(function () use ($activityId, $date) {
            $activity = Activity::findOrFail($activityId);
            $bookings = ActivityBooking::where('activity_id', $activityId)
                ->whereDate('booking_date', $date)
                ->where('status', 'confirmed')
                ->count();

            $available = $activity->capacity - $bookings;
            return $this->success([
                'activity'        => $activity,
                'date'            => $date,
                'booked'          => $bookings,
                'capacity'        => $activity->capacity,
                'available_slots' => max(0, $available),
            ]);
        });
    }

    public function manageTherapistSchedule(array $data): array
    {
        return $this->tryCatch(function () use ($data) {
            $schedule = TherapistSchedule::updateOrCreate(
                ['therapist_id' => $data['therapist_id'], 'date' => $data['date']],
                [
                    'start_time' => $data['start_time'],
                    'end_time'   => $data['end_time'],
                    'is_available' => $data['is_available'] ?? true,
                ]
            );

            return $this->success($schedule, 'Schedule updated');
        });
    }
}
