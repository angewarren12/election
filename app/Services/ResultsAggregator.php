<?php

namespace App\Services;

use App\Models\VotingResult;
use App\Models\VotingOffice;
use App\Models\VotingPlace;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Collection;

class ResultsAggregator
{
    /**
     * Get latest consolidated totals for a voting office.
     * Returns zeros if no results exist yet.
     */
    public static function getOfficeTotals(int $officeId): array
    {
        $cacheKey = self::keyOffice($officeId);
        $ttl = self::ttl();

        return Cache::remember($cacheKey, $ttl, function () use ($officeId) {
            $latest = self::getLatestResultForOffice($officeId);

            if (!$latest) {
                return [
                    'total_registered_voters' => 0,
                    'total_voters' => 0,
                    'total_valid_votes' => 0,
                    'total_invalid_votes' => 0,
                    'blank_votes' => 0,
                    'participation_rate' => 0,
                    'validity_rate' => 0,
                ];
            }

            $registered = (int) ($latest->total_registered_voters ?? 0);
            $voters = (int) ($latest->total_voters ?? 0);
            $valid = (int) ($latest->total_valid_votes ?? 0);
            $invalid = (int) ($latest->total_invalid_votes ?? 0);
            $blank = (int) ($latest->blank_votes ?? 0);

            $participation = $registered > 0 ? round(($voters / $registered) * 100, 2) : 0;
            $validity = $voters > 0 ? round(($valid / $voters) * 100, 2) : 0;

            return [
                'total_registered_voters' => $registered,
                'total_voters' => $voters,
                'total_valid_votes' => $valid,
                'total_invalid_votes' => $invalid,
                'blank_votes' => $blank,
                'participation_rate' => $participation,
                'validity_rate' => $validity,
            ];
        });
    }

    /**
     * Aggregate totals for a voting place by summing latest totals of its offices.
     */
    public static function getPlaceTotals(int $placeId): array
    {
        $cacheKey = self::keyPlace($placeId);
        $ttl = self::ttl();

        return Cache::remember($cacheKey, $ttl, function () use ($placeId) {
            $offices = VotingOffice::where('voting_place_id', $placeId)->pluck('id');

            $sum = [
                'total_registered_voters' => 0,
                'total_voters' => 0,
                'total_valid_votes' => 0,
                'total_invalid_votes' => 0,
            ];

            foreach ($offices as $officeId) {
                $t = self::getOfficeTotals($officeId);
                $sum['total_registered_voters'] += $t['total_registered_voters'];
                $sum['total_voters'] += $t['total_voters'];
                $sum['total_valid_votes'] += $t['total_valid_votes'];
                $sum['total_invalid_votes'] += $t['total_invalid_votes'];
            }

            $participation = $sum['total_registered_voters'] > 0
                ? round(($sum['total_voters'] / $sum['total_registered_voters']) * 100, 2)
                : 0;
            $validity = $sum['total_voters'] > 0
                ? round(($sum['total_valid_votes'] / $sum['total_voters']) * 100, 2)
                : 0;

            $sum['participation_rate'] = $participation;
            $sum['validity_rate'] = $validity;

            return $sum;
        });
    }

