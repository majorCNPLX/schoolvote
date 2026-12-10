<?php

namespace Tests\Feature;

use App\Models\Election;
use App\Models\Vote;
use App\Models\Voter;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VotingTest extends TestCase
{
    use RefreshDatabase;

    private Election $election;

    private Voter $voter;

    protected function setUp(): void
    {
        parent::setUp();

        $this->election = Election::create(['title' => 'Council', 'status' => 'active']);
        foreach (['President', 'Secretary'] as $i => $name) {
            $position = $this->election->positions()->create(['name' => $name, 'sort_order' => $i + 1]);
            foreach (['A', 'B'] as $suffix) {
                $this->election->candidates()->create([
                    'position_id' => $position->id, 'first_name' => $name, 'last_name' => $suffix,
                    'homeroom' => '10-A', 'party_name' => 'Party '.$suffix,
                ]);
            }
        }
        $this->voter = Voter::create(['full_name' => 'Mia Johnson']);
    }

    private function ballot(): array
    {
        return $this->election->positions()->with('candidates')->get()
            ->mapWithKeys(fn ($p) => [$p->id => $p->candidates->first()->id])->all();
    }

    public function test_voter_sees_active_elections_and_ballot(): void
    {
        Election::create(['title' => 'Old one', 'status' => 'completed']);

        $this->actingAs($this->voter, 'voter')->get('/vote/elections')
            ->assertOk()->assertSee('Council')->assertDontSee('Old one')->assertSee('Vote now');

        $this->actingAs($this->voter, 'voter')->get("/vote/elections/{$this->election->id}")
            ->assertOk()->assertSee('President A')->assertSee('Party B')->assertSee('10-A');
    }

    public function test_voter_can_cast_a_ballot_once(): void
    {
        $this->actingAs($this->voter, 'voter')
            ->post("/vote/elections/{$this->election->id}", ['votes' => $this->ballot()])
            ->assertRedirect("/vote/elections/{$this->election->id}/confirmation");

        $this->assertSame(2, Vote::where('voter_id', $this->voter->id)->count());

        // Second submission is refused and nothing new is stored.
        $this->actingAs($this->voter, 'voter')
            ->post("/vote/elections/{$this->election->id}", ['votes' => $this->ballot()])
            ->assertSessionHas('error');
        $this->assertSame(2, Vote::count());

        $this->actingAs($this->voter, 'voter')->get('/vote/elections')->assertSee('You voted');
        $this->actingAs($this->voter, 'voter')->get("/vote/elections/{$this->election->id}")
            ->assertRedirect("/vote/elections/{$this->election->id}/confirmation");
    }

    public function test_every_position_requires_a_valid_candidate(): void
    {
        $ballot = $this->ballot();
        $positionIds = array_keys($ballot);

        // Missing a position.
        $this->actingAs($this->voter, 'voter')
            ->post("/vote/elections/{$this->election->id}", ['votes' => [$positionIds[0] => $ballot[$positionIds[0]]]])
            ->assertSessionHasErrors("votes.{$positionIds[1]}");

        // Candidate from another position.
        $this->actingAs($this->voter, 'voter')
            ->post("/vote/elections/{$this->election->id}", ['votes' => [$positionIds[0] => $ballot[$positionIds[1]], $positionIds[1] => $ballot[$positionIds[1]]]])
            ->assertSessionHasErrors("votes.{$positionIds[0]}");

        $this->assertSame(0, Vote::count());
    }

    public function test_completed_elections_do_not_accept_votes(): void
    {
        $this->election->update(['status' => 'completed']);

        $this->actingAs($this->voter, 'voter')
            ->post("/vote/elections/{$this->election->id}", ['votes' => $this->ballot()])
            ->assertRedirect('/vote/elections');
        $this->assertSame(0, Vote::count());
    }

    public function test_database_unique_index_blocks_double_votes(): void
    {
        $position = $this->election->positions()->first();
        $candidate = $position->candidates()->first();
        $row = ['election_id' => $this->election->id, 'position_id' => $position->id, 'candidate_id' => $candidate->id, 'voter_id' => $this->voter->id];

        Vote::create($row);
        $this->expectException(UniqueConstraintViolationException::class);
        Vote::create($row);
    }
}
