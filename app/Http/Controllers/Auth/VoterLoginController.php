<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\VoterLoginRequest;
use App\Models\Voter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class VoterLoginController extends Controller
{
    public function create(): View
    {
        return view('auth.voter-login');
    }

    public function store(VoterLoginRequest $request): RedirectResponse
    {
        $voter = Voter::where('voting_id', $request->validated('voting_id'))->firstOrFail();

        Auth::guard('voter')->login($voter);
        $request->session()->regenerate();

        return redirect()->to($this->intendedWithin($request, '/vote', route('voter.elections.index')));
    }

    public function destroy(Request $request): RedirectResponse
    {
        // Only log out the voter guard; an admin session in the same browser stays intact.
        Auth::guard('voter')->logout();
        $request->session()->regenerateToken();
        $request->session()->migrate(true);

        return redirect()->route('voter.login')->with('status', 'You have been signed out. Thanks for voting!');
    }

    /** Only honour an "intended" URL that belongs to this guard's area (the session key is shared). */
    private function intendedWithin(Request $request, string $prefix, string $fallback): string
    {
        $intended = $request->session()->pull('url.intended');
        $path = $intended ? parse_url($intended, PHP_URL_PATH) : null;

        return $path && ($path === $prefix || str_starts_with($path, $prefix.'/')) ? $intended : $fallback;
    }
}
