# Plan: Système de Génération de Rapports Électoraux (Style Power BI)

## Vue d'ensemble

Créer une page de génération de rapports professionnelle pour l'élection avec:
- Interface moderne style Power BI
- Filtres avancés multiples
- Exports multiformats (PDF, Excel, CSV, Word)
- Rapports prédéfinis et personnalisables
- Visualisations riches
- Planification et automatisation

## Objectifs

1. ✅ Interface utilisateur professionnelle et intuitive
2. ✅ Filtres puissants (géographiques, temporels, candidats, bureaux)
3. ✅ Exports multiformats avec mise en page professionnelle
4. ✅ Rapports prédéfinis (synthèse, détaillé, comparatif, géographique)
5. ✅ Génération rapide et optimisée
6. ✅ Historique des rapports générés
7. ✅ Planification automatique (optionnel)

## Types de Rapports à Implémenter

### 1. Rapport de Synthèse Globale
**Contenu**:
- Vue d'ensemble de l'élection (dates, type, statut)
- KPIs principaux (inscrits, votants, participation, suffrages exprimés)
- Résultats par candidat (tableau + graphique)
- Top 5 régions par participation
- Taux de remontée des bureaux
- Graphiques: Camembert (répartition votes), Barres (candidats), Carte (régions)

**Formats**: PDF, Excel, Word

### 2. Rapport Détaillé par Bureau
**Contenu**:
- Liste complète de tous les bureaux de vote
- Pour chaque bureau: inscrits, votants, taux participation, résultats par candidat
- Filtres: région, département, commune, sous-préfecture
- Tri: par participation, par bureau, par zone
- Graphiques: Heatmap participation, Barres comparatives

**Formats**: PDF, Excel, CSV

### 3. Rapport Géographique
**Contenu**:
- Analyse par région/département/commune
- Participation par zone géographique
- Résultats par candidat par zone
- Comparaison inter-régionale
- Graphiques: Carte choroplèthe, Barres empilées, Radar

**Formats**: PDF, Excel

### 4. Rapport Comparatif Candidats
**Contenu**:
- Performance de chaque candidat par zone
- Analyse des bastions (zones fortes/faibles)
- Évolution des votes (si données temporelles)
- Graphiques: Barres groupées, Scatter plot, Treemap

**Formats**: PDF, Excel

### 5. Rapport de Participation
**Contenu**:
- Analyse détaillée de la participation
- Taux par zone, par type de bureau
- Évolution temporelle (si disponible)
- Bulletins blancs et nuls
- Graphiques: Ligne temporelle, Histogramme, Box plot

**Formats**: PDF, Excel

### 6. Rapport d'Anomalies (Audit)
**Contenu**:
- Bureaux avec participation > 100% ou < 10%
- Incohérences dans les chiffres
- Bureaux n'ayant pas remonté de résultats
- Bulletins nuls/blancs anormalement élevés
- Graphiques: Scatter plot anomalies, Tableaux d'alerte

**Formats**: PDF, Excel

### 7. Rapport Exécutif (1 page)
**Contenu**:
- Résumé ultra-compact pour décideurs
- 4-5 KPIs clés avec sparklines
- Gagnant + écart avec 2ème
- Carte participation simplifiée
- Format A4 portrait, 1 page uniquement

**Formats**: PDF

## Architecture Technique

### Backend (Laravel)

#### 1. Controller: `app/Http/Controllers/ReportController.php`
```php
class ReportController extends Controller
{
    // Page principale
    public function index(Election $election)
    
    // Générer un rapport
    public function generate(Election $election, Request $request)
    
    // Télécharger un rapport
    public function download(Election $election, Report $report)
    
    // Historique des rapports
    public function history(Election $election)
    
    // Supprimer un rapport
    public function destroy(Report $report)
    
    // Planifier un rapport (optionnel)
    public function schedule(Election $election, Request $request)
}
```

