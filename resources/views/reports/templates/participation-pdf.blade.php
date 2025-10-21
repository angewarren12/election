<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport Participation - {{ $election->name }}</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; padding: 20px; background: #f8f9fa; color: #333; }
        .header { background: linear-gradient(135deg, #F2C811 0%, #F59E0B 100%); color: white; padding: 30px; border-radius: 15px; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(242, 200, 17, 0.3); }
        .header h1 { margin: 0; font-size: 28px; font-weight: bold; }
        .header .subtitle { margin: 10px 0 0 0; font-size: 16px; opacity: 0.9; }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .info-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-left: 4px solid #F2C811; }
        .info-card h3 { margin: 0 0 10px 0; color: #F2C811; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; }
        .info-card .value { font-size: 24px; font-weight: bold; color: #333; }
        .section { background: white; margin-bottom: 30px; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .section-header { background: linear-gradient(135deg, #F2C811 0%, #F59E0B 100%); color: white; padding: 20px 30px; font-size: 18px; font-weight: bold; }
        .section-content { padding: 30px; }
        .footer { text-align: center; margin-top: 40px; padding: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>📈 Rapport Participation</h1>
        <div class="subtitle">{{ $election->name }} - {{ $election->electionType->name ?? 'Type non défini' }}</div>
        <div class="subtitle">Généré le {{ $generated_at->format('d/m/Y à H:i') }}</div>
    </div>

    <div class="info-grid">
        <div class="info-card">
            <h3>Participation Globale</h3>
            <div class="value">{{ number_format($global_participation_rate ?? 0, 1) }}%</div>
        </div>
        <div class="info-card">
            <h3>Total Inscrits</h3>
            <div class="value">{{ number_format($total_registered_voters ?? 0) }}</div>
        </div>
        <div class="info-card">
            <h3>Total Votants</h3>
            <div class="value">{{ number_format($total_voters ?? 0) }}</div>
        </div>
        <div class="info-card">
            <h3>Bureaux Actifs</h3>
            <div class="value">{{ $active_offices ?? 0 }}</div>
        </div>
    </div>

    <div class="section">
        <div class="section-header">📊 Analyse de Participation</div>
        <div class="section-content">
            <p><strong>Participation moyenne :</strong> {{ number_format($global_participation_rate ?? 0, 2) }}%</p>
            <p><strong>Bureaux avec participation > 80% :</strong> {{ $high_participation_offices ?? 0 }}</p>
            <p><strong>Bureaux avec participation < 40% :</strong> {{ $low_participation_offices ?? 0 }}</p>
            <p><strong>Taux de remontée :</strong> {{ number_format($reporting_rate ?? 0, 1) }}%</p>
        </div>
    </div>

    <div class="footer">
        <p>Rapport généré automatiquement par le Système de Gestion Électorale</p>
        <p>© {{ date('Y') }} - Tous droits réservés</p>
    </div>
</body>
</html>
