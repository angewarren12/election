<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\User;
use App\Models\VotingOffice;
use App\Models\VotingPlace;
use App\Models\VotingResult;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResultsPagesTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        return $user;
    }

    public function test_global_results_page_loads(): void
    {
        $this->actingAsUser();
        $election = Election::factory()->create();
        $place = VotingPlace::factory()->create(['election_id' => $election->id]);
        $office = VotingOffice::factory()->create(['voting_place_id' => $place->id]);
        $candidate = Candidate::factory()->create(['election_id' => $election->id]);
        VotingResult::factory()->create([
            'election_id' => $election->id,
            'voting_office_id' => $office->id,
            'candidate_id' => $candidate->id,
            'votes_received' => 10,
            'total_registered_voters' => 100,
            'total_voters' => 60,
            'total_valid_votes' => 58,
            'blank_votes' => 1,
            'total_invalid_votes' => 1,
        ]);

        $resp = $this->get(route('elections.results', $election));
        $resp->assertStatus(200);
        $resp->assertSee((string)$election->name);
    }

    public function test_voting_place_results_page_loads(): void
    {
        $this->actingAsUser();
        $election = Election::factory()->create();
        $place = VotingPlace::factory()->create(['election_id' => $election->id]);
        $office = VotingOffice::factory()->create(['voting_place_id' => $place->id]);
        $candidate = Candidate::factory()->create(['election_id' => $election->id]);
        VotingResult::factory()->create([
            'election_id' => $election->id,
            'voting_office_id' => $office->id,
            'candidate_id' => $candidate->id,
            'votes_received' => 5,
            'total_registered_voters' => 50,
            'total_voters' => 30,
            'total_valid_votes' => 29,
            'blank_votes' => 0,
            'total_invalid_votes' => 1,
        ]);

        $resp = $this->get(route('elections.voting-place-results', [$election, $place]));
        $resp->assertStatus(200);
        $resp->assertSee((string)$place->name);
    }

    public function test_voting_office_results_page_loads(): void
    {
        $this->actingAsUser();
        $election = Election::factory()->create();
        $place = VotingPlace::factory()->create(['election_id' => $election->id]);
        $office = VotingOffice::factory()->create(['voting_place_id' => $place->id]);
        $candidate = Candidate::factory()->create(['election_id' => $election->id]);
        VotingResult::factory()->create([
            'election_id' => $election->id,
            'voting_office_id' => $office->id,
            'candidate_id' => $candidate->id,
            'votes_received' => 7,
            'total_registered_voters' => 80,
            'total_voters' => 40,
            'total_valid_votes' => 39,
            'blank_votes' => 0,
            'total_invalid_votes' => 1,
        ]);

        $resp = $this->get(route('elections.office-results', [$election, $office]));
        $resp->assertStatus(200);
        $resp->assertSee((string)$office->name);
    }
}


