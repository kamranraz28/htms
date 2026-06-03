<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupController extends Controller
{
    public function index(): Response
    {
        $this->authorize('viewBackups');

        $backups = collect(Storage::disk('local')->files('backups'))
            ->map(fn($file) => [
                'name' => basename($file),
                'size' => Storage::disk('local')->size($file),
                'last_modified' => Storage::disk('local')->lastModified($file),
            ])
            ->sortByDesc('last_modified')
            ->values();

        return $this->renderInertia('Admin/Backups/Index', [
            'backups' => $backups,
        ]);
    }

    public function create(): RedirectResponse
    {
        $this->authorize('createBackups');

        Artisan::call('backup:run');

        return $this->redirectBack('Backup created successfully');
    }

    public function download(string $filename): StreamedResponse
    {
        $this->authorize('viewBackups');

        return Storage::disk('local')->download('backups/' . $filename);
    }

    public function restore(string $filename): RedirectResponse
    {
        $this->authorize('restoreBackups');

        Artisan::call('backup:restore', ['--file' => $filename]);

        return $this->redirectBack('Backup restored successfully');
    }

    public function destroy(string $filename): RedirectResponse
    {
        $this->authorize('deleteBackups');

        Storage::disk('local')->delete('backups/' . $filename);

        return $this->redirectBack('Backup deleted successfully');
    }
}
