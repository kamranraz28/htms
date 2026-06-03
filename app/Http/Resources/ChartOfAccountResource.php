<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChartOfAccountResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'account_category_id' => $this->account_category_id,
            'property_id' => $this->property_id,
            'branch_id' => $this->branch_id,
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'opening_balance' => $this->opening_balance,
            'current_balance' => $this->current_balance,
            'balance' => $this->opening_balance + $this->current_balance,
            'is_active' => $this->is_active,
            'is_default' => $this->is_default,
            'category' => $this->whenLoaded('accountCategory'),
            'property' => new PropertyResource($this->whenLoaded('property')),
            'entries_count' => $this->whenCounted('journalEntryLines'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
