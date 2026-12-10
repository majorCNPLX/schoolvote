<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PositionRequest extends FormRequest
{
    protected $errorBag = 'position';

    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        $election = $this->route('election') ?? $this->route('position')?->election;

        return [
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('positions', 'name')
                    ->where('election_id', $election->id)
                    ->ignore($this->route('position')),
            ],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return ['name.unique' => 'This election already has a position with that name.'];
    }
}