#### 2. Service: `app/Services/ReportGenerator.php`
```php
class ReportGenerator
{
    // Générer rapport synthèse
    public function generateSynthesis(Election $election, array $filters, string $format)
    
    // Générer rapport détaillé
    public function generateDetailed(Election $election, array $filters, string $format)
    
    // Générer rapport géographique
    public function generateGeographic(Election $election, array $filters, string $format)
    
    // Générer rapport comparatif
    public function generateComparative(Election $election, array $filters, string $format)
    
    // Générer rapport participation
    public function generateParticipation(Election $election, array $filters, string $format)
    
    // Générer rapport anomalies
    public function generateAnomalies(Election $election, array $filters, string $format)
    
    // Générer rapport exécutif
    public function generateExecutive(Election $election, array $filters, string $format)
}
```

#### 3. Exports: Utiliser packages Laravel
- **PDF**: `barryvdh/laravel-dompdf` ou `spatie/laravel-pdf`
- **Excel**: `maatwebsite/excel` (PhpSpreadsheet)
- **Word**: `phpoffice/phpword`
- **CSV**: Native Laravel

#### 4. Model: `app/Models/Report.php`
```php
class Report extends Model
{
    protected $fillable = [
        'election_id',
        'user_id',
        'type', // synthesis, detailed, geographic, etc.
        'format', // pdf, excel, csv, word
        'filters', // JSON
        'file_path',
        'file_size',
        'status', // pending, completed, failed
        'generated_at',
    ];
    
    protected $casts = [
        'filters' => 'array',
        'generated_at' => 'datetime',
    ];
}
```

#### 5. Migration: `create_reports_table`
```php
Schema::create('reports', function (Blueprint $table) {
    $table->id();
    $table->foreignId('election_id')->constrained()->onDelete('cascade');
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('type'); // synthesis, detailed, etc.
    $table->string('format'); // pdf, excel, csv, word
    $table->json('filters')->nullable();
    $table->string('file_path');
    $table->integer('file_size')->nullable();
    $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
    $table->timestamp('generated_at')->nullable();
    $table->timestamps();
    
    $table->index(['election_id', 'user_id']);
    $table->index('status');
});
```

#### 6. Job: `app/Jobs/GenerateReportJob.php` (pour rapports lourds)
```php
class GenerateReportJob implements ShouldQueue
{
    public function handle(ReportGenerator $generator)
    {
        // Générer le rapport en arrière-plan
        // Notifier l'utilisateur quand terminé
    }
}
```

### Frontend (Blade + JavaScript)

#### 1. Vue: `resources/views/reports/index.blade.php`
**Structure**:
```html
<!-- Header avec titre et description -->
<div class="header-section"></div>

<!-- Sélection du type de rapport (7 cartes) -->
<div class="report-types-grid">
    <!-- Carte pour chaque type de rapport -->
</div>

<!-- Panneau de filtres (sidebar ou modal) -->
<div class="filters-panel">
    <!-- Filtres géographiques -->
    <!-- Filtres temporels -->
    <!-- Filtres candidats -->
    <!-- Filtres bureaux -->
</div>

<!-- Sélection du format d'export -->
<div class="format-selector">
    <!-- PDF, Excel, CSV, Word -->
</div>

<!-- Bouton de génération -->
<div class="generate-button"></div>

<!-- Historique des rapports générés -->
<div class="reports-history">
    <!-- Tableau avec rapports précédents -->
</div>
```

#### 2. JavaScript: `public/js/report-generator.js`
```javascript
// Gestion de la sélection du type de rapport
// Gestion des filtres (cascading dropdowns)
// Validation avant génération
// Appel API pour générer
// Polling pour vérifier statut (si async)
// Téléchargement automatique
// Gestion de l'historique
```

### Design UI (Style Power BI)

#### Palette de couleurs
```css
--primary: #F2C811; /* Jaune Power BI */
--secondary: #005A9E; /* Bleu Power BI */
--accent: #00BCF2; /* Cyan Power BI */
--dark: #252423; /* Gris foncé */
--light: #F3F2F1; /* Gris clair */
--success: #107C10; /* Vert */
--warning: #FFB900; /* Orange */
--danger: #D13438; /* Rouge */
```

