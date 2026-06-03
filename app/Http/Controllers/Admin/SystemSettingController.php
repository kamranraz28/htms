<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class SystemSettingController extends Controller
{
    public function index(): Response
    {
        $this->authorize('viewAny', SystemSetting::class);

        return $this->renderInertia('Admin/Settings/Index', [
            'settings' => SystemSetting::orderBy('group')->orderBy('key')->get()->groupBy('group'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $this->authorize('update', SystemSetting::class);
        $validated = $request->validate([
            'settings' => 'required|array',
            'settings.*.key' => 'required|string|exists:system_settings,key',
            'settings.*.value' => 'nullable',
        ]);

        foreach ($validated['settings'] as $setting) {
            SystemSetting::where('key', $setting['key'])->update(['value' => $setting['value']]);
        }

        return $this->redirectBack('Settings updated successfully');
    }

    public function edit(string $group): Response
    {
        $this->authorize('update', SystemSetting::class);

        return $this->renderInertia('Admin/Settings/Edit', [
            'group' => $group,
            'settings' => SystemSetting::where('group', $group)->where('is_editable', true)->get(),
        ]);
    }
}
