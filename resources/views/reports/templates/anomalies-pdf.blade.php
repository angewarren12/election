<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport Anomalies - {{ $election->name }}</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; padding: 20px; background: #f8f9fa; color: #333; }
        .header { background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white; padding: 30px; border-radius: 15px; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(220, 53, 69, 0.3); }
        .header h1 { margin: 0; font-size: 28px; font-weight: bold; }
        .header .subtitle { margin: 10px 0 0 0; font-size: 16px; opacity: 0.9; }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .info-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-left: 4px solid #dc3545; }
        .info-card h3 { margin: 0 0 10px 0; color: #dc3545; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; }
        .info-card .value { font-size: 24px; font-weight: bold; color: #333; }
        .section { background: white; margin-bottom: 30px; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .section-header { background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white; padding: 20px 30px; font-size: 18px; font-weight: bold; }
        .section-content { padding: 30px; }
        .footer { text-align: center; margin-top: 40px; padding: 20px; color: #666; font-size: 12px; }
        .alert { padding: 15px; border-radius: 8px; margin: 20px 0; }
        .alert-danger { background: #f8d7da; border-left: 4px solid #dc3545; color: #721c24; }
        .alert-warning { background: #fff3cd; border-left: 4px solid #ffc107; color: #856404; }
        .alert-success { background: #d4edda; border-left: 4px solid #28a745; color: #155724; }
    </style>
</head>
<body>
    <div class="header">
        <h1>⚠️ Rapport Anomalies</h1>
        <div class="subtitle">{{ $election->name }} - {{ $election->electionType->name ?? 'Type non défini' }}</div>
        <div class="subtitle">Généré le {{ $generated_at->format('d/m/Y à H:i') }}</div>
    </div>

    <div class="info-grid">
        <div class="info-card">
            <h3>Anomalies Critiques</h3>
            <div class="value">{{ $critical_anomalies }}</div>
        </div>
        <div class="info-card">
            <h3>Anomalies Mineures</h3>
            <div class="value">{{ $minor_anomalies }}</div>
        </div>
        <div class="info-card">
            <h3>Bureaux Vérifiés</h3>
            <div class="value">{{ $verified_offices }}</div>
        </div>
        <div class="info-card">
            <h3>Taux de Conformité</h3>
            <div class="value">{{ number_format($compliance_rate, 1) }}%</div>
        </div>
    </div>

    <div class="section">
        <div class="section-header">🚨 Anomalies Détectées</div>
        <div class="section-content">
            @if($critical_anomalies > 0)
                <div class="alert alert-danger">
                    <strong>⚠️ {{ $critical_anomalies }} anomalie(s) critique(s) détectée(s)</strong><br>
                    Participation > 100%, Incohérences dans les résultats, etc.
                </div>
            @endif
            
            @if($minor_anomalies > 0)
                <div class="alert alert-warning">
                    <strong>⚠️ {{ $minor_anomalies }} anomalie(s) mineure(s) détectée(s)</strong><br>
                    Participation très faible, Résultats atypiques, etc.
                </div>
            @endif
            
            @if($critical_anomalies === 0 && $minor_anomalies === 0)
                <div class="alert alert-success">
                    <strong>✅ Aucune anomalie détectée</strong><br>
                    Tous les bureaux présentent des résultats cohérents.
                </div>
            @endif
        </div>
    </div>

    <div class="section">
        <div class="section-header">📋 Recommandations</div>
        <div class="section-content">
            <p><strong>Actions recommandées :</strong></p>
            <ul>
                <li>Vérifier les bureaux avec participation > 100%</li>
                <li>Contrôler les bureaux avec participation < 10%</li>
                <li>Valider les résultats des bureaux avec anomalies</li>
                <li>Procéder à un audit approfondi si nécessaire</li>
            </ul>
        </div>
    </div>

    <div class="footer">
        <p>Rapport généré automatiquement par le Système de Gestion Électorale</p>
        <p>© {{ date('Y') }} - Tous droits réservés</p>
    </div>
</body>
</html>
