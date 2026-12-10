<?php

namespace App\Http\Requests;

use App\Models\Election;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class BallotRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('voter')->check();
    }

    public function rules(): array
    {
        return [
            'votes' => ['required', 'array'],
            'votes.*' => ['required', 'integer'],
        ];
    }

    public function messages(): array
    {
        return ['votes.required' => 'Please make your selections before submitting.'];
    }

    /**
     * Ensure every position (that has candidates) has exactly one valid choice
     * belonging to that position in this election.
     */
    public function after(): array
    {
        return [function (Validator $validator) {
            /** @var Election $election */
            $election = $this->route('election');
            $election->loadMissing('positions.candidates');
            $choices = (array) $this->input('votes', []);

            $validPositionIds = $election->positions->pluck('id')->map(fn ($id) => (string) $id)->all();
            foreach (array_keys($choices) as $positionId) {
                if (! in_array((string) $positionId, $validPositionIds, true)) {
                    $validator->errors()->add('votes', 'Your ballot contains an invalid position.');

                    return;
                }
            }

            foreach ($election->positions as $position) {
                if ($position->candidates->isEmpty()) {
                    continue;
                }
                $choice = $choices[$position->id] ?? null;
                if ($choice === null) {
                    $validator->errors()->add("votes.{$position->id}", "Please choose a candidate for {$position->name}.");
                } elseif (! $position->candidates->contains('id', (int) $choice)) {
                    $validator->errors()->add("votes.{$position->id}", "Invalid choice for {$position->name}.");
                }
            }
        }];
    }
}
