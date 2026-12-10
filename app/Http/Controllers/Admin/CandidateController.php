<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CandidateRequest;
use App\Models\Candidate;
use App\Models\Election;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CandidateController extends Controller
{
    public function create(Request $request, Election $election): View|RedirectResponse
    {
        $election->load('positions');

        if ($election->positions->isEmpty()) {
            return redirect()->route('admin.elections.edit', $election)
                ->with('error', 'Add at least one position before adding candidates.');
        }

        $candidate = new Candidate(['position_id' => $request->integer('position') ?: null]);

        return view('admin.candidates.form', compact('election', 'candidate'));
    }

    public function store(CandidateRequest $request, Election $election): RedirectResponse
    {
        $data = $request->safe()->except(['photo', 'remove_photo']);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('candidates', 'public');
        }

        $candidate = $election->candidates()->create($data);

        $redirect = $request->boolean('add_another')
            ? redirect()->route('admin.candidates.create', [$election, 'position' => $candidate->position_id])
            : redirect()->to(route('admin.elections.edit', $election).'#position-'.$candidate->position_id);

        return $redirect->with('success', "{$candidate->full_name} added as a candidate.");
    }

    public function edit(Candidate $candidate): View
    {
        $election = $candidate->election->load('positions');

        return view('admin.candidates.form', compact('election', 'candidate'));
    }

    public function update(CandidateRequest $request, Candidate $candidate): RedirectResponse
    {
        $data = $request->safe()->except(['photo', 'remove_photo']);

        if ((int) $data['position_id'] !== $candidate->position_id && $candidate->votes()->exists()) {
            return back()->withInput()->with('error', 'This candidate already has votes and cannot be moved to another position.');
        }

        if ($request->hasFile('photo') || $request->boolean('remove_photo')) {
            if ($candidate->photo_path) {
                Storage::disk('public')->delete($candidate->photo_path);
            }
            $data['photo_path'] = $request->hasFile('photo')
                ? $request->file('photo')->store('candidates', 'public')
                : null;
        }

        $candidate->update($data);

        return redirect()->to(route('admin.elections.edit', $candidate->election_id).'#position-'.$candidate->position_id)
            ->with('success', "{$candidate->full_name} updated.");
    }

    public function destroy(Candidate $candidate): RedirectResponse
    {
        if ($candidate->votes()->exists()) {
            return back()->with('error', "{$candidate->full_name} already has votes recorded and cannot be deleted.");
        }

        if ($candidate->photo_path) {
            Storage::disk('public')->delete($candidate->photo_path);
        }
        $candidate->delete();

        return redirect()->to(route('admin.elections.edit', $candidate->election_id).'#position-'.$candidate->position_id)
            ->with('success', "{$candidate->full_name} removed.");
    }
}
