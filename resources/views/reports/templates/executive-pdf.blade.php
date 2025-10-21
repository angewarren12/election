<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport Exécutif - {{ $election->name }}</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; padding: 20px; background: #f8f9fa; color: #333; }
        .header { background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%); color: white; padding: 30px; border-radius: 15px; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(255, 215, 0, 0.3); }
        .header h1 { margin: 0; font-size: 28px; font-weight: bold; }
        .header .subtitle { margin: 10px 0 0 0; font-size: 16px; opacity: 0.9; }
        .executive-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .executive-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); border-left: 5px solid #FFD700; text-align: center; }
        .executive-card h3 { margin: 0 0 15px 0; color: #FFD700; font-size: 16px; text-transform: uppercase; letter-spacing: 1px; }
        .executive-card .value { font-size: 32px; font-weight: bold; color: #333; margin-bottom: 10px; }
        .executive-card .subtitle { font-size: 14px; color: #666; }
        .section { background: white; margin-bottom: 30px; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .section-header { background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%); color: white; padding: 20px 30px; font-size: 18px; font-weight: bold; }
        .section-content { padding: 30px; }
        .footer { text-align: center; margin-top: 40px; padding: 20px; color: #666; font-size: 12px; }
        .winner { background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%); color: white; padding: 20px; border-radius: 12px; margin: 20px 0; text-align: center; }
        .winner h3 { margin: 0 0 10px 0; font-size: 24px; }
        .winner .votes { font-size: 32px; font-weight: bold; margin: 10px 0; }
        .winner .percentage { font-size: 20px; opacity: 0.9; }
    </style>
</head>
<body>
    <div class="header">
        <h1>👑 Rapport Exécutif</h1>
        <div class="subtitle">{{ $election->name }} - {{ $election->electionType->name ?? 'Type non défini' }}</div>
        <div class="subtitle">Généré le {{ $generated_at->format('d/m/Y à H:i') }}</div>
    </div>

    <div class="executive-grid">
        <div class="executive-card">
            <h3>Participation</h3>
            <div class="value">{{ number_format($global_participation_rate, 1) }}%</div>
            <div class="subtitle">{{ number_format($total_voters) }} / {{ number_format($total_registered_voters) }} votants</div>
        </div>
        <div class="executive-card">
            <h3>Bureaux Actifs</h3>
            <div class="value">{{ $active_offices }}</div>
            <div class="subtitle">Sur {{ $total_offices }} bureaux</div>
        </div>
        <div class="executive-card">
            <h3>Suffrages Exprimés</h3>
            <div class="value">{{ number_format($total_valid_votes) }}</div>
            <div class="subtitle">{{ number_format(($total_valid_votes / $total_voters) * 100, 1) }}% des votants</div>
        </div>
        <div class="executive-card">
            <h3>Candidats</h3>
            <div class="value">{{ $total_candidates }}</div>
            <div class="subtitle">En compétition</div>
        </div>
    </div>

    <div class="section">
        <div class="section-header">🏆 Résultat Principal</div>
        <div class="section-content">
            <div class="winner">
                <h3>🥇 {{ $winner->first_name }} {{ $winner->last_name }}</h3>
                <div class="votes">{{ number_format($winner->votes_received) }} voix</div>
                <div class="percentage">{{ number_format(($winner->votes_received / $total_valid_votes) * 100, 2) }}% des suffrages exprimés</div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-header">📊 Top 3 Candidats</div>
        <div class="section-content">
            @foreach($top_candidates as $index => $candidate)
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px; margin: 10px 0; background: #f8f9fa; border-radius: 8px;">
                <div>
                    @if($index === 0) 🥇 @elseif($index === 1) 🥈 @elseif($index === 2) 🥉 @endif
                    <strong>{{ $candidate->first_name }} {{ $candidate->last_name }}</strong>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 18px; font-weight: bold;">{{ number_format($candidate->votes_received) }} voix</div>
                    <div style="font-size: 14px; color: #666;">{{ number_format(($candidate->votes_received / $total_valid_votes) * 100, 1) }}%</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="section">
        <div class="section-header">✅ Statut de l'Élection</div>
        <div class="section-content">
            <p><strong>Participation :</strong> {{ $global_participation_rate >= 50 ? '✅ Satisfaisante' : '⚠️ Faible' }} ({{ number_format($global_participation_rate, 1) }}%)</p>
            <p><strong>Taux de remontée :</strong> {{ $reporting_rate >= 90 ? '✅ Excellent' : ($reporting_rate >= 70 ? '⚠️ Correct' : '❌ Insuffisant') }} ({{ number_format($reporting_rate, 1) }}%)</p>
            <p><strong>Conformité :</strong> {{ $compliance_rate >= 95 ? '✅ Excellente' : ($compliance_rate >= 80 ? '⚠️ Correcte' : '❌ Problématique') }} ({{ number_format($compliance_rate, 1) }}%)</p>
        </div>
    </div>

    <div class="footer">
        <p>Rapport exécutif généré automatiquement par le Système de Gestion Électorale</p>
        <p>© {{ date('Y') }} - Tous droits réservés</p>
    </div>
</body>
</html>
