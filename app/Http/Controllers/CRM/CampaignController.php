<?php

namespace App\Http\Controllers\CRM;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCampaignRequest;
use App\Models\Campaign;
use App\Repositories\CampaignRepository;
use App\Repositories\PropertyRepository;
use App\Services\CRMMarketingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class CampaignController extends Controller
{
    public function __construct(
        protected CampaignRepository $campaignRepo,
        protected CRMMarketingService $crmService,
        protected PropertyRepository $propertyRepo,
    ) {}

    public function index(): Response
    {
        $this->authorize('manage-campaigns');

        return $this->renderInertia('CRM/Campaigns/Index', [
            'campaigns' => Campaign::with('property')
                ->orderBy('created_at', 'desc')
                ->paginate($this->getPerPage()),
            'filters' => $this->getFilterParams(),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('manage-campaigns');

        return $this->renderInertia('CRM/Campaigns/Create', [
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function store(StoreCampaignRequest $request): RedirectResponse
    {
        $this->campaignRepo->create($request->validated());

        return $this->redirectRoute('crm.campaigns.index', 'Campaign created successfully');
    }

    public function show(int $id): Response
    {
        $campaign = Campaign::with('property', 'analytics')->findOrFail($id);
        $this->authorize('view', $campaign);

        return $this->renderInertia('CRM/Campaigns/Show', ['campaign' => $campaign]);
    }

    public function send(int $id): RedirectResponse
    {
        $campaign = Campaign::findOrFail($id);
        $this->authorize('update', $campaign);

        $result = $this->crmService->sendCampaign($id);

        return $this->redirectBack($result['message'], $result['success'] ? 'success' : 'error');
    }

    public function edit(int $id): Response
    {
        $campaign = Campaign::findOrFail($id);
        $this->authorize('update', $campaign);

        return $this->renderInertia('CRM/Campaigns/Edit', [
            'campaign' => $campaign,
            'properties' => $this->propertyRepo->getActiveProperties(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $campaign = Campaign::findOrFail($id);
        $this->authorize('update', $campaign);
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:email,sms,both,push',
            'subject' => 'nullable|string|max:255',
            'content' => 'required|string',
            'audience' => 'required|in:all_guests,vip,corporate,new,repeat,blacklist',
            'scheduled_at' => 'nullable|date',
            'status' => 'required|in:draft,scheduled,sending,sent,cancelled',
        ]);

        $this->campaignRepo->update($id, $validated);

        return $this->redirectRoute('crm.campaigns.index', 'Campaign updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $campaign = Campaign::findOrFail($id);
        $this->authorize('delete', $campaign);
        $campaign->delete();

        return $this->redirectRoute('crm.campaigns.index', 'Campaign deleted successfully');
    }
}
