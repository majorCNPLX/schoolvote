<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Position extends Model
{
    protected $fillable = ['election_id', 'name', 'max_votes', 'sort_order'];

    protected function casts(): array
    {
        return ['max_votes' => 'integer', 'sort_order' => 'integer'];
    }

    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class)->orderBy('last_name')->orderBy('first_name');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }
}
