# Seeders de la Base de Données - Élections CI

## Description

Ce dossier contient tous les seeders pour peupler la base de données du système de gestion des élections de Côte d'Ivoire avec des données de test/production.

## Seeders Disponibles

Les seeders sont exécutés dans l'ordre suivant par le `DatabaseSeeder` :

1. **ElectionTypeSeeder** - Types d'élections (Présidentielle, Législative, Municipale)
2. **RegionSeeder** - 29 régions de Côte d'Ivoire
3. **DepartmentSeeder** - Départements (Kouto, Boundiali, Tengrela)
4. **SousPrefectureSeeder** - Sous-préfectures
5. **CommuneSeeder** - Communes
6. **ElectionSeeder** - Élections (Élection Présidentielle 2025)
7. **RoleSeeder** - 7 rôles système (Admin, Superviseurs...)
8. **UserSeeder** - Utilisateurs de test
9. **VotingPlaceSeeder** - Lieux de vote (échantillon)
10. **VotingOfficeSeeder** - Bureaux de vote (échantillon)
11. **CandidateSeeder** - 5 candidats à l'élection présidentielle
12. **UserGeographicAssignmentSeeder** - Affectations géographiques des utilisateurs
13. **CountSessionSeeder** - Sessions de comptage
14. **VotingResultSeeder** - Résultats de vote (échantillon)
15. **VotingCountSeeder** - Comptages de vote (échantillon)

## Utilisation

### Exécuter tous les seeders

```bash
php artisan db:seed
```

### Exécuter un seeder spécifique

```bash
php artisan db:seed --class=RegionSeeder
```

### Rafraîchir la base de données et exécuter tous les seeders

```bash
php artisan migrate:fresh --seed
```

## Données Importantes

### Utilisateurs par défaut

1. **Administrateur Principal**
   - Email: `admin@election-ci.ci`
   - Mot de passe: `password` (hash: `$2y$12$2Iy7jZf0nfEqiulGxykYduZHv0uZ726PhG4.wqdcGo5vU2SrhJNZW`)
   - Rôle: Admin

2. **AdminZedia**
   - Email: `admin-zedia@election-ci.ci`
   - Mot de passe: `password`
   - Rôle: Admin

3. **Superviseur de lieu de vote**
   - Email: `sp-gssk01@election-ci.ci`
   - Mot de passe: `password`
   - Rôle: Superviseur de lieu de vote

### Candidats

1. **Alassane OUATARRA** - RHDP
2. **Simone épouse GBAGBO EHIVET** - MGC
3. **Adjoua Henriette LAGOU** - GP-PAIX
4. **Jean-Louis Eugene BILLON** - CODE
5. **Senin Ahoua Jacob DON-MELO** - INDEPENDANT

### Hiérarchie Géographique

- **Régions**: 29 régions de Côte d'Ivoire
- **Départements**: 3 départements (Kouto, Boundiali, Tengrela) dans la région Bagoué
- **Communes**: 7 communes
- **Sous-préfectures**: 9 sous-préfectures

## Notes Importantes

### Données Échantillons

Les seeders suivants contiennent des **données échantillons** et non la totalité des données du fichier SQL source :

- `VotingPlaceSeeder` : ~70 lieux de vote sur 303
- `VotingOfficeSeeder` : ~45 bureaux de vote sur 237
- `VotingResultSeeder` : ~10 résultats sur 170
- `VotingCountSeeder` : ~21 comptages sur 76

### Pour Importer Toutes les Données

Si vous avez besoin de toutes les données du fichier SQL source, vous pouvez :

1. **Option 1** : Importer directement le fichier SQL
   ```bash
   mysql -u username -p database_name < cieri2115900.sql
   ```

2. **Option 2** : Compléter les seeders avec toutes les données du fichier SQL

### Contraintes de Clés Étrangères

Certains seeders désactivent temporairement les contraintes de clés étrangères pour permettre l'insertion de données avec des IDs spécifiques :

```php
DB::statement('SET FOREIGN_KEY_CHECKS=0;');
// ... insertions ...
DB::statement('SET FOREIGN_KEY_CHECKS=1;');
```

## Structure des Données

### Élection Présidentielle 2025

- **Nom**: Élection Présidentielle 2025
- **Type**: Présidentielle
- **Date**: 25 octobre 2025
- **Statut**: Active
- **Candidats**: 5

### Sessions de Comptage

5 sessions de comptage actives :
- Session du 11/10/2025
- Session du 12/10/2025
- Session du 16/10/2025
- Session du 17/10/2025
- Session du 19/10/2025

## Dépannage

### Erreur de duplication de clés

Si vous obtenez une erreur de duplication de clés, videz d'abord la base de données :

```bash
php artisan migrate:fresh
php artisan db:seed
```

### Erreur de contrainte de clés étrangères

Assurez-vous que les seeders s'exécutent dans l'ordre correct défini dans `DatabaseSeeder.php`.

## Source des Données

Les données proviennent du fichier SQL : `cieri2115900 (1).sql` (dump MySQL du 20 octobre 2025)

## Maintenance

Pour mettre à jour les seeders avec de nouvelles données :

1. Modifiez le seeder concerné
2. Exécutez `php artisan db:seed --class=NomDuSeeder`

Pour ajouter un nouveau seeder :

1. Créez le fichier dans `database/seeders/`
2. Ajoutez-le à la liste dans `DatabaseSeeder.php`
3. Respectez l'ordre des dépendances

