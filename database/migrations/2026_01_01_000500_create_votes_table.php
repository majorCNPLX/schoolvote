<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id')->constrained()->cascadeOnDelete();
            $table->foreignId('position_id')->constrained()->cascadeOnDelete();
            $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
            $table->foreignId('voter_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            // A voter can cast exactly one vote per position per election.
            $table->unique(['election_id', 'position_id', 'voter_id'], 'votes_one_per_position_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
