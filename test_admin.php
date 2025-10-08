<?php

require_once 'vendor/autoload.php';

use App\Models\User;

// Initialiser Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🔍 Test de l'utilisateur admin\n\n";

// Récupérer l'utilisateur admin
$admin = User::whereHas('roles', function($query) {
    $query->where('name', 'admin');
})->first();

if ($admin) {
    echo "✅ Admin trouvé: {$admin->name}\n";
    echo "   Email: {$admin->email}\n";
    echo "   ID: {$admin->id}\n";
    
    // Tester la méthode isAdmin()
    $isAdmin = $admin->isAdmin();
    echo "   isAdmin(): " . ($isAdmin ? 'true' : 'false') . "\n";
    
    // Tester la méthode getPrimaryRole()
    $primaryRole = $admin->getPrimaryRole();
    echo "   getPrimaryRole(): {$primaryRole}\n";
    
    echo "\n🌐 URLs de test:\n";
    echo "   Dashboard: http://127.0.0.1:8084/dashboard\n";
    echo "   Élections: http://127.0.0.1:8084/elections\n";
    echo "   Utilisateurs: http://127.0.0.1:8084/admin/users\n";
    
    echo "\n📝 Instructions:\n";
    echo "   1. Connectez-vous avec: {$admin->email}\n";
    echo "   2. Vérifiez que la sidebar s'affiche\n";
    echo "   3. Vérifiez que le dashboard admin s'affiche\n";
} else {
    echo "❌ Aucun utilisateur admin trouvé\n";
}

