<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport de Synthèse - {{ $election->name }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
            line-height: 1.6;
        }
        
        .header {
            background: linear-gradient(135deg, #F2C811 0%, #FF6B35 100%);
            color: white;
            padding: 30px;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        
        .header h2 {
            margin: 10px 0 0 0;
            font-size: 18px;
            opacity: 0.9;
        }
        
        .header .date {
            margin-top: 10px;
            font-size: 14px;
            opacity: 0.8;
        }
        
        .content {
            padding: 0 30px;
        }
        
        .section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        
        .section h3 {
            color: #F2C811;
            font-size: 20px;
            margin-bottom: 15px;
            padding-bottom: 5px;
            border-bottom: 2px solid #F2C811;
        }
        
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .kpi-card {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
        }
        
        .kpi-value {
            font-size: 24px;
            font-weight: bold;
            color: #F2C811;
            margin-bottom: 5px;
        }
        
        .kpi-label {
            font-size: 14px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .table th {
            background-color: #F2C811;
            color: white;
            font-weight: bold;
        }
        
        .table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .table tr:hover {
            background-color: #e9ecef;
        }
        
        .candidate-row {
            font-weight: bold;
        }
        
        .percentage {
            color: #28a745;
            font-weight: bold;
        }
        
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: #f8f9fa;
            padding: 10px 30px;
            border-top: 1px solid #e9ecef;
            font-size: 12px;
            color: #666;
            text-align: center;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .mb-0 {
            margin-bottom: 0;
        }
        
        .mt-0 {
            margin-top: 0;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }
        
        .alert-info {
            color: #31708f;
            background-color: #d9edf7;
            border-color: #bce8f1;
        }
        
        .alert-success {
            color: #3c763d;
            background-color: #dff0d8;
            border-color: #d6e9c6;
        }
        
        .alert-warning {
            color: #8a6d3b;
            background-color: #fcf8e3;
            border-color: #faebcc;
        }
        
        @media print {
            .page-break {
                page-break-before: always;
            }
        }
    </style>
</head>
<body>
    <!-- En-tête -->
    <div class="header">
        <h1>RAPPORT DE SYNTHÈSE</h1>
        <h2>{{ $election->name }}</h2>
        <div class="date">
            {{ $election->electionType->name ?? 'Type non défini' }} • 
            Généré le {{ $generated_at->format('d/m/Y à H:i') }}
        </div>
    </div>

    <div class="content">
        <!-- Vue d'ensemble -->
        <div class="section">
            <h3>1. VUE D'ENSEMBLE</h3>
            
            <div class="alert alert-info">
                <strong>Informations générales :</strong><br>
                • Type d'élection : {{ $election->electionType->name ?? 'Non défini' }}<br>
                • Date de début : {{ $election->start_date ? \Carbon\Carbon::parse($election->start_date)->format('d/m/Y') : 'Non définie' }}<br>
                • Date de fin : {{ $election->end_date ? \Carbon\Carbon::parse($election->end_date)->format('d/m/Y') : 'Non définie' }}<br>
                • Statut : {{ $election->status ?? 'Non défini' }}
            </div>
        </div>

        <!-- Indicateurs clés -->
        <div class="section">
            <h3>2. INDICATEURS CLÉS</h3>
            
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-value">{{ number_format($global_totals['total_registered_voters'] ?? 0) }}</div>
                    <div class="kpi-label">Électeurs inscrits</div>
                </div>
                
                <div class="kpi-card">
                    <div class="kpi-value">{{ number_format($global_totals['total_voters'] ?? 0) }}</div>
                    <div class="kpi-label">Votants</div>
                </div>
                
                <div class="kpi-card">
                    <div class="kpi-value">
                        @if(($global_totals['total_registered_voters'] ?? 0) > 0)
                            {{ round((($global_totals['total_voters'] ?? 0) / ($global_totals['total_registered_voters'] ?? 1)) * 100, 2) }}%
                        @else
                            0%
                        @endif
                    </div>
                    <div class="kpi-label">Taux de participation</div>
                </div>
                
                <div class="kpi-card">
                    <div class="kpi-value">{{ number_format($global_totals['valid_votes'] ?? 0) }}</div>
                    <div class="kpi-label">Suffrages exprimés</div>
                </div>
                
                <div class="kpi-card">
                    <div class="kpi-value">{{ number_format($global_totals['blank_votes'] ?? 0) }}</div>
                    <div class="kpi-label">Bulletins blancs</div>
                </div>
                
                <div class="kpi-card">
                    <div class="kpi-value">{{ number_format($global_totals['invalid_votes'] ?? 0) }}</div>
                    <div class="kpi-label">Bulletins nuls</div>
                </div>
            </div>
        </div>

        <!-- Résultats par candidat -->
        <div class="section">
            <h3>3. RÉSULTATS PAR CANDIDAT</h3>
            
            @if(isset($global_totals['candidate_totals']) && count($global_totals['candidate_totals']) > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Rang</th>
                            <th>Candidat</th>
                            <th>Parti politique</th>
                            <th>Voix obtenues</th>
                            <th>Pourcentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($global_totals['candidate_totals'] as $index => $candidateData)
                            <tr class="{{ $index === 0 ? 'candidate-row' : '' }}">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $candidateData['candidate']->first_name }} {{ $candidateData['candidate']->last_name }}</strong>
                                    @if($candidateData['candidate']->nickname)
                                        <br><small>({{ $candidateData['candidate']->nickname }})</small>
                                    @endif
                                </td>
                                <td>{{ $candidateData['candidate']->political_party ?? '-' }}</td>
                                <td class="text-right">{{ number_format($candidateData['total_votes']) }}</td>
                                <td class="text-right percentage">{{ $candidateData['percentage'] }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                
                @if(count($global_totals['candidate_totals']) > 1)
                    @php
                        $winner = $global_totals['candidate_totals'][0];
                        $second = $global_totals['candidate_totals'][1] ?? null;
                        $gap = $second ? $winner['total_votes'] - $second['total_votes'] : 0;
                    @endphp
                    
                    <div class="alert alert-success">
                        <strong>🏆 Gagnant :</strong> {{ $winner['candidate']->first_name }} {{ $winner['candidate']->last_name }}<br>
                        @if($second)
                            <strong>Écart avec le 2ème :</strong> {{ number_format($gap) }} voix ({{ round(($gap / $winner['total_votes']) * 100, 2) }}%)
                        @endif
                    </div>
                @endif
            @else
                <div class="alert alert-warning">
                    Aucun résultat de candidat disponible pour cette élection.
                </div>
            @endif
        </div>

        <!-- Statistiques complémentaires -->
        <div class="section">
            <h3>4. STATISTIQUES COMPLÉMENTAIRES</h3>
            
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-value">{{ number_format($additional_stats['total_voting_places'] ?? 0) }}</div>
                    <div class="kpi-label">Lieux de vote</div>
                </div>
                
                <div class="kpi-card">
                    <div class="kpi-value">{{ number_format($additional_stats['total_voting_offices'] ?? 0) }}</div>
                    <div class="kpi-label">Bureaux de vote</div>
                </div>
                
                <div class="kpi-card">
                    <div class="kpi-value">{{ number_format($additional_stats['total_candidates'] ?? 0) }}</div>
                    <div class="kpi-label">Candidats</div>
                </div>
            </div>
            
            @if(isset($additional_stats['offices_with_results']) && isset($additional_stats['total_voting_offices']))
                @php
                    $reportingRate = $additional_stats['total_voting_offices'] > 0 
                        ? round(($additional_stats['offices_with_results'] / $additional_stats['total_voting_offices']) * 100, 2) 
                        : 0;
                @endphp
                
                <div class="alert alert-info">
                    <strong>Taux de remontée des résultats :</strong> {{ $reportingRate }}%<br>
                    ({{ $additional_stats['offices_with_results'] }} bureaux sur {{ $additional_stats['total_voting_offices'] }} ont remonté leurs résultats)
                </div>
            @endif
        </div>

        <!-- Top régions -->
        @if(isset($top_regions) && count($top_regions) > 0)
            <div class="section">
                <h3>5. TOP 5 RÉGIONS PAR PARTICIPATION</h3>
                
                <table class="table">
                    <thead>
                        <tr>
                            <th>Rang</th>
                            <th>Région</th>
                            <th>Votants</th>
                            <th>Inscrits</th>
                            <th>Taux de participation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(array_slice($top_regions, 0, 5) as $index => $region)
                            <tr>
                                <td class="text-center">
                                    @if($index === 0) 🥇
                                    @elseif($index === 1) 🥈
                                    @elseif($index === 2) 🥉
                                    @else {{ $index + 1 }}
                                    @endif
                                </td>
                                <td><strong>{{ $region['name'] }}</strong></td>
                                <td class="text-right">{{ number_format($region['total_voters']) }}</td>
                                <td class="text-right">{{ number_format($region['total_registered']) }}</td>
                                <td class="text-right percentage">{{ $region['participation_rate'] }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- Filtres appliqués -->
        @if(!empty($filters))
            <div class="section">
                <h3>6. FILTRES APPLIQUÉS</h3>
                
                <div class="alert alert-info">
                    @if(!empty($filters['region_id']))
                        <strong>Régions :</strong> {{ implode(', ', $filters['region_id']) }}<br>
                    @endif
                    @if(!empty($filters['department_id']))
                        <strong>Départements :</strong> {{ implode(', ', $filters['department_id']) }}<br>
                    @endif
                    @if(!empty($filters['commune_id']))
                        <strong>Communes :</strong> {{ implode(', ', $filters['commune_id']) }}<br>
                    @endif
                    @if(!empty($filters['candidate_id']))
                        <strong>Candidats :</strong> {{ implode(', ', $filters['candidate_id']) }}<br>
                    @endif
                    @if(!empty($filters['start_date']))
                        <strong>Date de début :</strong> {{ $filters['start_date'] }}<br>
                    @endif
                    @if(!empty($filters['end_date']))
                        <strong>Date de fin :</strong> {{ $filters['end_date'] }}<br>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <!-- Pied de page -->
    <div class="footer">
        Rapport généré automatiquement le {{ $generated_at->format('d/m/Y à H:i') }} • 
        Système de Gestion Électorale
    </div>
</body>
</html>
