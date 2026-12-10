<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Voter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_matching_login_screen(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
        $this->get('/vote/elections')->assertRedirect('/login/voter');
    }

    public function test_admin_can_log_in(): void
    {
        User::factory()->admin()->create(['email' => 'admin@school.edu']);

        $this->post('/admin/login', ['email' => 'admin@school.edu', 'password' => 'password'])
            ->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated('web');
        $this->get('/admin/dashboard')->assertOk()->assertSee('Total voted');
    }

    public function test_non_admin_users_cannot_log_in_or_reach_admin_pages(): void
    {
        $user = User::factory()->create(['email' => 'teacher@school.edu']);

        $this->post('/admin/login', ['email' => 'teacher@school.edu', 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->actingAs($user)->get('/admin/dashboard')->assertRedirect('/admin/login');
    }

    public function test_voter_logs_in_with_voting_id_only(): void
    {
        $voter = Voter::create(['full_name' => 'Ava Thompson', 'voting_id' => 'VOTE-8X92K']);

        // Lower-case, without the prefix, is normalised.
        $this->post('/login/voter', ['voting_id' => ' 8x92k '])->assertRedirect('/vote/elections');
        $this->assertAuthenticatedAs($voter, 'voter');
        $this->assertGuest('web');
    }

    public function test_unknown_voting_id_is_rejected(): void
    {
        $this->post('/login/voter', ['voting_id' => 'VOTE-NOPE1'])->assertSessionHasErrors('voting_id');
        $this->assertGuest('voter');
    }

    public function test_voter_session_does_not_grant_admin_access(): void
    {
        $voter = Voter::create(['full_name' => 'Noah Patel']);

        $this->actingAs($voter, 'voter')->get('/admin/dashboard')->assertRedirect('/admin/login');
    }
}
