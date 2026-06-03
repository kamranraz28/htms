<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomTypeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'property_id' => $this->property_id,
            'room_category_id' => $this->room_category_id,
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'max_adults' => $this->max_adults,
            'max_children' => $this->max_children,
            'max_occupancy' => $this->max_occupancy,
            'size_sqft' => $this->size_sqft,
            'bed_configuration' => $this->bed_configuration,
            'amenities' => $this->amenities,
            'photos' => $this->photos,
            'base_price' => $this->base_price,
            'status' => $this->status,
            'rooms_count' => $this->whenCounted('rooms'),
            'room_category' => $this->whenLoaded('roomCategory', fn() => ['id' => $this->roomCategory->id, 'name' => $this->roomCategory->name]),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
