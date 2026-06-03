<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreJournalEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', \App\Models\JournalEntry::class);
    }

    public function rules(): array
    {
        return [
            'property_id' => 'required|exists:properties,id',
            'branch_id' => 'nullable|exists:branches,id',
            'entry_date' => 'required|date',
            'description' => 'required|string',
            'reference_type' => 'nullable|string|max:100',
            'reference_id' => 'nullable|integer',
            'lines' => 'required|array|min:2',
            'lines.*.account_id' => 'required|exists:chart_of_accounts,id',
            'lines.*.debit' => 'nullable|numeric|min:0',
            'lines.*.credit' => 'nullable|numeric|min:0',
            'lines.*.description' => 'nullable|string',
        ];
    }
}
