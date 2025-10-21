<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport Détaillé par Bureau - {{ $election->name }}</title>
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
        .office-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .office-table th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: bold;
            color: #333;
            border-bottom: 2px solid #F2C811;
        }
        .office-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        .office-table tr:hover {
            background: #f8f9fa;
        }
        .participation-bar {
            width: 100%;
            height: 8px;
            background: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
        }
        .participation-fill {
            height: 100%;
            background: linear-gradient(90deg, #F2C811 0%, #F59E0B 100%);
            border-radius: 4px;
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
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>📋 Rapport Détaillé par Bureau</h1>
        <div class="subtitle">{{ $election->name }} - {{ $election->electionType->name ?? 'Type non défini' }}</div>
        <div class="subtitle">Généré le {{ $generated_at->format('d/m/Y à H:i') }}</div>
    </div>

    <!-- Informations générales -->
    <div class="info-grid">
        <div class="info-card">
            <h3>Total Bureaux</h3>
            <div class="value">{{ $voting_offices->count() }}</div>
        </div>
        <div class="info-card">
            <h3>Total Inscrits</h3>
            <div class="value">{{ number_format($voting_offices->sum('registered_voters')) }}</div>
        </div>
        <div class="info-card">
            <h3>Total Votants</h3>
            <div class="value">{{ number_format($voting_offices->sum('total_voters')) }}</div>
        </div>
        <div class="info-card">
            <h3>Participation Moyenne</h3>
            <div class="value">{{ number_format($voting_offices->avg('participation_rate'), 1) }}%</div>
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

    <!-- Résultats par bureau -->
    <div class="section">
        <div class="section-header">
            🏛️ Résultats Détaillés par Bureau de Vote
        </div>
        <div class="section-content">
            @if($voting_offices->count() > 0)
                <table class="office-table">
                    <thead>
                        <tr>
                            <th>Bureau</th>
                            <th>Lieu de Vote</th>
                            <th>Commune</th>
                            <th>Inscrits</th>
                            <th>Votants</th>
                            <th>Participation</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($voting_offices as $office)
                        <tr>
                            <td><strong>{{ $office->name }}</strong></td>
                            <td>{{ $office->votingPlace->name ?? 'N/A' }}</td>
                            <td>{{ $office->votingPlace->commune->name ?? 'N/A' }}</td>
                            <td>{{ number_format($office->registered_voters) }}</td>
                            <td>{{ number_format($office->total_voters) }}</td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div class="participation-bar" style="width: 100px;">
                                        <div class="participation-fill" style="width: {{ min(100, $office->participation_rate) }}%;"></div>
                                    </div>
                                    <span>{{ number_format($office->participation_rate, 1) }}%</span>
                                </div>
                            </td>
                            <td>
                                @if($office->participation_rate >= 80)
                                    <span style="color: #28a745; font-weight: bold;">✓ Excellent</span>
                                @elseif($office->participation_rate >= 60)
                                    <span style="color: #ffc107; font-weight: bold;">⚠ Bon</span>
                                @elseif($office->participation_rate >= 40)
                                    <span style="color: #fd7e14; font-weight: bold;">⚠ Faible</span>
                                @else
                                    <span style="color: #dc3545; font-weight: bold;">✗ Très faible</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-warning">
                    <strong>Aucun bureau de vote trouvé</strong><br>
                    Aucun bureau de vote ne correspond aux critères de filtrage sélectionnés.
                </div>
            @endif
        </div>
    </div>

    <!-- Statistiques complémentaires -->
    <div class="section">
        <div class="section-header">
            📊 Statistiques Complémentaires
        </div>
        <div class="section-content">
            <div class="info-grid">
                <div class="info-card">
                    <h3>Bureaux avec Participation > 80%</h3>
                    <div class="value">{{ $voting_offices->where('participation_rate', '>', 80)->count() }}</div>
                </div>
                <div class="info-card">
                    <h3>Bureaux avec Participation < 40%</h3>
                    <div class="value">{{ $voting_offices->where('participation_rate', '<', 40)->count() }}</div>
                </div>
                <div class="info-card">
                    <h3>Participation Maximale</h3>
                    <div class="value">{{ number_format($voting_offices->max('participation_rate'), 1) }}%</div>
                </div>
                <div class="info-card">
                    <h3>Participation Minimale</h3>
                    <div class="value">{{ number_format($voting_offices->min('participation_rate'), 1) }}%</div>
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
