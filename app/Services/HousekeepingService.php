<?php

namespace App\Services;

use App\Repositories\HousekeepingTaskRepository;
use App\Repositories\RoomRepository;
use App\Repositories\EmployeeRepository;

class HousekeepingService extends BaseService
{
    public function __construct(
        protected HousekeepingTaskRepository $taskRepo,
        protected RoomRepository $roomRepo,
        protected EmployeeRepository $employeeRepo,
    ) {}

    public function getDashboardData($propertyId): array
    {
        return $this->tryCatch(function () use ($propertyId) {
            $tasks = $this->taskRepo->findByProperty($propertyId);
            return $this->success([
                'total'       => $tasks->count(),
                'pending'     => $tasks->where('status', 'pending')->count(),
                'in_progress' => $tasks->where('status', 'in_progress')->count(),
                'completed'   => $tasks->where('status', 'completed')->count(),
                'rooms_to_clean' => $this->roomRepo->findByField('property_id', $propertyId)
                    ->where('status', 'cleaning')->count(),
            ]);
        });
    }

    public function assignTask(array $data): array
    {
        return $this->tryCatch(function () use ($data) {
            $task = $this->taskRepo->create([
                'property_id'  => $data['property_id'],
                'room_id'      => $data['room_id'] ?? null,
                'assigned_to'  => $data['assigned_to'],
                'task_type'    => $data['task_type'],
                'priority'     => $data['priority'] ?? 'normal',
                'status'       => 'pending',
                'notes'        => $data['notes'] ?? null,
                'scheduled_at' => $data['scheduled_at'] ?? now(),
            ]);
            return $this->success($task->load('assignee'), 'Task assigned successfully');
        });
    }

    public function updateTaskStatus($taskId, $status): array
    {
        return $this->tryCatch(function () use ($taskId, $status) {
            $data = ['status' => $status];
            if ($status === 'in_progress') {
                $data['started_at'] = now();
            }
            if ($status === 'completed') {
                $data['completed_at'] = now();
                $task = $this->taskRepo->findOrFail($taskId);
                if ($task->room_id) {
                    $this->roomRepo->updateStatus($task->room_id, 'available');
                }
            }
            $task = $this->taskRepo->update($taskId, $data);
            return $this->success($task, 'Task status updated successfully');
        });
    }

    public function generateCleaningSchedule($propertyId): array
    {
        return $this->tryCatch(function () use ($propertyId) {
            $rooms = $this->roomRepo->findByField('property_id', $propertyId)
                ->whereIn('status', ['occupied', 'checkout'])
                ->sortByDesc('updated_at');

            $employees = $this->employeeRepo->findByField('property_id', $propertyId)
                ->where('department', 'housekeeping');

            $schedule = collect();
            $rooms->each(function ($room) use ($schedule) {
                $schedule->push([
                    'room'       => $room,
                    'priority'   => $room->status === 'checkout' ? 'high' : 'normal',
                    'scheduled'  => now()->addMinutes(30 * $schedule->count()),
                ]);
            });

            return $this->success([
                'schedule'  => $schedule,
                'rooms'     => $rooms->count(),
                'staff'     => $employees->count(),
            ]);
        });
    }
}
