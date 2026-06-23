<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBudgetItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'agency_id' => ['required', 'exists:agencies,id'],
            'fiscal_year_id' => ['required', 'exists:fiscal_years,id'],
            'category_id' => ['required', 'exists:budget_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'approved_amount' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['draft', 'submitted', 'approved', 'rejected'])],
        ];
    }
}
