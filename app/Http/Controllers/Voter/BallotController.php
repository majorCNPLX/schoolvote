<?php

namespace App\Http\Controllers\Voter;

use App\Http\Controllers\Controller;
use App\Http\Requests\BallotRequest;
use App\Models\Election;
use App\Models\Vote;
use App\Models\Voter;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BallotController extends Controller
{
    public function index(): View
    {
        $voter = $this->voter();

        $elections = Election::active()
            ->withCount('positions')
            ->withExists(['votes as has_voted' => fn ($q) => $q->where('voter_id', $voter->id)])
            ->latest()
            ->get();

        return view('voter.elections.index', compact('elections', 'voter'));
    }

    public function show(Election $election): View|RedirectResponse
    {
        if (! $election->isActive()) {
            return redirect()->route('voter.elections.index')->with('error', 'Voting for this election is closed.');
        }

        if ($election->hasVoted($this->voter())) {
            return redirect()->route('voter.elections.confirmation', $election);
        }

        $election->load(['positions' => fn ($q) => $q->has('candidates'), 'positions.candidates']);

        return view('voter.elections.ballot', compact('election'));
    }

    public function store(BallotRequest $request, Election $election): RedirectResponse
    {
        $voter = $this->voter();

        if (! $election->isActive()) {
            return redirect()->route('voter.elections.index')->with('error', 'Voting for this election is closed.');
        }

        try {
            DB::transaction(function () use ($request, $election, $voter) {
                // Lock the election row so concurrent submissions by the same voter are serialised.
                Election::whereKey($election->id)->lockForUpdate()->first();

                if (Vote::where('election_id', $election->id)->where('voter_id', $voter->id)->exists()) {
                    throw new \DomainException('already_voted');
                }

                $now = now();
                $rows = collect($request->validated('votes'))->map(fn ($candidateId, $positionId) => [
                    'election_id' => $election->id,
                    'position_id' => (int) $positionId,
                    'candidate_id' => (int) $candidateId,
                    'voter_id' => $voter->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->values()->all();

                Vote::insert($rows);
            });
        } catch (\DomainException|UniqueConstraintViolationException) {
            return redirect()->route('voter.elections.confirmation', $election)
                ->with('error', 'You have already voted in this election. Each voter may only vote once.');
        }

        return redirect()->route('voter.elections.confirmation', $election)
            ->with('just_voted', true);
    }

    public function confirmation(Election $election): View|RedirectResponse
    {
        $voter = $this->voter();

        $votes = Vote::with(['position', 'candidate'])
            ->where('election_id', $election->id)
            ->where('voter_id', $voter->id)
            ->get()
            ->sortBy(fn (Vote $v) => [$v->position->sort_order, $v->position_id]);

        if ($votes->isEmpty()) {
            return redirect()->route('voter.elections.show', $election);
        }

        return view('voter.elections.confirmation', compact('election', 'votes'));
    }

    private function voter(): Voter
    {
        return Auth::guard('voter')->user();
    }
}
