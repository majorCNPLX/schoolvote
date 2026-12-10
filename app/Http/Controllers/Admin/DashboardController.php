<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\Position;
use App\Models\Vote;
use App\Models\Voter;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $activeIds = Election::active()->pluck('id');

        $stats = [
            'positions' => Position::count(),
            'active_positions' => Position::whereIn('election_id', $activeIds)->count(),
            'candidates' => Candidate::count(),
            'active_candidates' => Candidate::whereIn('election_id', $activeIds)->count(),
            'voters' => Voter::count(),
            'voted' => Vote::distinct()->count('voter_id'),
        ];
        $stats['turnout'] = $stats['voters'] > 0 ? round($stats['voted'] / $stats['voters'] * 100) : 0;

        $elections = Election::query()
            ->withCount(['positions', 'candidates'])
            ->selectSub(
                Vote::selectRaw('count(distinct voter_id)')->whereColumn('votes.election_id', 'elections.id'),
                'ballots_count'
            )
            ->orderByRaw("status = 'active' desc")
            ->latest()
            ->get();

        return view('admin.dashboard', compact('stats', 'elections'));
    }
}
