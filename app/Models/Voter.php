<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

/**
 * Voters authenticate on the separate "voter" guard using only their voting_id.
 */
class Voter extends Authenticatable
{
    /** Unambiguous characters (no 0/O, 1/I/L) so printed IDs are easy to type. */
    private const ID_ALPHABET = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    protected $fillable = ['full_name', 'voting_id'];

    protected $rememberTokenName = null;

    protected static function booted(): void
    {
        static::creating(function (Voter $voter) {
            if (blank($voter->voting_id)) {
                $voter->voting_id = static::generateVotingId();
            }
            $voter->voting_id = Str::upper($voter->voting_id);
        });
    }

    public static function generateVotingId(): string
    {
        do {
            $code = '';
            for ($i = 0; $i < 5; $i++) {
                $code .= self::ID_ALPHABET[random_int(0, strlen(self::ID_ALPHABET) - 1)];
            }
            $id = "VOTE-{$code}";
        } while (static::where('voting_id', $id)->exists());

        return $id;
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }

    public function getAuthPassword(): string
    {
        return '';
    }
}
