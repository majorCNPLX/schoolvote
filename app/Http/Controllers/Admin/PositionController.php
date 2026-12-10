<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PositionRequest;
use App\Models\Election;
use App\Models\Position;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class PositionController extends Controller
{
    public function store(PositionRequest $request, Election $election): RedirectResponse
    {
        $election->positions()->create([
            'name' => $request->validated('name'),
            'sort_order' => $request->validated('sort_order') ?? ((int) $election->positions()->max('sort_order') + 1),
        ]);

        return redirect()->to(route('admin.elections.edit', $election).'#positions')
            ->with('success', "Position \"{$request->validated('name')}\" added.");
    }

    public function update(PositionRequest $request, Position $position): RedirectResponse
    {
        $position->update([
            'name' => $request->validated('name'),
            'sort_order' => $request->validated('sort_order') ?? $position->sort_order,
        ]);

        return redirect()->to(route('admin.elections.edit', $position->election_id).'#position-'.$position->id)
            ->with('success', 'Position updated.');
    }

    public function destroy(Position $position): RedirectResponse
    {
        if ($position->votes()->exists()) {
            return back()->with('error', "\"{$position->name}\" already has votes recorded and cannot be deleted.");
        }

        Storage::disk('public')->delete($position->candidates()->whereNotNull('photo_path')->pluck('photo_path')->all());
        $position->delete();

        return redirect()->to(route('admin.elections.edit', $position->election_id).'#positions')
            ->with('success', "Position \"{$position->name}\" removed.");
    }
}
