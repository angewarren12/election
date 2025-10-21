# Guide - Affichage des Zones Géographiques dans les Dashboards

## Vue d'ensemble

Le système d'affichage des zones géographiques a été amélioré pour montrer le **nom spécifique** de la zone assignée à l'utilisateur dans le badge "Connecté en tant que" de chaque dashboard.

## Fonctionnalités

### Avant (Affichage générique)
```
Connecté en tant que: Jean Dupont
Superviseur Commune
```

### Après (Affichage spécifique)
```
Connecté en tant que: Jean Dupont
Superviseur Commune BOUNDIALI
```

## Méthodes Ajoutées au Modèle User

### 1. `getPrimaryAssignedAreaName()`
- **Fonction** : Récupère le nom de la zone géographique la plus spécifique assignée à l'utilisateur
- **Priorité hiérarchique** :
  1. Bureau de vote (le plus spécifique)
  2. Lieu de vote
  3. Commune
  4. Sous-préfecture
  5. Département
  6. Région (le plus général)

### 2. `getAssignedAreaNames()`
- **Fonction** : Récupère tous les noms des zones géographiques assignées
- **Retour** : Chaîne de caractères avec tous les noms séparés par des virgules

## Dashboards Mis à Jour

### 1. Superviseur de Commune
```php
Superviseur Commune {{ auth()->user()->getPrimaryAssignedAreaName() }}
```
**Exemple** : `Superviseur Commune BOUNDIALI`

### 2. Superviseur de Sous-Préfecture
```php
Superviseur Sous-Préfecture {{ auth()->user()->getPrimaryAssignedAreaName() }}
```
**Exemple** : `Superviseur Sous-Préfecture KORHOGO`

### 3. Superviseur de Lieu de Vote
```php
Superviseur Lieu de Vote {{ auth()->user()->getPrimaryAssignedAreaName() }}
```
**Exemple** : `Superviseur Lieu de Vote École Primaire BOUNDIALI`

### 4. Superviseur de Bureau de Vote
```php
Superviseur Bureau {{ auth()->user()->getPrimaryAssignedAreaName() }}
```
**Exemple** : `Superviseur Bureau Bureau 01 - École Primaire`

### 5. Superviseur de Département
```php
Superviseur Département {{ auth()->user()->getPrimaryAssignedAreaName() }}
```
**Exemple** : `Superviseur Département KORHOGO`

### 6. Superviseur de Région
```php
Superviseur Région {{ auth()->user()->getPrimaryAssignedAreaName() }}
```
**Exemple** : `Superviseur Région PÔRTO`

## Logique de Priorité

### Hiérarchie des Zones
```
Région (niveau 6 - le plus général)
  └── Département (niveau 5)
      ├── Sous-Préfecture (niveau 4)
      └── Commune (niveau 4)
          └── Lieu de Vote (niveau 2)
              └── Bureau de Vote (niveau 1 - le plus spécifique)
```

### Règle de Sélection
- Le système sélectionne **automatiquement** la zone la plus spécifique assignée à l'utilisateur
- Si un utilisateur est assigné à un bureau de vote ET à une commune, c'est le **nom du bureau de vote** qui s'affiche
- Si un utilisateur est assigné à une commune ET à un département, c'est le **nom de la commune** qui s'affiche

## Cas d'Usage

### Scénario 1 : Superviseur de Commune
1. Utilisateur assigné à la commune "BOUNDIALI"
2. Affichage : `Superviseur Commune BOUNDIALI`
3. L'utilisateur voit clairement quelle commune il supervise

### Scénario 2 : Superviseur Multi-Niveaux
1. Utilisateur assigné à la commune "BOUNDIALI" ET au lieu de vote "École Primaire"
2. Affichage : `Superviseur Lieu de Vote École Primaire BOUNDIALI`
3. Le système privilégie le niveau le plus spécifique (lieu de vote)

### Scénario 3 : Superviseur de Sous-Préfecture
1. Utilisateur assigné à la sous-préfecture "KORHOGO"
2. Affichage : `Superviseur Sous-Préfecture KORHOGO`
3. L'utilisateur voit clairement quelle sous-préfecture il supervise

## Avantages

### 1. Clarté pour l'Utilisateur
- L'utilisateur sait **exactement** quelle zone il supervise
- Plus de confusion sur l'étendue de ses responsabilités
- Identification rapide de sa zone d'action

### 2. Contexte Géographique
- Affichage du nom de la zone géographique réelle
- Meilleure compréhension de la hiérarchie administrative
- Facilité de navigation entre les différents niveaux

### 3. Cohérence Visuelle
- Tous les dashboards suivent le même pattern d'affichage
- Badges colorés selon le type de superviseur
- Interface utilisateur cohérente et professionnelle

## Configuration

### Assignations Géographiques
Les noms affichés dépendent des assignations dans la table `user_geographic_assignments` :
- `region_id` → Nom de la région
- `department_id` → Nom du département
- `sous_prefecture_id` → Nom de la sous-préfecture
- `commune_id` → Nom de la commune
- `voting_place_id` → Nom du lieu de vote
- `voting_office_id` → Nom du bureau de vote

### Relations Eloquent
Les relations suivantes doivent être définies dans `UserGeographicAssignment` :
- `region()`
- `department()`
- `sousPrefecture()`
- `commune()`
- `votingPlace()`
- `votingOffice()`

## Maintenance

### Ajout d'une Nouvelle Zone
1. Créer la zone géographique dans la hiérarchie
2. Assigner l'utilisateur via `UserGeographicAssignment`
3. Le nom s'affiche automatiquement dans le dashboard

### Modification des Assignations
1. Modifier l'assignation géographique
2. Le dashboard se met à jour automatiquement
3. Pas de redémarrage nécessaire

## Support Technique

### Débogage
- Vérifier les assignations dans `user_geographic_assignments`
- Contrôler les relations Eloquent
- Examiner les logs pour les erreurs de requête

### Performance
- Les relations sont chargées avec `with()` pour éviter le problème N+1
- Cache des assignations pour optimiser les performances
- Requêtes optimisées avec les jointures appropriées

---

**Note** : Cette fonctionnalité améliore significativement l'expérience utilisateur en fournissant un contexte géographique clair et précis pour chaque superviseur.
