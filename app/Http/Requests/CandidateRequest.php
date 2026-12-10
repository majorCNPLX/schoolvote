<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CandidateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        $election = $this->route('election') ?? $this->route('candidate')?->election;

        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'homeroom' => ['required', 'string', 'max:50'],
            'party_name' => ['required', 'string', 'max:100'],
            'position_id' => [
                'required', 'integer',
                Rule::exists('positions', 'id')->where('election_id', $election->id),
            ],
            'photo' => [
                'nullable',
                'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=100,min_height=100',
            ],
            'remove_photo' => ['sometimes', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'party_name' => 'group / party name',
            'position_id' => 'position',
        ];
    }

    public function messages(): array
    {
        return [
            'photo.max' => 'The photo may not be larger than 2 MB.',
            'photo.dimensions' => 'The photo must be at least 100×100 pixels.',
        ];
    }
}