#### Composants UI
1. **Cartes de types de rapports**: 
   - Icône grande + titre + description
   - Hover effect avec élévation
   - Badge "Recommandé" sur synthèse

2. **Panneau de filtres**:
   - Sidebar gauche ou modal
   - Sections collapsibles
   - Dropdowns cascadés (Région → Département → Commune)
   - Date range picker
   - Multi-select pour candidats/bureaux
   - Bouton "Réinitialiser les filtres"

3. **Sélecteur de format**:
   - 4 boutons radio avec icônes
   - Indication de la taille estimée
   - Recommandation selon le type

4. **Bouton de génération**:
   - Grand, coloré (gradient)
   - Animation lors de la génération
   - Désactivé si filtres invalides

5. **Historique**:
   - Tableau avec colonnes: Type, Format, Date, Taille, Actions
   - Actions: Télécharger, Supprimer
   - Pagination si > 10 rapports

## Filtres Disponibles

### 1. Filtres Géographiques
- **Région**: Multi-select, toutes par défaut
- **Département**: Dépend de région sélectionnée
- **Commune**: Dépend de département sélectionné
- **Sous-préfecture**: Dépend de département sélectionné
- **Lieu de vote**: Multi-select
- **Bureau de vote**: Multi-select

### 2. Filtres Temporels
- **Période de remontée**: Date début - Date fin
- **Heure de remontée**: Plage horaire (si données disponibles)

### 3. Filtres Candidats
- **Candidats**: Multi-select, tous par défaut
- **Parti politique**: Multi-select

### 4. Filtres Bureaux
- **Statut**: Avec résultats / Sans résultats
- **Taux de participation**: Min - Max (slider)
- **Nombre d'inscrits**: Min - Max

### 5. Filtres Avancés
- **Anomalies uniquement**: Checkbox
- **Top N**: Nombre de résultats à afficher
- **Tri**: Par participation, par votes, alphabétique

## Formats d'Export

### PDF
**Caractéristiques**:
- Mise en page professionnelle A4
- En-tête avec logo + titre élection
- Pied de page avec numéro de page + date génération
- Table des matières (rapports longs)
- Graphiques haute résolution
- Tableaux avec bordures et alternance de couleurs
- Signature numérique (optionnel)

**Librairie**: `barryvdh/laravel-dompdf` ou `spatie/laravel-pdf`

### Excel
**Caractéristiques**:
- Feuilles multiples (Synthèse, Détails, Graphiques)
- Tableaux formatés avec styles
- Graphiques Excel natifs
- Filtres et tri activés
- Formules pour calculs dynamiques
- Mise en forme conditionnelle (couleurs selon valeurs)

**Librairie**: `maatwebsite/excel`

### CSV
**Caractéristiques**:
- Format simple pour import dans autres outils
- Encodage UTF-8 avec BOM
- Séparateur: point-virgule (;) ou virgule (,)
- Une ligne d'en-tête
- Données brutes sans mise en forme

**Librairie**: Native Laravel

### Word
**Caractéristiques**:
- Document éditable
- Styles de titres (Heading 1, 2, 3)
- Tableaux avec bordures
- Images des graphiques
- Table des matières automatique
- Commentaires et annotations (optionnel)

**Librairie**: `phpoffice/phpword`

## Génération de Graphiques pour Exports

### Pour PDF/Word
**Librairie**: `ConsoleTVs/Charts` + `intervention/image`
- Générer graphiques côté serveur
- Sauvegarder en PNG/JPG
- Insérer dans document

### Pour Excel
**Librairie**: `maatwebsite/excel` (PhpSpreadsheet)
- Créer graphiques Excel natifs
- Interactifs dans le fichier

### Types de graphiques
1. **Barres**: Résultats candidats, Participation par zone
2. **Camembert**: Répartition des votes
3. **Ligne**: Évolution temporelle
4. **Carte choroplèthe**: Participation géographique
5. **Heatmap**: Matrice de participation
6. **Sparklines**: Mini-graphiques dans tableaux

## Optimisations Performance

