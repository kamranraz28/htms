<?php

namespace App\Http\Controllers\PMS;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\GuestDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuestDocumentController extends Controller
{
    public function index(int $guestId): \Inertia\Response
    {
        $guest = Guest::findOrFail($guestId);
        $this->authorize('view', $guest);

        return $this->renderInertia('PMS/Guests/Documents', [
            'guest' => $guest,
            'documents' => $guest->documents,
        ]);
    }

    public function store(Request $request, int $guestId): RedirectResponse
    {
        $guest = Guest::findOrFail($guestId);
        $this->authorize('update', $guest);
        $validated = $request->validate([
            'document_type' => 'required|string|max:100',
            'document_name' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
            'notes' => 'nullable|string',
            'is_verified' => 'boolean',
        ]);

        $path = $request->file('file')->store("guests/{$guestId}/documents", 'public');

        $guest->documents()->create([
            'document_type' => $validated['document_type'],
            'document_name' => $validated['document_name'],
            'file_path' => $path,
            'notes' => $validated['notes'] ?? null,
            'is_verified' => $validated['is_verified'] ?? false,
            'uploaded_by' => auth()->id(),
        ]);

        return $this->redirectBack('Document uploaded successfully');
    }

    public function show(int $guestId, int $documentId): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $guest = Guest::findOrFail($guestId);
        $this->authorize('view', $guest);
        $document = GuestDocument::findOrFail($documentId);

        return Storage::disk('public')->download($document->file_path, $document->document_name);
    }

    public function destroy(int $guestId, int $documentId): RedirectResponse
    {
        $guest = Guest::findOrFail($guestId);
        $this->authorize('update', $guest);
        $document = GuestDocument::findOrFail($documentId);

        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return $this->redirectBack('Document deleted successfully');
    }
}
