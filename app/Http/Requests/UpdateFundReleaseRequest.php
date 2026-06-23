<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFundReleaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'budget_item_id' => ['required', 'exists:budget_items,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'release_type' => ['required', Rule::in(['allotment', 'obligation', 'disbursement'])],
            'reference_no' => ['nullable', 'string', 'max:255'],
            'released_at' => ['required', 'date'],
        ];
    }
}
