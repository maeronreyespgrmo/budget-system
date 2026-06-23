<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBudgetApprovalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'budget_item_id' => ['required', 'exists:budget_items,id'],
            'status' => ['required', Rule::in(['approved', 'rejected', 'returned'])],
            'remarks' => ['nullable', 'string'],
            'approved_at' => ['required', 'date'],
        ];
    }
}
