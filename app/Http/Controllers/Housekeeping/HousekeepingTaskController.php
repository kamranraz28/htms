<?php

namespace App\Http\Controllers\Housekeeping;

use App\Http\Controllers\Controller;
use App\Models\HousekeepingTask;
use App\Models\Property;
use App\Models\Room;
use App\Models\User;
use App\Repositories\EmployeeRepository;
use App\Repositories\HousekeepingTaskRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class HousekeepingTaskController extends Controller
{
    public function __construct(
        protected HousekeepingTaskRepository $taskRepo,
        protected EmployeeRepository $employeeRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('manage-housekeeping');

        return $this->renderInertia('Housekeeping/Tasks/Index', [
            'tasks' => $this->taskRepo->paginate($this->getPerPage())->through(fn ($task) => $task->load('room', 'assignedTo')),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-housekeeping');

        return $this->renderInertia('Housekeeping/Tasks/Create', [
            'rooms' => Room::with('roomType')->get(),
            'employees' => User::whereHas('roles', fn($q) => $q->where('name', 'housekeeping-staff'))->get(),
            'properties' => Property::all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manage-housekeeping');
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'room_id' => 'required|exists:rooms,id',
            'task_type' => 'required|in:cleaning,deep_clean,turn_down,maintenance,inspection,laundry,other',
            'priority' => 'required|in:low,medium,high,urgent',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'scheduled_time' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $this->taskRepo->create($validated);

        return $this->redirectRoute('housekeeping.tasks.index', 'Task created successfully');
    }

    public function show(int $id): Response
    {
        $task = $this->taskRepo->findOrFail($id);
        $this->authorize('manage-housekeeping');

        return $this->renderInertia('Housekeeping/Tasks/Show', [
            'task' => $task->load('room', 'assignedTo', 'createdBy'),
        ]);
    }

    public function edit(int $id): Response
    {
        $task = $this->taskRepo->findOrFail($id);
        $this->authorize('manage-housekeeping');

        return $this->renderInertia('Housekeeping/Tasks/Edit', [
            'task' => $task,
            'rooms' => Room::with('roomType')->get(),
            'employees' => User::whereHas('roles', fn($q) => $q->where('name', 'housekeeping-staff'))->get(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $task = $this->taskRepo->findOrFail($id);
        $this->authorize('manage-housekeeping');
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'task_type' => 'required|in:cleaning,deep_clean,turn_down,maintenance,inspection,laundry,other',
            'priority' => 'required|in:low,medium,high,urgent',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'scheduled_time' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $this->taskRepo->update($id, $validated);

        return $this->redirectRoute('housekeeping.tasks.index', 'Task updated successfully');
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $task = $this->taskRepo->findOrFail($id);
        $this->authorize('manage-housekeeping');
        $validated = $request->validate([
            'status' => 'required|in:pending,assigned,in_progress,completed,cancelled',
        ]);

        $data = ['status' => $validated['status']];
        if ($validated['status'] === 'completed') {
            $data['completed_at'] = now();
            $data['completed_by'] = auth()->id();
        }

        $this->taskRepo->update($id, $data);
        if ($validated['status'] === 'completed' && $task->room) {
            $task->room->update(['status' => 'available']);
        }

        return $this->redirectBack("Task status updated to {$validated['status']}");
    }

    public function assign(Request $request, int $id): RedirectResponse
    {
        $task = $this->taskRepo->findOrFail($id);
        $this->authorize('manage-housekeeping');
        $validated = $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);

        $this->taskRepo->update($id, ['assigned_to' => $validated['assigned_to'], 'status' => 'assigned']);

        return $this->redirectBack('Task assigned successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $task = $this->taskRepo->findOrFail($id);
        $this->authorize('manage-housekeeping');
        $this->taskRepo->delete($id);

        return $this->redirectRoute('housekeeping.tasks.index', 'Task deleted successfully');
    }
}
