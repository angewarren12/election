<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport Géographique - {{ $election->name }}</title>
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
        .region-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .region-table th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: bold;
            color: #333;
            border-bottom: 2px solid #F2C811;
        }
        .region-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        .region-table tr:hover {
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
        .hierarchy {
            margin: 20px 0;
        }
        .hierarchy-item {
            background: #f8f9fa;
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            border-left: 4px solid #F2C811;
        }
        .hierarchy-item h4 {
            margin: 0 0 10px 0;
            color: #F2C811;
        }
        .hierarchy-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 15px;
            margin-top: 10px;
        }
        .hierarchy-stat {
            text-align: center;
        }
        .hierarchy-stat .label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
        }
        .hierarchy-stat .value {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>🗺️ Rapport Géographique</h1>
        <div class="subtitle">{{ $election->name }} - {{ $election->electionType->name ?? 'Type non défini' }}</div>
        <div class="subtitle">Généré le {{ $generated_at->format('d/m/Y à H:i') }}</div>
    </div>

    <!-- Vue d'ensemble -->
    <div class="info-grid">
        <div class="info-card">
            <h3>Régions</h3>
            <div class="value">{{ $regions->count() }}</div>
        </div>
        <div class="info-card">
            <h3>Départements</h3>
            <div class="value">{{ $departments->count() }}</div>
        </div>
        <div class="info-card">
            <h3>Communes</h3>
            <div class="value">{{ $communes->count() }}</div>
        </div>
        <div class="info-card">
            <h3>Bureaux de Vote</h3>
            <div class="value">{{ $voting_offices->count() }}</div>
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
            </div>
        </div>
    </div>
    @endif

    <!-- Analyse par région -->
    <div class="section">
        <div class="section-header">
            🌍 Analyse par Région
        </div>
        <div class="section-content">
            @if($regions->count() > 0)
                <table class="region-table">
                    <thead>
                        <tr>
                            <th>Région</th>
                            <th>Départements</th>
                            <th>Communes</th>
                            <th>Bureaux</th>
                            <th>Inscrits</th>
                            <th>Votants</th>
                            <th>Participation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($regions as $region)
                        <tr>
                            <td><strong>{{ $region->name }}</strong></td>
                            <td>{{ $region->departments->count() }}</td>
                            <td>{{ $region->departments->sum(function($dept) { return $dept->communes->count(); }) }}</td>
                            <td>{{ $region->departments->sum(function($dept) { return $dept->communes->sum(function($commune) { return $commune->votingPlaces->sum(function($place) { return $place->votingOffices->count(); }); }); }) }}</td>
                            <td>{{ number_format($region->departments->sum(function($dept) { return $dept->communes->sum(function($commune) { return $commune->votingPlaces->sum(function($place) { return $place->votingOffices->sum('registered_voters'); }); }); })) }}</td>
                            <td>{{ number_format($region->departments->sum(function($dept) { return $dept->communes->sum(function($commune) { return $commune->votingPlaces->sum(function($place) { return $place->votingOffices->sum('total_voters'); }); }); })) }}</td>
                            <td>
                                @php
                                    $totalRegistered = $region->departments->sum(function($dept) { return $dept->communes->sum(function($commune) { return $commune->votingPlaces->sum(function($place) { return $place->votingOffices->sum('registered_voters'); }); }); });
                                    $totalVoters = $region->departments->sum(function($dept) { return $dept->communes->sum(function($commune) { return $commune->votingPlaces->sum(function($place) { return $place->votingOffices->sum('total_voters'); }); }); });
                                    $participationRate = $totalRegistered > 0 ? ($totalVoters / $totalRegistered) * 100 : 0;
                                @endphp
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div class="participation-bar" style="width: 100px;">
                                        <div class="participation-fill" style="width: {{ min(100, $participationRate) }}%;"></div>
                                    </div>
                                    <span>{{ number_format($participationRate, 1) }}%</span>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-warning">
                    <strong>Aucune région trouvée</strong><br>
                    Aucune région ne correspond aux critères de filtrage sélectionnés.
                </div>
            @endif
        </div>
    </div>

    <!-- Hiérarchie géographique -->
    <div class="section">
        <div class="section-header">
            🏗️ Hiérarchie Géographique
        </div>
        <div class="section-content">
            <div class="hierarchy">
                @foreach($regions as $region)
                <div class="hierarchy-item">
                    <h4>🌍 {{ $region->name }}</h4>
                    <div class="hierarchy-stats">
                        <div class="hierarchy-stat">
                            <div class="label">Départements</div>
                            <div class="value">{{ $region->departments->count() }}</div>
                        </div>
                        <div class="hierarchy-stat">
                            <div class="label">Communes</div>
                            <div class="value">{{ $region->departments->sum(function($dept) { return $dept->communes->count(); }) }}</div>
                        </div>
                        <div class="hierarchy-stat">
                            <div class="label">Bureaux</div>
                            <div class="value">{{ $region->departments->sum(function($dept) { return $dept->communes->sum(function($commune) { return $commune->votingPlaces->sum(function($place) { return $place->votingOffices->count(); }); }); }) }}</div>
                        </div>
                        <div class="hierarchy-stat">
                            <div class="label">Inscrits</div>
                            <div class="value">{{ number_format($region->departments->sum(function($dept) { return $dept->communes->sum(function($commune) { return $commune->votingPlaces->sum(function($place) { return $place->votingOffices->sum('registered_voters'); }); }); })) }}</div>
                        </div>
                    </div>
                </div>
                @endforeach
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
