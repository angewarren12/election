# Guide - Dashboard Superviseur de Sous-Préfecture

## Vue d'ensemble

Le dashboard pour les **superviseurs de sous-préfecture** a été créé pour permettre la supervision des lieux de vote et bureaux de vote assignés à leur sous-préfecture.

## Structure Hiérarchique

Dans le projet, la hiérarchie est organisée comme suit :
```
Région
  └── Département
      ├── Sous-Préfecture (niveau 1)
      └── Commune (niveau 1)
```

Les **sous-préfectures** et **communes** sont au **même niveau** sous le département.

## Fonctionnalités du Dashboard

### 1. Statistiques Principales
- **Élections** : Nombre d'élections assignées
- **Lieux de Vote** : Nombre de lieux de vote sous supervision
- **Bureaux de Vote** : Nombre total de bureaux de vote
- **Élections Actives** : Nombre d'élections en cours

### 2. Élections sous Supervision
- Liste des élections assignées au superviseur
- Statut de chaque élection (active, complétée, brouillon)
- Dates de début et fin
- Actions rapides : Voir détails, Lieux, Analytics

### 3. Actions de Supervision
- **Bureaux de Vote** : Accès direct aux lieux de vote de l'élection
- **Analytics** : Statistiques spécifiques à la sous-préfecture
- **Comptage** : Suivi du comptage des votes

### 4. Informations sur la Sous-Préfecture
- Détails des sous-préfectures assignées
- Nom, code, département parent
- Statut (active/inactive)
- Nombre de lieux de vote
- Lien vers les détails de la sous-préfecture

## Accès et Permissions

### Utilisateurs Éligibles
- Utilisateurs avec le rôle `sous_prefecture_supervisor`
- Assignés géographiquement à une ou plusieurs sous-préfectures

### Permissions
- **Lecture seule** pour les élections assignées
- **Supervision** des lieux de vote de leur sous-préfecture
- **Consultation** des analytics et statistiques
- **Accès interdit** à la création/modification d'entités (réservé aux admins)

## Navigation

### Liens Principaux
1. **Élections** → Détails de l'élection
2. **Lieux** → Liste des lieux de vote de l'élection
3. **Analytics** → Tableau de bord analytique
4. **Voir détails** → Page de détails de la sous-préfecture

### Filtrage Automatique
- Les données affichées sont automatiquement filtrées par :
  - Sous-préfectures assignées à l'utilisateur
  - Élections actives pour ces sous-préfectures

## Intégration avec le Système

### Modèle User
- `getAllAssignedSousPrefectures()` : Récupère toutes les sous-préfectures assignées
- `getAssignedSousPrefectures($electionId)` : Sous-préfectures pour une élection spécifique

### DashboardController
- `sousPrefectureSupervisorDashboard()` : Logique du dashboard
- Redirection automatique basée sur le rôle principal de l'utilisateur

### Vue Blade
- `resources/views/dashboard/sous-prefecture-supervisor.blade.php`
- Interface responsive avec Tailwind CSS
- Intégration avec les icônes FontAwesome

## Cas d'Usage

### Scénario 1 : Supervision d'une Élection
1. L'utilisateur se connecte en tant que superviseur de sous-préfecture
2. Il voit son dashboard avec les élections assignées
3. Il clique sur "Lieux" pour accéder aux lieux de vote
4. Il peut superviser les bureaux de vote de sa sous-préfecture

### Scénario 2 : Consultation des Statistiques
1. Accès au dashboard analytics via le bouton "Analytics"
2. Visualisation des statistiques de participation
3. Suivi du comptage des votes

### Scénario 3 : Gestion Multi-Élections
1. Si plusieurs élections sont assignées, elles apparaissent toutes
2. Navigation facile entre les différentes élections
3. Filtrage automatique par sous-préfecture

## Sécurité

### Contrôle d'Accès
- Vérification du rôle `sous_prefecture_supervisor`
- Validation des assignations géographiques
- Filtrage des données par sous-préfecture assignée

### Données Sensibles
- Seules les données de la sous-préfecture assignée sont visibles
- Pas d'accès aux données d'autres sous-préfectures
- Logs d'audit pour les actions de supervision

## Maintenance

### Ajout d'une Nouvelle Sous-Préfecture
1. Créer la sous-préfecture dans la hiérarchie
2. Assigner l'utilisateur via `UserGeographicAssignment`
3. Le dashboard se met à jour automatiquement

### Modification des Permissions
1. Modifier l'assignation géographique
2. Le dashboard reflète les changements immédiatement
3. Pas de redémarrage nécessaire

## Support Technique

### Débogage
- Vérifier les assignations géographiques dans `user_geographic_assignments`
- Contrôler le rôle principal via `getPrimaryRole()`
- Examiner les logs pour les erreurs d'accès

### Performance
- Les requêtes sont optimisées avec les relations Eloquent
- Cache des assignations pour éviter les requêtes répétées
- Pagination pour les grandes listes de données

---

**Note** : Ce dashboard suit le même pattern que les autres dashboards de supervision, assurant une cohérence dans l'expérience utilisateur.
