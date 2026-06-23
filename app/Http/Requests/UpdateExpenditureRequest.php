<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateExpenditureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'budget_item_id' => ['required', 'exists:budget_items,id'],
            'obligation_id' => ['nullable', 'exists:obligations,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payee' => ['required', 'string', 'max:255'],
            'voucher_no' => ['nullable', 'string', 'max:255'],
            'date_paid' => ['required', 'date'],
        ];
    }
}
