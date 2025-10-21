#!/bin/bash
# Script de déploiement pour Election CI
# Ce script compile les assets et prépare le projet pour la production

echo "🚀 Déploiement Election CI - Compilation des assets"

# Vérifier que nous sommes dans le bon répertoire
if [ ! -f "package.json" ]; then
    echo "❌ Erreur: package.json non trouvé. Êtes-vous dans le bon répertoire ?"
    exit 1
fi

# Installer les dépendances si nécessaire
if [ ! -d "node_modules" ]; then
    echo "📦 Installation des dépendances npm..."
    npm install
fi

# Compiler les assets pour la production
echo "🎨 Compilation des assets Tailwind CSS..."
npm run build

# Vérifier que la compilation a réussi
if [ ! -f "public/build/.vite/manifest.json" ]; then
    echo "❌ Erreur: La compilation des assets a échoué"
    exit 1
fi

echo "✅ Assets compilés avec succès !"
echo "📁 Fichiers générés:"
echo "   - CSS: public/build/assets/app-*.css"
echo "   - JS: public/build/assets/js-*.js"
echo "   - Manifest: public/build/.vite/manifest.json"

# Afficher la taille des fichiers
echo "📊 Taille des fichiers:"
ls -lh public/build/assets/
echo ""
echo "🎉 Déploiement prêt ! Vous pouvez maintenant:"
echo "   1. Pousser le code sur votre serveur de production"
echo "   2. Les assets seront automatiquement chargés depuis public/build/"
echo "   3. Plus de dépendance au CDN Tailwind CSS !"
echo ""
echo "💡 Pour le développement local, utilisez: npm run dev"