### 1. Cache
```php
// Cacher les données sources (5 min)
$data = Cache::remember("report_data_{$electionId}", 300, function() {
    return ResultsAggregator::getElectionTotals($electionId);
});
```

### 2. Queue Jobs
```php
// Pour rapports > 1000 lignes, utiliser queue
if ($rowCount > 1000) {
    GenerateReportJob::dispatch($election, $filters, $format);
    return response()->json(['status' => 'queued']);
}
```

### 3. Streaming (CSV/Excel)
```php
// Streamer les données pour éviter memory overflow
return Excel::download(new ReportExport($election), 'report.xlsx');
```

### 4. Compression
```php
// Compresser les fichiers volumineux
$zip = new ZipArchive();
$zip->addFile($pdfPath);
```

## Sécurité et Permissions

### 1. Permissions
```php
// Middleware pour vérifier les droits
Route::middleware(['auth', 'permission:generate_reports'])->group(function() {
    Route::get('/reports', [ReportController::class, 'index']);
});
```

### 2. Filtres selon rôle
```php
// Superviseurs ne voient que leur zone
if (!$user->isAdmin()) {
    $filters['region_id'] = $user->getAssignedRegions()->pluck('id');
}
```

### 3. Limitation
```php
// Max 10 rapports par heure par utilisateur
RateLimiter::for('reports', function (Request $request) {
    return Limit::perHour(10)->by($request->user()->id);
});
```

### 4. Validation
```php
// Valider les filtres
$request->validate([
    'type' => 'required|in:synthesis,detailed,geographic,comparative,participation,anomalies,executive',
    'format' => 'required|in:pdf,excel,csv,word',
    'filters.region_id' => 'nullable|array',
    'filters.region_id.*' => 'exists:regions,id',
]);
```

## Ordre d'Implémentation

### Phase 1: Infrastructure (2h)
1. Créer migration `reports` table
2. Créer model `Report`
3. Installer packages (dompdf, excel, phpword)
4. Créer `ReportController`
5. Créer routes

### Phase 2: Service de génération (3h)
1. Créer `ReportGenerator` service
2. Implémenter méthode `generateSynthesis()` (PDF uniquement)
3. Tester génération basique
4. Ajouter Excel export
5. Ajouter CSV export
6. Ajouter Word export

### Phase 3: Interface utilisateur (3h)
1. Créer vue `reports/index.blade.php`
2. Créer 7 cartes de types de rapports
3. Créer panneau de filtres (HTML)
4. Créer sélecteur de format
5. Créer bouton de génération
6. Créer section historique

### Phase 4: JavaScript et interactions (2h)
1. Créer `report-generator.js`
2. Implémenter gestion des filtres
3. Implémenter validation
4. Implémenter appel API
5. Implémenter téléchargement
6. Implémenter gestion historique

### Phase 5: Autres types de rapports (4h)
1. Implémenter rapport détaillé
2. Implémenter rapport géographique
3. Implémenter rapport comparatif
4. Implémenter rapport participation
5. Implémenter rapport anomalies
6. Implémenter rapport exécutif

### Phase 6: Graphiques (2h)
1. Installer `ConsoleTVs/Charts`
2. Créer helper pour graphiques
3. Intégrer graphiques dans PDF
4. Intégrer graphiques dans Excel
5. Intégrer graphiques dans Word

### Phase 7: Optimisations (1h)
1. Ajouter cache
2. Créer job pour rapports lourds
3. Implémenter streaming
4. Tester performance

### Phase 8: Tests et polish (1h)
1. Tester tous types de rapports
2. Tester tous formats
3. Tester avec différents filtres
4. Vérifier responsive
5. Corriger bugs

**Total estimé: 18 heures**

## Packages à Installer

```bash
# PDF
composer require barryvdh/laravel-dompdf

# Excel
composer require maatwebsite/excel

# Word
composer require phpoffice/phpword

# Graphiques (optionnel)
composer require consoletvs/charts:7.*

# Image manipulation
composer require intervention/image
```

## Structure des Fichiers

