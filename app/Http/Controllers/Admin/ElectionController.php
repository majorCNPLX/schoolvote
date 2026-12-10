<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ElectionRequest;
use App\Models\Election;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ElectionController extends Controller
{
    public function index(): View
    {
        $elections = Election::withCount(['positions', 'candidates'])
            ->selectSub(fn ($q) => $q->from('votes')->selectRaw('count(distinct voter_id)')->whereColumn('votes.election_id', 'elections.id'), 'ballots_count')
            ->orderByRaw("status = 'active' desc")
            ->latest()
            ->paginate(15);

        return view('admin.elections.index', compact('elections'));
    }

    public function create(): View
    {
        return view('admin.elections.create', ['election' => new Election(['status' => Election::STATUS_ACTIVE])]);
    }

    public function store(ElectionRequest $request): RedirectResponse
    {
        $election = DB::transaction(function () use ($request) {
            $election = Election::create($request->safe()->only(['title', 'description', 'status']));

            foreach ($request->validated('positions', []) as $index => $name) {
                $election->positions()->create(['name' => trim($name), 'sort_order' => $index + 1]);
            }

            return $election;
        });

        return redirect()->route('admin.elections.edit', $election)
            ->with('success', 'Election created. Now add candidates to each position.');
    }

    public function edit(Election $election): View
    {
        $election->load(['positions' => fn ($q) => $q->withCount('votes'), 'positions.candidates' => fn ($q) => $q->withCount('votes')]);

        return view('admin.elections.edit', [
            'election' => $election,
            'ballots' => $election->turnout(),
        ]);
    }

    public function update(ElectionRequest $request, Election $election): RedirectResponse
    {
        $election->update($request->safe()->only(['title', 'description', 'status']));

        return back()->with('success', 'Election details saved.');
    }

    public function destroy(Election $election): RedirectResponse
    {
        $photos = $election->candidates()->whereNotNull('photo_path')->pluck('photo_path')->all();

        $election->delete(); // positions, candidates and votes cascade at the database level
        Storage::disk('public')->delete($photos);

        return redirect()->route('admin.elections.index')->with('success', "Election \"{$election->title}\" deleted.");
    }

    public function toggle(Election $election): RedirectResponse
    {
        $election->update([
            'status' => $election->isActive() ? Election::STATUS_COMPLETED : Election::STATUS_ACTIVE,
        ]);

        $message = $election->isActive()
            ? "\"{$election->title}\" has been reopened for voting."
            : "\"{$election->title}\" has been marked as completed. Voting is closed.";

        return back()->with('success', $message);
    }

    public function tally(Election $election): JsonResponse
    {
        return response()->json([
            'id' => $election->id,
            'title' => $election->title,
            'description' => $election->description,
            'status' => $election->status,
            'ballots' => $election->turnout(),
            'updated_at' => now()->format('M j, Y g:i:s A'),
            'positions' => $election->tally(),
        ]);
    }
}
