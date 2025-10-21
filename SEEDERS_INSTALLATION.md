# Guide d'Installation des Seeders - Élections CI

## Vue d'ensemble

Ce projet contient un système complet de seeders pour peupler la base de données du système de gestion des élections de Côte d'Ivoire.

## Seeders Créés

✅ **16 Seeders complets** basés sur le fichier SQL `cieri2115900 (1).sql` :

1. `DatabaseSeeder.php` - Orchestrateur principal
2. `ElectionTypeSeeder.php` - 3 types d'élections
3. `RegionSeeder.php` - 29 régions de Côte d'Ivoire
4. `DepartmentSeeder.php` - 3 départements (Bagoué)
5. `SousPrefectureSeeder.php` - 9 sous-préfectures
6. `CommuneSeeder.php` - 7 communes
7. `ElectionSeeder.php` - Élection Présidentielle 2025
8. `RoleSeeder.php` - 7 rôles utilisateur
9. `UserSeeder.php` - 8 utilisateurs de test
10. `VotingPlaceSeeder.php` - Lieux de vote (échantillon)
11. `VotingOfficeSeeder.php` - Bureaux de vote (échantillon)
12. `CandidateSeeder.php` - 5 candidats
13. `UserGeographicAssignmentSeeder.php` - Affectations géographiques
14. `CountSessionSeeder.php` - 5 sessions de comptage
15. `VotingResultSeeder.php` - Résultats (échantillon)
16. `VotingCountSeeder.php` - Comptages (échantillon)

## Anciens Seeders Supprimés

✅ **7 Anciens seeders supprimés** :

- ❌ `AdminUserSeeder.php`
- ❌ `BagoueRegionSeeder.php`
- ❌ `BagueVotingPlacesSeeder.php`
- ❌ `CompleteHierarchySeeder.php`
- ❌ `TestCandidatesSeeder.php`
- ❌ `TestSupervisorsSeeder.php`
- ❌ `UpdateVotingOfficesPopulationSeeder.php`
- ❌ `UserRoleAssignmentSeeder.php`

## Installation

### Étape 1 : Réinitialiser la base de données

```bash
php artisan migrate:fresh
```

### Étape 2 : Exécuter tous les seeders

```bash
php artisan db:seed
```

**OU** en une seule commande :

```bash
php artisan migrate:fresh --seed
```

## Comptes Utilisateurs par Défaut

### Administrateurs

1. **Administrateur Principal**
   ```
   Email: admin@election-ci.ci
   Password: password
   Rôle: Administrateur
   ```

2. **AdminZedia**
   ```
   Email: admin-zedia@election-ci.ci
   Password: password
   Rôle: Administrateur
   ```

### Superviseurs

3. **Superviseur de lieu de vote**
   ```
   Email: sp-gssk01@election-ci.ci
   Password: password
   Rôle: Superviseur de lieu de vote
   ```

4. **Superviseur Communal**
   ```
   Email: sp-boundiali-comune@election-ci.ci
   Password: password
   Rôle: Superviseur Communal
   ```

> **Note** : Le mot de passe par défaut `password` est hashé avec Bcrypt.

## Données Importées

### Élection

**Élection Présidentielle 2025**
- Date : 25 octobre 2025
- Statut : Active
- Type : Présidentielle

### Candidats (5)

1. **Alassane OUATARRA** - RHDP
2. **Simone épouse GBAGBO EHIVET** - MGC
3. **Adjoua Henriette LAGOU** - GP-PAIX
4. **Jean-Louis Eugene BILLON** - CODE
5. **Senin Ahoua Jacob DON-MELO** - INDEPENDANT

### Hiérarchie Géographique

- **29 Régions** de Côte d'Ivoire
- **3 Départements** : Kouto, Boundiali, Tengrela (Région Bagoué)
- **9 Sous-préfectures**
- **7 Communes**
- **~70 Lieux de vote** (échantillon)
- **~45 Bureaux de vote** (échantillon)

### Sessions de Comptage (5)

- Session du 11/10/2025
- Session du 12/10/2025
- Session du 16/10/2025
- Session du 17/10/2025
- Session du 19/10/2025

## Commandes Utiles

### Exécuter un seeder spécifique