    /**
     * Aggregate totals for the election (optionally provide scope filters later).
     */
    public static function getElectionTotals(int $electionId): array
    {
        $cacheKey = self::keyElection($electionId);
        $ttl = self::ttl();

        return Cache::remember($cacheKey, $ttl, function () use ($electionId) {
            // Latest row per office (any candidate) to read consolidated totals
            $latestPerOffice = self::getLatestResultsPerOffice($electionId);

            if ($latestPerOffice->isEmpty()) {
                return [
                    'total_registered_voters' => 0,
                    'total_voters' => 0,
                    'valid_votes' => 0,
                    'invalid_votes' => 0,
                    'participation_rate' => 0,
                    'validity_rate' => 0,
                    'candidate_totals' => [],
                ];
            }

            $totalRegistered = (int) $latestPerOffice->sum('total_registered_voters');
            $totalVoters = (int) $latestPerOffice->sum('total_voters');
            $validVotes = (int) $latestPerOffice->sum('total_valid_votes');
            $invalidVotes = (int) $latestPerOffice->sum('total_invalid_votes');
            $blankVotes = (int) $latestPerOffice->sum('blank_votes');

            $participation = $totalRegistered > 0 ? round(($totalVoters / $totalRegistered) * 100, 2) : 0;
            $validity = $totalVoters > 0 ? round(($validVotes / $totalVoters) * 100, 2) : 0;

            // Candidate breakdown using latest result PER (office, candidate)
            $latestPerOfficeCandidate = self::getLatestResultsPerOfficeCandidate($electionId);
            $byCandidate = [];
            foreach ($latestPerOfficeCandidate as $row) {
                $cid = $row->candidate_id;
                if (!isset($byCandidate[$cid])) {
                    $byCandidate[$cid] = [
                        'candidate' => $row->candidate,
                        'total_votes' => 0,
                        'percentage' => 0,
                    ];
                }
                $byCandidate[$cid]['total_votes'] += (int) $row->votes_received;
            }

            // Compute percentages on valid votes
            foreach ($byCandidate as &$entry) {
                $entry['percentage'] = $validVotes > 0
                    ? round(($entry['total_votes'] / $validVotes) * 100, 2)
                    : 0;
            }
            // Sort desc by votes
            uasort($byCandidate, function ($a, $b) {
                return $b['total_votes'] <=> $a['total_votes'];
            });

            $payload = [
                'total_registered_voters' => $totalRegistered,
                'total_voters' => $totalVoters,
                'valid_votes' => $validVotes,
                'invalid_votes' => $invalidVotes,
                'blank_votes' => $blankVotes,
                'participation_rate' => $participation,
                'validity_rate' => $validity,
                'candidate_totals' => array_values($byCandidate),
            ];

            // simple structured log for observability
            \Log::info('ResultsAggregator.election_totals_computed', [
                'election_id' => $electionId,
                'payload' => $payload,
            ]);

            return $payload;
        });
    }

    /**
     * Helper: latest single row per office for election.
     */
    public static function getLatestResultsPerOffice(int $electionId): Collection
    {
        $rows = VotingResult::where('election_id', $electionId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('voting_office_id')
            ->map(function ($group) {
                return $group->first();
            });

        return collect(array_values($rows->all()));
    }

    /**
     * Helper: latest row per (office, candidate) for election.
     */
    public static function getLatestResultsPerOfficeCandidate(int $electionId): Collection
    {
        $rows = VotingResult::where('election_id', $electionId)
            ->with('candidate')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($r) {
                return $r->voting_office_id . '-' . $r->candidate_id;
            })
            ->map(function ($group) {
                return $group->first();
            });

        return collect(array_values($rows->all()));
    }

    /**
     * Helper: latest row for an office (any candidate row carries consolidated totals).
     */
    public static function getLatestResultForOffice(int $officeId)
    {
        return VotingResult::where('voting_office_id', $officeId)
            ->orderBy('created_at', 'desc')
            ->first();
    }

    /**
     * Invalidate caches for office/place/election when results change.
     */
    public static function invalidateForOffice(int $electionId, int $officeId, ?int $placeId = null): void
    {
        Cache::forget(self::keyOffice($officeId));
        if ($placeId) {
            Cache::forget(self::keyPlace($placeId));
        }
        Cache::forget(self::keyElection($electionId));
    }

    private static function keyOffice(int $officeId): string
    {
        return "agg:office:" . $officeId;
    }

    private static function keyPlace(int $placeId): string
    {
        return "agg:place:" . $placeId;
    }

    private static function keyElection(int $electionId): string
    {
        return "agg:election:" . $electionId;
    }

    private static function ttl(): int
    {
        return (int) (config('cache.results_ttl', 300));
    }
}


