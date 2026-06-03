<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoomResource;
use App\Models\Room;
use App\Repositories\RoomRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function __construct(protected RoomRepository $roomRepo) {}

    public function index(): JsonResponse
    {
        $rooms = $this->roomRepo->paginate(request('per_page', 15));

        return $this->jsonSuccess(RoomResource::collection($rooms));
    }

    public function show(int $id): JsonResponse
    {
        $room = $this->roomRepo->findOrFail($id);

        return $this->jsonSuccess(new RoomResource($room->load('roomType', 'building', 'floor')));
    }

    public function availability(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'room_type_id' => 'nullable|exists:room_types,id',
            'adults' => 'nullable|integer|min:1',
            'children' => 'nullable|integer|min:0',
        ]);

        $query = Room::where('property_id', $validated['property_id'])->where('status', 'available');

        if (isset($validated['room_type_id'])) {
            $query->where('room_type_id', $validated['room_type_id']);
        }

        $rooms = $query->with('roomType')->get();

        return $this->jsonSuccess(RoomResource::collection($rooms));
    }

    public function search(Request $request): JsonResponse
    {
        $query = Room::with('roomType', 'building', 'floor');

        if ($request->filled('property_id')) {
            $query->where('property_id', $request->property_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('room_type_id')) {
            $query->where('room_type_id', $request->room_type_id);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qry) use ($q) {
                $qry->where('room_number', 'like', "%{$q}%")
                    ->orWhere('room_name', 'like', "%{$q}%");
            });
        }

        return $this->jsonSuccess(RoomResource::collection($query->paginate($request->per_page, 15)));
    }
}