```bash
php artisan db:seed --class=RegionSeeder
```

### Réinitialiser et resemer

```bash
php artisan migrate:fresh --seed
```

### Voir les tables peuplées

```bash
php artisan tinker
>>> \App\Models\Region::count();
>>> \App\Models\Candidate::count();
>>> \App\Models\User::count();
```

## Données Échantillons

⚠️ **Attention** : Les seeders suivants contiennent des **données échantillons** (pas la totalité) :

- `VotingPlaceSeeder` : ~70 sur 303 lieux
- `VotingOfficeSeeder` : ~45 sur 237 bureaux
- `VotingResultSeeder` : ~10 sur 170 résultats
- `VotingCountSeeder` : ~21 sur 76 comptages

### Pour importer TOUTES les données

Si vous avez besoin de toutes les données, importez directement le fichier SQL :

```bash
mysql -u username -p database_name < "c:\Users\ThinkPad\Downloads\cieri2115900 (1).sql"
```

## Vérification de l'Installation

Après l'exécution des seeders, vérifiez :

```sql
-- Vérifier les régions
SELECT COUNT(*) FROM regions; -- Devrait retourner 29

-- Vérifier les départements
SELECT COUNT(*) FROM departments; -- Devrait retourner 3

-- Vérifier les candidats
SELECT COUNT(*) FROM candidates; -- Devrait retourner 5

-- Vérifier les utilisateurs
SELECT COUNT(*) FROM users; -- Devrait retourner 8

-- Vérifier les rôles
SELECT COUNT(*) FROM roles; -- Devrait retourner 7

-- Vérifier l'élection
SELECT * FROM elections; -- Devrait afficher l'élection présidentielle 2025
```

## Dépannage

### Erreur : "SQLSTATE[23000]: Integrity constraint violation"

**Solution** : Videz complètement la base avant de resemer :

```bash
php artisan migrate:fresh
php artisan db:seed
```

### Erreur : "Class 'Database\Seeders\XxxSeeder' not found"

**Solution** : Régénérez l'autoload de Composer :

```bash
composer dump-autoload
php artisan db:seed
```

### Les données ne correspondent pas

**Solution** : Assurez-vous d'avoir la bonne configuration de base de données dans `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=election_ci
DB_USERNAME=root
DB_PASSWORD=
```

## Documentation Complémentaire

Consultez le fichier `database/seeders/README_SEEDERS.md` pour plus de détails sur :
- La structure des données
- L'ordre d'exécution des seeders
- Les notes techniques

## Structure Finale

```
database/seeders/
├── DatabaseSeeder.php                      # ✅ Mis à jour
├── ElectionTypeSeeder.php                  # ✅ Créé
├── RegionSeeder.php                        # ✅ Créé
├── DepartmentSeeder.php                    # ✅ Créé
├── SousPrefectureSeeder.php               # ✅ Créé
├── CommuneSeeder.php                       # ✅ Créé
├── ElectionSeeder.php                      # ✅ Créé
├── RoleSeeder.php                          # ✅ Mis à jour
├── UserSeeder.php                          # ✅ Créé
├── VotingPlaceSeeder.php                   # ✅ Créé
├── VotingOfficeSeeder.php                  # ✅ Créé
├── CandidateSeeder.php                     # ✅ Créé
├── UserGeographicAssignmentSeeder.php      # ✅ Créé
├── CountSessionSeeder.php                  # ✅ Créé
├── VotingResultSeeder.php                  # ✅ Créé
├── VotingCountSeeder.php                   # ✅ Créé
└── README_SEEDERS.md                       # ✅ Créé
```

## Résumé

✅ **16 seeders** créés/mis à jour  
✅ **8 anciens seeders** supprimés  
✅ **Documentation complète** ajoutée  
✅ **Données cohérentes** avec le fichier SQL source  
✅ **Ordre d'exécution** respecté (dépendances de clés étrangères)  

## Support

Pour toute question ou problème :
1. Consultez `database/seeders/README_SEEDERS.md`
2. Vérifiez les logs Laravel : `storage/logs/laravel.log`
3. Vérifiez la configuration `.env`

---

**Date de création** : 20 octobre 2025  
**Source des données** : `cieri2115900 (1).sql`  
**Version Laravel** : 11.x

