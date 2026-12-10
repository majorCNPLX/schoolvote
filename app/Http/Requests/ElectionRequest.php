<?php

namespace App\Http\Requests;

use App\Models\Election;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ElectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    protected function prepareForValidation(): void
    {
        // Drop blank rows from the dynamic "positions" list on the create form.
        if (is_array($this->input('positions'))) {
            $this->merge([
                'positions' => array_values(array_filter(
                    $this->input('positions'),
                    fn ($name) => filled(is_string($name) ? trim($name) : $name)
                )),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(Election::STATUSES)],
            'positions' => ['sometimes', 'array', 'max:30'],
            'positions.*' => ['required', 'string', 'max:100', 'distinct:ignore_case'],
        ];
    }

    public function attributes(): array
    {
        return ['positions.*' => 'position name'];
    }
}
