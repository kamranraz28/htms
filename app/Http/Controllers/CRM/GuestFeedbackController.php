<?php

namespace App\Http\Controllers\CRM;

use App\Http\Controllers\Controller;
use App\Models\GuestFeedback;
use App\Repositories\GuestFeedbackRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class GuestFeedbackController extends Controller
{
    public function __construct(protected GuestFeedbackRepository $feedbackRepo) {}

    public function index(): Response
    {
        $this->authorize('manage-crm');

        return $this->renderInertia('CRM/Feedback/Index', [
            'feedbacks' => GuestFeedback::with('guest', 'reservation')
                ->orderBy('created_at', 'desc')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function show(int $id): Response
    {
        $feedback = GuestFeedback::with('guest', 'reservation')->findOrFail($id);
        $this->authorize('manage-crm');

        return $this->renderInertia('CRM/Feedback/Show', ['feedback' => $feedback]);
    }

    public function markRead(int $id): RedirectResponse
    {
        $feedback = GuestFeedback::findOrFail($id);
        $this->authorize('manage-crm');
        $feedback->update(['is_read' => true]);

        return $this->redirectBack('Feedback marked as read');
    }

    public function destroy(int $id): RedirectResponse
    {
        $feedback = GuestFeedback::findOrFail($id);
        $this->authorize('manage-crm');
        $feedback->delete();

        return $this->redirectRoute('crm.feedback.index', 'Feedback deleted');
    }
}
