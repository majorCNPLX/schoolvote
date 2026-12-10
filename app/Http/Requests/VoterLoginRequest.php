<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class VoterLoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $id = Str::upper(preg_replace('/\s+/', '', (string) $this->input('voting_id')));

        // Accept the code with or without the "VOTE-" prefix.
        if ($id !== '' && ! str_starts_with($id, 'VOTE-')) {
            $id = 'VOTE-'.ltrim(preg_replace('/^VOTE/', '', $id), '-');
        }

        $this->merge(['voting_id' => $id]);
    }

    public function rules(): array
    {
        return [
            'voting_id' => ['required', 'string', 'max:20', 'exists:voters,voting_id'],
        ];
    }

    public function messages(): array
    {
        return [
            'voting_id.required' => 'Please enter your Voting ID.',
            'voting_id.exists' => "We couldn't find that Voting ID. Check the code and try again.",
        ];
    }
}