```
app/
├── Http/
│   └── Controllers/
│       └── ReportController.php
├── Services/
│   ├── ReportGenerator.php
│   └── ChartGenerator.php
├── Models/
│   └── Report.php
├── Jobs/
│   └── GenerateReportJob.php
└── Exports/
    ├── SynthesisExport.php
    ├── DetailedExport.php
    └── ...

resources/
└── views/
    └── reports/
        ├── index.blade.php
        ├── templates/
        │   ├── synthesis-pdf.blade.php
        │   ├── detailed-pdf.blade.php
        │   └── ...
        └── partials/
            ├── filters.blade.php
            └── history.blade.php

public/
└── js/
    └── report-generator.js

storage/
└── app/
    └── reports/
        └── [fichiers générés]

database/
└── migrations/
    └── xxxx_create_reports_table.php
```

## Exemples de Rapports

### Rapport Synthèse (PDF) - Structure
```
┌─────────────────────────────────────────┐
│ LOGO          RAPPORT DE SYNTHÈSE       │
│               Élection Présidentielle   │
│               20 Octobre 2025           │
├─────────────────────────────────────────┤
│                                         │
│ 1. VUE D'ENSEMBLE                       │
│    • Type: Présidentielle               │
│    • Date: 20/10/2025                   │
│    • Statut: Terminée                   │
│                                         │
│ 2. INDICATEURS CLÉS                     │
│    ┌─────────┬─────────┬─────────┐    │
│    │Inscrits │ Votants │  Taux   │    │
│    │ 150,000 │ 127,500 │ 85.00%  │    │
│    └─────────┴─────────┴─────────┘    │
│                                         │
│ 3. RÉSULTATS PAR CANDIDAT               │
│    [Graphique en barres]                │
│    [Tableau détaillé]                   │
│                                         │
│ 4. PARTICIPATION PAR RÉGION             │
│    [Carte choroplèthe]                  │
│    [Top 5 régions]                      │
│                                         │
│ 5. STATISTIQUES COMPLÉMENTAIRES         │
│    • Bureaux remontés: 280/320 (87.5%) │
│    • Bulletins blancs: 1,500 (1.2%)    │
│    • Bulletins nuls: 500 (0.4%)        │
│                                         │
├─────────────────────────────────────────┤
│ Page 1/3      Généré le 20/10/2025     │
└─────────────────────────────────────────┘
```

## Points de Validation

- [ ] Page rapports accessible depuis menu
- [ ] 7 types de rapports disponibles
- [ ] Filtres fonctionnent (géo, temps, candidats)
- [ ] Export PDF fonctionne
- [ ] Export Excel fonctionne
- [ ] Export CSV fonctionne
- [ ] Export Word fonctionne
- [ ] Graphiques s'affichent dans exports
- [ ] Historique affiche rapports précédents
- [ ] Téléchargement fonctionne
- [ ] Suppression fonctionne
- [ ] Permissions respectées (admin vs superviseur)
- [ ] Performance acceptable (< 10s pour rapport simple)
- [ ] Responsive sur mobile/tablet
- [ ] Pas d'erreur de mémoire (rapports lourds)

## Améliorations Futures (V2)

1. **Planification automatique**:
   - Générer rapports quotidiens/hebdomadaires
   - Envoi par email automatique

2. **Rapports personnalisés**:
   - Builder de rapports drag & drop
   - Sauvegarder templates personnalisés

3. **Partage**:
   - Lien de partage sécurisé
   - Expiration automatique

4. **Notifications**:
   - Email quand rapport prêt (si async)
   - Push notification

5. **Comparaison multi-élections**:
   - Comparer 2+ élections
   - Graphiques d'évolution

6. **API publique**:
   - Endpoint pour générer rapports via API
   - Webhooks

7. **Watermark**:
   - Filigrane "CONFIDENTIEL"
   - QR code de vérification

8. **Signature électronique**:
   - Signer PDF avec certificat
   - Horodatage

---

**Plan créé**: 20 octobre 2025  
**Complexité**: Élevée  
**Durée estimée**: 18 heures  
**Priorité**: Haute

