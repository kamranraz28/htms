<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', \App\Models\Campaign::class);
    }

    public function rules(): array
    {
        return [
            'property_id' => 'required|exists:properties,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:email,sms,both,push',
            'subject' => 'nullable|string|max:255',
            'content' => 'required|string',
            'audience' => 'required|in:all_guests,vip,corporate,new,repeat,blacklist',
            'scheduled_at' => 'nullable|date',
            'status' => 'required|in:draft,scheduled,sending,sent,cancelled',
        ];
    }
}
