<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'legal_name' => $this->legal_name,
            'registration_number' => $this->registration_number,
            'tax_number' => $this->tax_number,
            'address_line_1' => $this->address_line_1,
            'address_line_2' => $this->address_line_2,
            'city' => $this->city,
            'state' => $this->state,
            'postal_code' => $this->postal_code,
            'country' => $this->country,
            'phone' => $this->phone,
            'email' => $this->email,
            'website' => $this->website,
            'timezone' => $this->timezone,
            'currency' => $this->currency,
            'date_format' => $this->date_format,
            'logo' => $this->logo,
            'check_in_time' => $this->check_in_time,
            'check_out_time' => $this->check_out_time,
            'max_adults_per_room' => $this->max_adults_per_room,
            'max_children_per_room' => $this->max_children_per_room,
            'status' => $this->status,
            'settings' => $this->settings,
            'branches' => BranchResource::collection($this->whenLoaded('branches')),
            'rooms_count' => $this->whenCounted('rooms'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
