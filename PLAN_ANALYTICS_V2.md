# Plan: Refonte Page Analytics V2

## Objectifs

Créer une page analytics moderne et performante avec:
- ✅ Vue d'ensemble globale (KPIs, participation, résultats candidats)
- ✅ Tendances temporelles
- ✅ Graphiques interactifs ApexCharts (moderne et riche)
- ✅ Auto-refresh toutes les X secondes
- ✅ Bouton manuel "Actualiser"
- ✅ Design moderne avec bon UX

## Fonctionnalités à Implémenter

### 1. Vue d'ensemble globale (Dashboard principal)
- **KPIs en cartes**: Inscrits, Votants, Taux de participation, Suffrages exprimés, Bulletins blancs, Bulletins nuls
- **Résultats par candidat**: Graphique en barres + tableau détaillé
- **Participation par zone géographique**: Carte visuelle avec dégradé de couleurs
- **Top/Flop régions**: Classement par participation

### 2. Tendances temporelles
- **Graphique d'évolution**: Participation au fil du temps
- **Prédictions**: Estimation du taux final basée sur les tendances
- **Comparaison horaire**: Si données temporelles disponibles

### 3. Graphiques ApexCharts
- **Graphique en barres**: Résultats par candidat (horizontal)
- **Graphique en secteurs**: Répartition des votes
- **Graphique linéaire**: Évolution de la participation
- **Graphique en zones**: Participation par région
- **Mini sparklines**: Tendances rapides dans les KPI cards

### 4. Mise à jour automatique
- **Auto-refresh**: Toutes les 30 secondes (configurable)
- **Bouton manuel**: "Actualiser maintenant" avec animation
- **Indicateur**: Dernier refresh + countdown
- **WebSocket (optionnel)**: Pour les vraies mises à jour temps réel

### 5. Filtres et navigation
- **Sélecteur d'élection**: Dropdown moderne
- **Filtres géographiques**: Région > Département > Commune
- **Filtres temporels**: Aujourd'hui, 24h, 7 jours, Personnalisé
- **Recherche**: Recherche rapide de bureau/candidat

## Architecture Technique

### Backend (Laravel)

#### 1. Controller: `app/Http/Controllers/AnalyticsController.php`
**Méthodes à refactoriser/créer**:
```php
// Page principale
public function dashboard(Election $election)

// API pour refresh auto
public function getDashboardData(Election $election)

// API pour filtres
public function getFilteredData(Election $election, Request $request)

// Utiliser ResultsAggregator pour les calculs
```

#### 2. Service: Utiliser `app/Services/ResultsAggregator.php` existant
- Réutiliser les méthodes de calcul déjà créées
- Ajouter méthode pour tendances temporelles si nécessaire

#### 3. Caching: Optimisation des requêtes
```php
// Cache pour 5 minutes (auto-refresh 30s donc safe)
Cache::remember("analytics_election_{$electionId}", 300, function() {
    return ResultsAggregator::getElectionTotals($electionId);
});
```

### Frontend (Blade + ApexCharts + JavaScript)

#### 1. Layout: `resources/views/layouts/dashboard-v2.blade.php`
- Déjà utilisé, aucun changement

#### 2. Vue principale: `resources/views/analytics/dashboard.blade.php`
**Structure**:
```html
<!-- Header avec élection sélectionnée + actions -->
<div class="header-section">
    <!-- Titre, breadcrumb, sélecteur élection -->
    <!-- Boutons: Actualiser, Exporter, Paramètres -->
</div>

<!-- Indicateur de refresh -->
<div class="refresh-indicator">
    <!-- Dernier refresh + countdown -->
</div>

<!-- KPIs (6 cartes) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Cartes avec sparklines -->
</div>

<!-- Graphiques principaux (2 colonnes) -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Résultats candidats (barres) -->
    <!-- Participation par région (zones/heatmap) -->
</div>

<!-- Tendances temporelles -->
<div class="chart-section">
    <!-- Graphique linéaire évolution -->
</div>

<!-- Tableaux détaillés -->
<div class="tables-section">
    <!-- Top régions, Résultats détaillés -->
</div>
```

#### 3. JavaScript: `public/js/analytics-dashboard.js`
**Fonctionnalités**:
```javascript
// Configuration ApexCharts
const chartConfigs = {
    candidateResults: {...},
    participationTrend: {...},
    regionalMap: {...}
};

// Auto-refresh
let refreshInterval;
function startAutoRefresh(seconds = 30) {
    refreshInterval = setInterval(loadDashboardData, seconds * 1000);
}

// Chargement données via API
async function loadDashboardData() {
    const response = await fetch(`/api/analytics/${electionId}/data`);
    const data = await response.json();
    updateCharts(data);
    updateKPIs(data);
}

// Mise à jour des graphiques
function updateCharts(data) {
    // ApexCharts update methods
}

// Gestion des filtres
function applyFilters() {
    // ...
}
```

#### 4. CDN ApexCharts
```html
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
```

## Fichiers à Créer/Modifier

### À Supprimer (avant de recréer)
- ✅ `resources/views/analytics/dashboard.blade.php` (supprimer)
- ✅ `resources/views/analytics/regional.blade.php` (supprimer)
- ✅ `resources/views/analytics/comparison.blade.php` (supprimer)
- ✅ `resources/views/analytics/predictions.blade.php` (supprimer)
- ✅ `public/js/analytics-dashboard.js` (supprimer)

