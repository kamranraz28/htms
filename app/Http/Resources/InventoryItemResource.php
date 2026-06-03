<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'property_id' => $this->property_id,
            'inventory_category_id' => $this->inventory_category_id,
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'unit_of_measure' => $this->unit_of_measure,
            'unit_cost' => $this->unit_cost,
            'selling_price' => $this->selling_price,
            'tax_percentage' => $this->tax_percentage,
            'reorder_level' => $this->reorder_level,
            'current_stock' => $this->current_stock,
            'minimum_stock' => $this->minimum_stock,
            'maximum_stock' => $this->maximum_stock,
            'is_stockable' => $this->is_stockable,
            'is_active' => $this->is_active,
            'stock_value' => $this->current_stock * $this->unit_cost,
            'needs_reorder' => $this->current_stock <= $this->reorder_level,
            'category' => $this->whenLoaded('inventoryCategory'),
            'stocks' => $this->whenLoaded('inventoryStocks'),
            'property' => new PropertyResource($this->whenLoaded('property')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
