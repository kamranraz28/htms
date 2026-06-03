<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'property_id' => $this->property_id,
            'branch_id' => $this->branch_id,
            'building_id' => $this->building_id,
            'floor_id' => $this->floor_id,
            'room_type_id' => $this->room_type_id,
            'room_number' => $this->room_number,
            'room_name' => $this->room_name,
            'floor_plan' => $this->floor_plan,
            'status' => $this->status,
            'notes' => $this->notes,
            'room_type' => new RoomTypeResource($this->whenLoaded('roomType')),
            'building' => $this->whenLoaded('building', fn() => ['id' => $this->building->id, 'name' => $this->building->name]),
            'floor' => $this->whenLoaded('floor', fn() => ['id' => $this->floor->id, 'name' => $this->floor->name]),
            'housekeeping_tasks_count' => $this->whenCounted('housekeepingTasks'),
            'current_maintenance' => $this->whenLoaded('maintenances', fn() => $this->maintenances->where('status', 'scheduled')->first()),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
