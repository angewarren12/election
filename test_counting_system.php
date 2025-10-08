<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Election;
use App\Models\CountSession;
use App\Models\VotingCount;
use App\Models\User;
use App\Models\VotingOffice;

echo "=== Test du Nouveau Système de Comptage ===\n\n";

// Récupérer l'élection active
$election = Election::where('is_active', true)->first();
if (!$election) {
    echo "❌ Aucune élection active trouvée!\n";
    exit(1);
}

echo "📊 Élection active: {$election->name}\n";

// Créer une session de comptage pour aujourd'hui
$session = CountSession::create([
    'election_id' => $election->id,
    'session_name' => 'Session Test - ' . now()->format('d/m/Y'),
    'start_time' => now()->startOfDay(),
    'status' => 'active',
    'description' => 'Session de test pour le nouveau système'
]);

echo "✅ Session créée: {$session->session_name}\n";

// Récupérer quelques bureaux de vote pour tester
$votingOffices = VotingOffice::whereHas('votingPlace', function($q) use ($election) {
    $q->where('election_id', $election->id);
})->limit(5)->get();

echo "🏢 Bureaux de vote trouvés: " . $votingOffices->count() . "\n";

// Récupérer un superviseur pour tester
$supervisor = User::whereHas('roles', function($q) {
    $q->where('name', 'commune_supervisor');
})->first();

if (!$supervisor) {
    echo "❌ Aucun superviseur trouvé!\n";
    exit(1);
}

echo "👤 Superviseur test: {$supervisor->name}\n";

// Créer quelques comptages de test
$totalCounts = 0;
foreach ($votingOffices as $office) {
    $countValue = rand(1, 3); // 1 à 3 comptages par bureau
    
    for ($i = 0; $i < $countValue; $i++) {
        VotingCount::create([
            'voting_office_id' => $office->id,
            'counted_by' => $supervisor->id,
            'count_value' => 1,
            'counted_at' => now()->subMinutes(rand(0, 120)), // Dans les 2 dernières heures
            'count_session_id' => $session->id,
        ]);
        $totalCounts++;
    }
}

echo "✅ Comptages créés: {$totalCounts}\n";

// Afficher les statistiques
$totalToday = VotingCount::whereDate('counted_at', today())->sum('count_value');
$totalCurrentHour = VotingCount::whereBetween('counted_at', [
    now()->startOfHour(),
    now()->endOfHour()
])->sum('count_value');

echo "\n📈 Statistiques:\n";
echo "  - Total aujourd'hui: {$totalToday}\n";
echo "  - Total cette heure: {$totalCurrentHour}\n";
echo "  - Sessions actives: " . CountSession::where('status', 'active')->count() . "\n";

echo "\n🎉 Système de comptage prêt à être testé!\n";
echo "📱 Superviseurs: /counting\n";
echo "👨‍💼 Admins: /realtime\n";
