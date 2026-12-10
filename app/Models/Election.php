<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Election extends Model
{
    public const STATUS_ACTIVE = 'active';

    public const STATUS_COMPLETED = 'completed';

    public const STATUSES = [self::STATUS_ACTIVE, self::STATUS_COMPLETED];

    protected $fillable = ['title', 'description', 'status'];

    public function positions(): HasMany
    {
        return $this->hasMany(Position::class)->orderBy('sort_order')->orderBy('id');
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function hasVoted(Voter $voter): bool
    {
        return $this->votes()->where('voter_id', $voter->id)->exists();
    }

    /** Number of distinct voters who cast a ballot in this election. */
    public function turnout(): int
    {
        return $this->votes()->distinct()->count('voter_id');
    }

    /**
     * Tally grouped by position, ready for JSON / views.
     *
     * @return array<int, array<string, mixed>>
     */
    public function tally(): array
    {
        $this->load(['positions.candidates' => fn ($q) => $q->withCount('votes')]);

        return $this->positions->map(function (Position $position) {
            $total = $position->candidates->sum('votes_count');
            $max = $position->candidates->max('votes_count');

            return [
                'id' => $position->id,
                'name' => $position->name,
                'total_votes' => $total,
                'candidates' => $position->candidates
                    ->sortByDesc('votes_count')
                    ->values()
                    ->map(fn (Candidate $c) => [
                        'id' => $c->id,
                        'name' => $c->full_name,
                        'initials' => $c->initials,
                        'party' => $c->party_name,
                        'homeroom' => $c->homeroom,
                        'photo_url' => $c->photo_url,
                        'votes' => $c->votes_count,
                        'percentage' => $total > 0 ? round($c->votes_count / $total * 100, 1) : 0,
                        'leading' => $total > 0 && $c->votes_count === $max,
                    ])->all(),
            ];
        })->all();
    }
}
