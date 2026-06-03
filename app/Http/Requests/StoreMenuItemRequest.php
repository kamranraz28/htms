<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreMenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', \App\Models\MenuItem::class);
    }

    public function rules(): array
    {
        return [
            'outlet_id' => 'required|exists:outlets,id',
            'menu_category_id' => 'nullable|exists:menu_categories,id',
            'property_id' => 'required|exists:properties,id',
            'code' => 'required|string|max:50|unique:menu_items,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'tax_percentage' => 'nullable|numeric|min:0|max:100',
            'is_taxable' => 'boolean',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'allergen_info' => 'nullable|array',
            'ingredients' => 'nullable|array',
            'nutritional_info' => 'nullable|array',
            'preparation_time' => 'nullable|integer|min:0',
            'image' => 'nullable|string|max:255',
            'display_order' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
        ];
    }
}
