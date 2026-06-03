<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MenuItemResource;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function categories(Request $request): JsonResponse
    {
        $categories = MenuCategory::with('menuItems')
            ->where('is_active', true);

        if ($request->filled('outlet_id')) {
            $categories->where('outlet_id', $request->outlet_id);
        }

        return $this->jsonSuccess($categories->orderBy('display_order')->get());
    }

    public function items(Request $request): JsonResponse
    {
        $items = MenuItem::where('status', 'active')->where('is_available', true);

        if ($request->filled('outlet_id')) {
            $items->where('outlet_id', $request->outlet_id);
        }
        if ($request->filled('category_id')) {
            $items->where('menu_category_id', $request->category_id);
        }

        return $this->jsonSuccess(MenuItemResource::collection($items->with('modifiers')->get()));
    }

    public function show(int $id): JsonResponse
    {
        $item = MenuItem::with('modifiers', 'menuCategory', 'outlet')->findOrFail($id);

        return $this->jsonSuccess(new MenuItemResource($item));
    }
}
