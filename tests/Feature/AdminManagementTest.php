<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\User;
use App\Models\Vote;
use App\Models\Voter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_creates_an_election_with_positions(): void
    {
        $this->actingAs($this->admin)->post('/admin/elections', [
            'title' => 'Class Officers', 'status' => 'active',
            'positions' => ['President', '', 'Treasurer'],
        ])->assertRedirect();

        $election = Election::firstOrFail();
        $this->assertSame(['President', 'Treasurer'], $election->positions->pluck('name')->all());
    }

    public function test_admin_adds_a_candidate_with_a_photo(): void
    {
        Storage::fake('public');
        $election = Election::create(['title' => 'E', 'status' => 'active']);
        $position = $election->positions()->create(['name' => 'President']);

        $this->actingAs($this->admin)->post("/admin/elections/{$election->id}/candidates", [
            'first_name' => 'Olivia', 'last_name' => 'Bennett', 'homeroom' => '12-A',
            'party_name' => 'Unity', 'position_id' => $position->id,
            'photo' => UploadedFile::fake()->image('olivia.jpg', 300, 300),
        ])->assertRedirect()->assertSessionHasNoErrors();

        $candidate = Candidate::firstOrFail();
        $this->assertStringStartsWith('candidates/', $candidate->photo_path);
        Storage::disk('public')->assertExists($candidate->photo_path);
    }

    public function test_candidate_validation(): void
    {
        $election = Election::create(['title' => 'E', 'status' => 'active']);
        $other = Election::create(['title' => 'Other', 'status' => 'active']);
        $foreignPosition = $other->positions()->create(['name' => 'President']);

        $this->actingAs($this->admin)->post("/admin/elections/{$election->id}/candidates", [
            'position_id' => $foreignPosition->id,
            'photo' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors(['first_name', 'last_name', 'homeroom', 'party_name', 'position_id', 'photo']);
    }

    public function test_adding_a_voter_generates_a_unique_voting_id(): void
    {
        $this->actingAs($this->admin)->post('/admin/voters', ['full_name' => 'Jamie Rivera'])->assertRedirect('/admin/voters');

        $voter = Voter::firstOrFail();
        $this->assertMatchesRegularExpression('/^VOTE-[A-Z2-9]{5}$/', $voter->voting_id);

        $this->actingAs($this->admin)->get('/admin/voters?search=jamie')->assertOk()->assertSee($voter->voting_id);
    }

    public function test_toggle_status_and_tally(): void
    {
        $election = Election::create(['title' => 'E', 'status' => 'active']);
        $position = $election->positions()->create(['name' => 'President']);
        $a = $election->candidates()->create(['position_id' => $position->id, 'first_name' => 'A', 'last_name' => 'One', 'homeroom' => '1', 'party_name' => 'P']);
        $b = $election->candidates()->create(['position_id' => $position->id, 'first_name' => 'B', 'last_name' => 'Two', 'homeroom' => '1', 'party_name' => 'Q']);
        foreach ([$a, $a, $a, $b] as $i => $candidate) {
            Vote::create(['election_id' => $election->id, 'position_id' => $position->id, 'candidate_id' => $candidate->id,
                'voter_id' => Voter::create(['full_name' => "V$i"])->id]);
        }

        $this->actingAs($this->admin)->patch("/admin/elections/{$election->id}/toggle");
        $this->assertSame('completed', $election->fresh()->status);

        $this->actingAs($this->admin)->getJson("/admin/elections/{$election->id}/tally")
            ->assertOk()
            ->assertJsonPath('ballots', 4)
            ->assertJsonPath('positions.0.candidates.0.name', 'A One')
            ->assertJsonPath('positions.0.candidates.0.votes', 3)
            ->assertJsonPath('positions.0.candidates.0.percentage', 75)
            ->assertJsonPath('positions.0.candidates.0.leading', true);

        // Candidates with votes are protected from deletion.
        $this->actingAs($this->admin)->delete("/admin/candidates/{$a->id}")->assertSessionHas('error');
        $this->assertModelExists($a);
    }

    public function test_dashboard_kpis(): void
    {
        Storage::fake('public');
        $this->seed();

        $this->actingAs(User::where('email', 'admin@school.edu')->first())
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Student Council Elections 2026')
            ->assertSee('Student Council Elections 2025');
    }
}
