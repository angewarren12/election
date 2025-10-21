# 🚀 Election CI - Guide de Déploiement

## 📋 Prérequis

- Node.js 18+ installé
- npm installé
- Git configuré

## 🎨 Configuration Tailwind CSS

### Développement Local
```bash
# Installer les dépendances
npm install

# Lancer le serveur de développement
npm run dev
```

### Production
```bash
# Compiler les assets pour la production
npm run build

# Les fichiers compilés seront dans public/build/
# - CSS: public/build/assets/app-*.css
# - JS: public/build/assets/js-*.js
# - Manifest: public/build/.vite/manifest.json
```

## 🔧 Configuration des Environnements

### Local (.env)
```env
APP_ENV=local
```

### Production (.env)
```env
APP_ENV=production
```

## 📁 Structure des Assets

```
public/build/
├── .vite/
│   └── manifest.json          # Manifest des assets compilés
└── assets/
    ├── app-*.css              # CSS compilé avec Tailwind
    └── js-*.js                # JavaScript compilé
```

## 🚀 Processus de Déploiement

1. **Compilation locale** :
   ```bash
   npm run build
   ```

2. **Vérification** :
   - Vérifiez que `public/build/.vite/manifest.json` existe
   - Vérifiez que les fichiers CSS et JS sont générés

3. **Déploiement** :
   - Poussez tout le code sur votre serveur
   - Les assets compilés seront automatiquement chargés

4. **Production** :
   - Le layout détecte automatiquement l'environnement
   - En production : utilise les assets compilés
   - En local : utilise Vite pour le développement

## 🎯 Avantages de cette Configuration

- ✅ **Pas de CDN** : Plus de dépendance externe
- ✅ **Performance** : Assets optimisés et minifiés
- ✅ **Sécurité** : Pas de requêtes externes
- ✅ **Fiabilité** : Fonctionne même sans internet
- ✅ **Contrôle** : Version exacte des styles

## 🔍 Dépannage

### Problème : Styles non chargés
- Vérifiez que `public/build/.vite/manifest.json` existe
- Vérifiez que les fichiers CSS sont dans `public/build/assets/`
- Vérifiez que `APP_ENV=production` dans votre .env

### Problème : JavaScript non chargé
- Vérifiez que le fichier JS est dans `public/build/assets/`
- Vérifiez les erreurs dans la console du navigateur

### Problème : Compilation échoue
- Vérifiez que Node.js 18+ est installé
- Supprimez `node_modules` et relancez `npm install`
- Vérifiez les erreurs dans le terminal

## 📊 Taille des Assets

- **CSS** : ~86 KB (12.4 KB gzippé)
- **JS** : ~39 KB (15.8 KB gzippé)
- **Total** : ~125 KB (28.2 KB gzippé)

## 🎨 Personnalisation

Pour modifier les styles Tailwind, éditez :
- `tailwind.config.js` : Configuration Tailwind
- `resources/css/app.css` : Styles personnalisés
- `postcss.config.js` : Configuration PostCSS

Puis relancez `npm run build` pour recompiler.

---

**🎉 Votre application Election CI est maintenant prête pour la production !**



