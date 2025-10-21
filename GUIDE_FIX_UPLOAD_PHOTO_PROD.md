# Guide: Correction Upload Photos Candidats en Production

## Problème Résolu

Le candidat était créé mais la photo ne s'enregistrait pas en production. 

**Cause**: Le code utilisait `fetch()` avec `method: 'PUT'` pour les mises à jour, ce qui ne permet pas l'envoi de fichiers via `FormData`. La différence de comportement entre local et prod était due aux configurations PHP/serveur différentes.

**Solution**: Utiliser `POST` avec `_method=PUT` (method spoofing Laravel) au lieu de vraiment utiliser `PUT`, ce qui permet à `FormData` de bien transmettre les fichiers.

## Fichiers Modifiés

### resources/views/elections/candidates.blade.php (lignes 974-999)

```javascript
// AVANT
const method = candidateId ? 'PUT' : 'POST';
fetch(url, {
    method: method,
    ...
})

// APRÈS
if (candidateId) {
    formData.append('_method', 'PUT'); // Method spoofing Laravel
}
fetch(url, {
    method: 'POST', // Toujours POST pour permettre l'envoi de fichiers
    ...
})
```

## Déploiement en Production

### 1. Déployer le code

```bash
# Via Git
git add resources/views/elections/candidates.blade.php
git commit -m "Fix: Upload photos candidats en production (method spoofing)"
git push origin main

# Ou via FTP/SFTP
# Uploader le fichier resources/views/elections/candidates.blade.php
```

### 2. Vérifier les permissions du dossier

Via SSH ou le gestionnaire de fichiers LWS Panel:

```bash
# Vérifier les permissions actuelles
ls -la storage/app/public/candidates

# Si nécessaire, corriger les permissions
chmod 775 storage/app/public/candidates
chown -R www-data:www-data storage/app/public/candidates

# Ou selon votre serveur
chown -R apache:apache storage/app/public/candidates
# Ou
chown -R nginx:nginx storage/app/public/candidates
```

### 3. Vérifier le symlink

```bash
# Le symlink doit pointer vers storage/app/public
ls -la public/storage

# Si le symlink n'existe pas, le créer
php artisan storage:link
```

### 4. Vider le cache (optionnel mais recommandé)

```bash
php artisan view:clear
php artisan cache:clear
```

## Tests à Effectuer

### Test 1: Création d'un candidat avec photo

1. Aller sur `/elections/{id}/candidates`
2. Cliquer sur "Nouveau candidat"
3. Remplir le formulaire avec une photo
4. Cliquer sur "Enregistrer"
5. **Vérifier**:
   - Message de succès affiché
   - Candidat créé avec toutes les infos
   - Photo visible dans la liste/grille
   - Fichier présent dans `storage/app/public/candidates/`

### Test 2: Modification d'un candidat avec nouvelle photo

1. Cliquer sur "Modifier" pour un candidat existant
2. Changer la photo
3. Cliquer sur "Enregistrer"
4. **Vérifier**:
   - Message de succès affiché
   - Nouvelle photo visible
   - Ancienne photo supprimée de `storage/app/public/candidates/`
   - Nouveau fichier présent dans le dossier

### Test 3: Vérification dans la base de données

```sql
-- Vérifier que le champ photo est bien rempli
SELECT id, first_name, last_name, photo FROM candidates WHERE photo IS NOT NULL ORDER BY created_at DESC LIMIT 5;
```

### Test 4: Vérification de l'affichage

1. Vérifier que les photos s'affichent correctement dans:
   - Vue liste des candidats
   - Vue grille (cartes) des candidats
   - Modal de détails
   - Page de résultats

## Diagnostic en cas de problème

### Si la photo ne s'enregistre toujours pas:

1. **Vérifier les logs Laravel**:
   ```bash
   tail -f storage/logs/laravel.log
   ```

2. **Vérifier les logs du serveur web**:
   ```bash
   # Apache
   tail -f /var/log/apache2/error.log
   
   # Nginx
   tail -f /var/log/nginx/error.log
   ```

3. **Vérifier la console navigateur**:
   - F12 > Console: erreurs JavaScript?
   - F12 > Network: la requête POST contient bien le fichier?

4. **Vérifier que FormData contient la photo**:
   Ajouter temporairement dans le code (ligne 991):
   ```javascript
   // Debug: afficher le contenu du FormData
   for (let [key, value] of formData.entries()) {
       console.log(key, value);
   }
   ```

### Si erreur de permissions:

```bash
# Donner les bonnes permissions récursivement
chmod -R 775 storage/app/public
chown -R www-data:www-data storage/app/public

# Vérifier le propriétaire du processus PHP
ps aux | grep php-fpm
# ou
ps aux | grep apache
```

### Si erreur de taille de fichier:

Vérifier `php.ini`:
```ini
upload_max_filesize = 10M
post_max_size = 10M
```

Redémarrer le serveur après modification:
```bash
# Apache
sudo systemctl restart apache2

# Nginx + PHP-FPM
sudo systemctl restart php8.2-fpm nginx
```

## Checklist de validation finale

- [x] Code modifié: FormData utilise toujours POST
- [x] Code modifié: _method=PUT ajouté pour les updates
- [ ] Code déployé en production
- [ ] Permissions vérifiées (775 pour storage/app/public/candidates)
- [ ] Symlink vérifié (public/storage -> storage/app/public)
- [ ] Test création avec photo: ✓
- [ ] Test modification avec photo: ✓
- [ ] Photos visibles dans l'interface: ✓
- [ ] Fichiers présents dans le dossier: ✓

## Notes Techniques

### Pourquoi ça marchait en local mais pas en prod?

1. **Configuration PHP différente**: En local, certaines versions de PHP/serveurs sont plus permissives avec PUT + fichiers
2. **FormData + PUT**: Le standard HTTP ne définit pas clairement l'envoi de fichiers avec PUT, donc le comportement varie
3. **Laravel + Method Spoofing**: Laravel gère parfaitement `_method=PUT` avec POST, c'est la méthode recommandée

### Pourquoi POST + _method=PUT?

- `FormData` fonctionne parfaitement avec POST
- Laravel détecte automatiquement `_method` et route vers la bonne méthode
- C'est la méthode standard pour les formulaires multipart/form-data
- Compatible avec tous les serveurs web

## Support

Si le problème persiste après ces vérifications:
1. Vérifier que la route API accepte bien POST (routes/web.php ligne ~228)
2. Vérifier que le contrôleur n'a pas de middleware bloquant
3. Contacter le support LWS si problème de permissions persistant

