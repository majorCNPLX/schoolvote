<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VoterRequest;
use App\Models\Voter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VoterController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $status = $request->query('status');

        $voters = Voter::query()
            ->withCount(['votes as elections_voted' => fn ($q) => $q->select(DB::raw('count(distinct election_id)'))])
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('full_name', 'like', "%{$search}%")
                ->orWhere('voting_id', 'like', "%{$search}%")))
            ->when($status === 'voted', fn ($q) => $q->has('votes'))
            ->when($status === 'not_voted', fn ($q) => $q->doesntHave('votes'))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.voters.index', compact('voters', 'search', 'status'));
    }

    public function store(VoterRequest $request): RedirectResponse
    {
        $voter = Voter::create(['full_name' => $request->validated('full_name')]);

        return redirect()->route('admin.voters.index')
            ->with('success', "{$voter->full_name} registered.")
            ->with('new_voter', ['name' => $voter->full_name, 'voting_id' => $voter->voting_id]);
    }

    public function destroy(Voter $voter): RedirectResponse
    {
        if ($voter->votes()->exists()) {
            return back()->with('error', "{$voter->full_name} has already cast votes and cannot be removed.");
        }

        $voter->delete();

        return back()->with('success', "{$voter->full_name} removed.");
    }

    public function print(Request $request): View
    {
        $voters = Voter::orderBy('full_name')
            ->when($request->query('ids'), fn ($q, $ids) => $q->whereIn('id', explode(',', $ids)))
            ->get();

        return view('admin.voters.print', compact('voters'));
    }
}
