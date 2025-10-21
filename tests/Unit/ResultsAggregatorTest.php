<?php

namespace Tests\Unit;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\VotingOffice;
use App\Models\VotingPlace;
use App\Models\VotingResult;
use App\Services\ResultsAggregator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResultsAggregatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_office_totals_are_zero_when_no_results(): void
    {
        $place = VotingPlace::factory()->create();
        $office = VotingOffice::factory()->create([ 'voting_place_id' => $place->id ]);

        $totals = ResultsAggregator::getOfficeTotals($office->id);
        $this->assertSame(0, $totals['total_registered_voters']);
        $this->assertSame(0, $totals['total_voters']);
        $this->assertSame(0, $totals['total_valid_votes']);
        $this->assertSame(0, $totals['total_invalid_votes']);
        $this->assertSame(0.0, $totals['participation_rate']);
        $this->assertSame(0.0, $totals['validity_rate']);
    }

    public function test_election_totals_aggregate_latest_per_office(): void
    {
        $election = Election::factory()->create();
        $place = VotingPlace::factory()->create(['election_id' => $election->id]);
        $office = VotingOffice::factory()->create(['voting_place_id' => $place->id]);
        $candidate = Candidate::factory()->create(['election_id' => $election->id]);

        // First snapshot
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

        // Newer snapshot replaces totals
        VotingResult::factory()->create([
            'election_id' => $election->id,
            'voting_office_id' => $office->id,
            'candidate_id' => $candidate->id,
            'votes_received' => 20,
            'total_registered_voters' => 200,
            'total_voters' => 120,
            'total_valid_votes' => 118,
            'blank_votes' => 1,
            'total_invalid_votes' => 1,
        ]);

        $totals = ResultsAggregator::getElectionTotals($election->id);
        $this->assertSame(200, $totals['total_registered_voters']);
        $this->assertSame(120, $totals['total_voters']);
        $this->assertSame(118, $totals['valid_votes']);
        $this->assertSame(1, $totals['invalid_votes']);
        $this->assertNotEmpty($totals['candidate_totals']);
    }
}


