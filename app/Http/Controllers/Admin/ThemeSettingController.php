<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class ThemeSettingController extends Controller
{
    public function index(): Response
    {
        $this->authorize('configureTheme');

        return $this->renderInertia('Admin/ThemeSettings/Index', [
            'theme' => [
                'primary_color' => setting('theme.primary_color', '#2563eb'),
                'secondary_color' => setting('theme.secondary_color', '#64748b'),
                'logo' => setting('theme.logo'),
                'favicon' => setting('theme.favicon'),
                'login_background' => setting('theme.login_background'),
                'font_family' => setting('theme.font_family', 'Inter'),
                'sidebar_collapsed' => setting('theme.sidebar_collapsed', false),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $this->authorize('configureTheme');
        $validated = $request->validate([
            'primary_color' => 'required|string|max:20',
            'secondary_color' => 'required|string|max:20',
            'logo' => 'nullable|string|max:255',
            'favicon' => 'nullable|string|max:255',
            'login_background' => 'nullable|string|max:255',
            'font_family' => 'nullable|string|max:100',
            'sidebar_collapsed' => 'boolean',
        ]);

        foreach ($validated as $key => $value) {
            setting(["theme.{$key}" => $value]);
        }

        return $this->redirectBack('Theme updated successfully');
    }
}
