<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport Comparatif Candidats - {{ $election->name }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f8f9fa;
            color: #333;
        }
        .header {
            background: linear-gradient(135deg, #F2C811 0%, #F59E0B 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(242, 200, 17, 0.3);
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        .header .subtitle {
            margin: 10px 0 0 0;
            font-size: 16px;
            opacity: 0.9;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .info-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-left: 4px solid #F2C811;
        }
        .info-card h3 {
            margin: 0 0 10px 0;
            color: #F2C811;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .info-card .value {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }
        .section {
            background: white;
            margin-bottom: 30px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .section-header {
            background: linear-gradient(135deg, #F2C811 0%, #F59E0B 100%);
            color: white;
            padding: 20px 30px;
            font-size: 18px;
            font-weight: bold;
        }
        .section-content {
            padding: 30px;
        }
        .candidate-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .candidate-table th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: bold;
            color: #333;
            border-bottom: 2px solid #F2C811;
        }
        .candidate-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        .candidate-table tr:hover {
            background: #f8f9fa;
        }
        .candidate-table tr:nth-child(1) {
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
            color: white;
            font-weight: bold;
        }
        .candidate-table tr:nth-child(2) {
            background: linear-gradient(135deg, #C0C0C0 0%, #A0A0A0 100%);
            color: white;
            font-weight: bold;
        }
        .candidate-table tr:nth-child(3) {
            background: linear-gradient(135deg, #CD7F32 0%, #B8860B 100%);
            color: white;
            font-weight: bold;
        }
        .vote-bar {
            width: 100%;
            height: 20px;
            background: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }
        .vote-fill {
            height: 100%;
            background: linear-gradient(90deg, #F2C811 0%, #F59E0B 100%);
            border-radius: 10px;
            transition: width 0.3s ease;
        }
        .vote-percentage {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-weight: bold;
            color: #333;
            font-size: 12px;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            color: #666;
            font-size: 12px;
        }
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .alert-info {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            color: #1976d2;
        }
        .alert-warning {
            background: #fff3e0;
            border-left: 4px solid #ff9800;
            color: #f57c00;
        }
        .candidate-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin: 15px 0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-left: 4px solid #F2C811;
        }
        .candidate-card h4 {
            margin: 0 0 15px 0;
            color: #F2C811;
            font-size: 18px;
        }
        .candidate-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }
        .candidate-stat {
            text-align: center;
        }
        .candidate-stat .label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
        }
        .candidate-stat .value {
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>⚖️ Rapport Comparatif Candidats</h1>
        <div class="subtitle">{{ $election->name }} - {{ $election->electionType->name ?? 'Type non défini' }}</div>
        <div class="subtitle">Généré le {{ $generated_at->format('d/m/Y à H:i') }}</div>
    </div>

    <!-- Vue d'ensemble -->
    <div class="info-grid">
        <div class="info-card">
            <h3>Total Candidats</h3>
            <div class="value">{{ $candidates->count() ?? 0 }}</div>
        </div>
        <div class="info-card">
            <h3>Suffrages Exprimés</h3>
            <div class="value">{{ number_format($total_valid_votes ?? 0) }}</div>
        </div>
        <div class="info-card">
            <h3>Votes du 1er</h3>
            <div class="value">{{ number_format($candidates->max('votes_received') ?? 0) }}</div>
        </div>
        <div class="info-card">
            <h3>Écart 1er-2ème</h3>
            <div class="value">{{ number_format(($candidates->max('votes_received') ?? 0) - ($candidates->sortByDesc('votes_received')->skip(1)->first()->votes_received ?? 0)) }}</div>
        </div>
    </div>

    <!-- Filtres appliqués -->
    @if(!empty($filters) && array_filter($filters))
    <div class="section">
        <div class="section-header">
            🔍 Filtres Appliqués
        </div>
        <div class="section-content">
            <div class="alert alert-info">
                <strong>Filtres actifs :</strong>
                @if(!empty($filters['region_id']))
                    <br>• Régions : {{ implode(', ', $filters['region_id']) }}
                @endif
                @if(!empty($filters['department_id']))
                    <br>• Départements : {{ implode(', ', $filters['department_id']) }}
                @endif
                @if(!empty($filters['commune_id']))
                    <br>• Communes : {{ implode(', ', $filters['commune_id']) }}
                @endif
                @if(!empty($filters['candidate_id']))
                    <br>• Candidats : {{ implode(', ', $filters['candidate_id']) }}
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Classement des candidats -->
    <div class="section">
        <div class="section-header">
            🏆 Classement des Candidats
        </div>
        <div class="section-content">
            @if($candidates->count() > 0)
                <table class="candidate-table">
                    <thead>
                        <tr>
                            <th>Rang</th>
                            <th>Candidat</th>
                            <th>Voix</th>
                            <th>Pourcentage</th>
                            <th>Visualisation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($candidates->sortByDesc('votes_received') as $index => $candidate)
                        <tr>
                            <td>
                                @if($index === 0)
                                    🥇
                                @elseif($index === 1)
                                    🥈
                                @elseif($index === 2)
                                    🥉
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </td>
                            <td><strong>{{ $candidate->first_name }} {{ $candidate->last_name }}</strong></td>
                            <td>{{ number_format($candidate->votes_received ?? 0) }}</td>
                            <td>{{ $candidate->votes_received > 0 && $total_valid_votes > 0 ? number_format(($candidate->votes_received / $total_valid_votes) * 100, 2) : 0 }}%</td>
                            <td>
                                <div class="vote-bar" style="width: 200px;">
                                    <div class="vote-fill" style="width: {{ $candidate->votes_received > 0 && $total_valid_votes > 0 ? ($candidate->votes_received / $total_valid_votes) * 100 : 0 }}%;"></div>
                                    <div class="vote-percentage">{{ $candidate->votes_received > 0 && $total_valid_votes > 0 ? number_format(($candidate->votes_received / $total_valid_votes) * 100, 1) : 0 }}%</div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-warning">
                    <strong>Aucun candidat trouvé</strong><br>
                    Aucun candidat ne correspond aux critères de filtrage sélectionnés.
                </div>
            @endif
        </div>
    </div>

    <!-- Analyse détaillée par candidat -->
    <div class="section">
        <div class="section-header">
            📊 Analyse Détaillée par Candidat
        </div>
        <div class="section-content">
            @foreach($candidates->sortByDesc('votes_received') as $candidate)
            <div class="candidate-card">
                <h4>{{ $candidate->first_name }} {{ $candidate->last_name }}</h4>
                <div class="candidate-stats">
                    <div class="candidate-stat">
                        <div class="label">Voix Obtenues</div>
                        <div class="value">{{ number_format($candidate->votes_received) }}</div>
                    </div>
                    <div class="candidate-stat">
                        <div class="label">Pourcentage</div>
                        <div class="value">{{ number_format(($candidate->votes_received / $total_valid_votes) * 100, 2) }}%</div>
                    </div>
                    <div class="candidate-stat">
                        <div class="label">Rang</div>
                        <div class="value">#{{ $candidates->sortByDesc('votes_received')->search($candidate) + 1 }}</div>
                    </div>
                    <div class="candidate-stat">
                        <div class="label">Écart avec le 1er</div>
                        <div class="value">{{ number_format($candidates->max('votes_received') - $candidate->votes_received) }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Statistiques complémentaires -->
    <div class="section">
        <div class="section-header">
            📈 Statistiques Complémentaires
        </div>
        <div class="section-content">
            <div class="info-grid">
                <div class="info-card">
                    <h3>Candidat en Tête</h3>
                    <div class="value">{{ $candidates->sortByDesc('votes_received')->first()->first_name ?? 'N/A' }}</div>
                </div>
                <div class="info-card">
                    <h3>Avance du 1er</h3>
                    <div class="value">{{ number_format(($candidates->max('votes_received') / $total_valid_votes) * 100, 1) }}%</div>
                </div>
                <div class="info-card">
                    <h3>Écart Moyen</h3>
                    <div class="value">{{ number_format($candidates->avg('votes_received'), 0) }}</div>
                </div>
                <div class="info-card">
                    <h3>Candidats > 10%</h3>
                    <div class="value">{{ $candidates->filter(function($c) use ($total_valid_votes) { return ($c->votes_received / $total_valid_votes) * 100 > 10; })->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Rapport généré automatiquement par le Système de Gestion Électorale</p>
        <p>© {{ date('Y') }} - Tous droits réservés</p>
    </div>
</body>
</html>
