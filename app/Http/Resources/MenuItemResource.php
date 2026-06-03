<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'outlet_id' => $this->outlet_id,
            'menu_category_id' => $this->menu_category_id,
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'cost' => $this->cost,
            'tax_percentage' => $this->tax_percentage,
            'is_taxable' => $this->is_taxable,
            'is_available' => $this->is_available,
            'is_featured' => $this->is_featured,
            'allergen_info' => $this->allergen_info,
            'ingredients' => $this->ingredients,
            'nutritional_info' => $this->nutritional_info,
            'preparation_time' => $this->preparation_time,
            'image' => $this->image,
            'display_order' => $this->display_order,
            'status' => $this->status,
            'category' => $this->whenLoaded('menuCategory', fn() => ['id' => $this->menuCategory->id, 'name' => $this->menuCategory->name]),
            'modifiers' => $this->whenLoaded('modifiers', fn() => $this->modifiers->map(fn($m) => [
                'id' => $m->id,
                'name' => $m->name,
                'price' => $m->price,
                'is_required' => $m->is_required,
                'max_selections' => $m->max_selections,
            ])),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
