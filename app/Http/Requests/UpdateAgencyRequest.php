<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAgencyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $agencyId = $this->route('agency')?->id;

        return [
            'code' => ['required', 'string', 'max:50', Rule::unique('agencies', 'code')->ignore($agencyId)],
            'name' => ['required', 'string', 'max:255'],
            'parent_id' => ['nullable', 'exists:agencies,id', Rule::notIn([$agencyId])],
        ];
    }
}
