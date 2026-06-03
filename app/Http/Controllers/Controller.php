<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller as BaseController;
use Inertia\Inertia;
use Inertia\Response;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function renderInertia(string $component, array $props = []): Response
    {
        return Inertia::render($component, $props);
    }

    protected function redirectBack(string $message, string $type = 'success'): RedirectResponse
    {
        return redirect()->back()->with($type, $message);
    }

    protected function redirectRoute(string $route, string $message, string $type = 'success', array $params = []): RedirectResponse
    {
        return redirect()->route($route, $params)->with($type, $message);
    }

    protected function jsonSuccess($data = null, string $message = 'Operation successful', int $code = 200): JsonResponse
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data], $code);
    }

    protected function jsonError(string $message = 'Operation failed', $data = null, int $code = 400): JsonResponse
    {
        return response()->json(['success' => false, 'message' => $message, 'data' => $data], $code);
    }

    protected function getPerPage(): int
    {
        return request()->input('per_page', 15);
    }

    protected function getFilterParams(): array
    {
        return request()->only(['search', 'sort_by', 'sort_order', 'status', 'property_id', 'branch_id']);
    }
}