### À Créer (nouvelles versions)
1. **resources/views/analytics/dashboard.blade.php**
   - Layout moderne avec dashboard-v2
   - 6 KPI cards avec sparklines
   - 3-4 graphiques ApexCharts
   - Tables responsives
   - Auto-refresh UI

2. **public/js/analytics-dashboard.js**
   - Initialisation ApexCharts
   - Auto-refresh logic
   - Gestion des filtres
   - Mise à jour dynamique

3. **app/Http/Controllers/AnalyticsController.php** (refactoriser)
   - Simplifier `dashboard()` method
   - Créer `getDashboardData()` API endpoint
   - Utiliser ResultsAggregator
   - Ajouter caching

### À Modifier
1. **routes/web.php**
   - Ajouter route API: `/api/analytics/{election}/data`
   - Garder route principale: `/analytics/dashboard/{election}`

## Design & UX

### Palette de couleurs
```css
/* Couleurs principales */
--primary: #6366f1; /* Indigo */
--success: #10b981; /* Green */
--warning: #f59e0b; /* Amber */
--danger: #ef4444; /* Red */
--info: #3b82f6; /* Blue */

/* Gradients */
--gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
--gradient-success: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
```

### Composants UI
- **KPI Cards**: Bordure gauche colorée, icône, valeur grande, label petit, sparkline optionnel
- **Charts**: Bordure arrondie, ombre légère, padding généreux
- **Tables**: Striped rows, hover effect, tri interactif
- **Refresh Button**: Animation spinner, pulse sur auto-refresh
- **Countdown**: Progress bar circulaire pour le prochain refresh

### Responsive Design
- **Mobile (< 768px)**: 1 colonne, graphiques simplifiés
- **Tablet (768-1024px)**: 2 colonnes
- **Desktop (> 1024px)**: 3 colonnes pour KPIs, 2 pour charts

## Ordre d'Implémentation

### Phase 1: Nettoyage (5 min)
1. Supprimer anciennes vues analytics
2. Supprimer ancien JS

### Phase 2: Backend (15 min)
1. Refactoriser `AnalyticsController::dashboard()`
2. Créer `AnalyticsController::getDashboardData()` API
3. Ajouter routes API

### Phase 3: Vue principale (30 min)
1. Créer structure HTML de `dashboard.blade.php`
2. Ajouter KPI cards (6 cartes)
3. Ajouter containers pour graphiques

### Phase 4: Graphiques ApexCharts (30 min)
1. Initialiser ApexCharts dans JS
2. Graphique résultats candidats (barres horizontales)
3. Graphique participation par région (zones)
4. Graphique tendances (ligne)
5. Sparklines dans KPI cards

### Phase 5: Auto-refresh (15 min)
1. Implémenter auto-refresh logic
2. Ajouter bouton manuel
3. Ajouter countdown indicator

### Phase 6: Filtres (15 min)
1. Sélecteur d'élection
2. Filtres géographiques
3. Logique de filtrage côté serveur

### Phase 7: Optimisation (10 min)
1. Ajouter caching
2. Optimiser requêtes (eager loading)
3. Tests responsive

## Points de Validation

- [ ] KPIs affichés correctement avec bonnes données
- [ ] Graphiques ApexCharts s'affichent et sont interactifs
- [ ] Auto-refresh fonctionne toutes les 30s
- [ ] Bouton "Actualiser" fonctionne
- [ ] Countdown visible et précis
- [ ] Filtres fonctionnent et mettent à jour les données
- [ ] Design responsive sur mobile/tablet/desktop
- [ ] Performance: chargement < 2s
- [ ] Cache fonctionne correctement
- [ ] Données cohérentes avec ResultsAggregator

## APIs ApexCharts à Utiliser

### Graphique en barres horizontales (Résultats candidats)
```javascript
{
    chart: { type: 'bar', horizontal: true },
    series: [{ data: [votes_per_candidate] }],
    plotOptions: { bar: { distributed: true } }
}
```

### Graphique en zones (Participation par région)
```javascript
{
    chart: { type: 'area' },
    series: [{ data: [participation_by_region] }],
    fill: { type: 'gradient' }
}
```

### Graphique linéaire (Tendances)
```javascript
{
    chart: { type: 'line', sparkline: false },
    series: [{ data: [participation_over_time] }],
    stroke: { curve: 'smooth' }
}
```

### Sparklines (Mini graphiques KPI)
```javascript
{
    chart: { type: 'line', sparkline: { enabled: true } },
    stroke: { curve: 'smooth', width: 2 },
    tooltip: { enabled: false }
}
```

## Notes Techniques

### Performance
- Utiliser `ResultsAggregator` pour calculs (déjà optimisé avec cache)
- Cache Laravel 5 minutes pour données analytics
- Eager loading pour relations
- Pagination pour tableaux si > 50 lignes

### Compatibilité
- ApexCharts: IE11+ (pas de soucis en 2025)
- Fetch API: tous navigateurs modernes
- CSS Grid: tous navigateurs modernes

### Sécurité
- CSRF token pour API calls
- Permissions: vérifier role pour filtres (admin voit tout, superviseurs zone assignée)
- Validation des filtres côté serveur

## Ressources

- ApexCharts Docs: https://apexcharts.com/docs/
- Tailwind CSS: https://tailwindcss.com/docs
- ResultsAggregator: `app/Services/ResultsAggregator.php` (déjà créé)

