#!/bin/bash

# Bulltech MSP Quote System - GitHub Pages Deployment Script
# Questo script prepara e pubblica il sito su GitHub Pages

echo "🚀 Inizializzazione deploy GitHub Pages per Bulltech MSP Quote System..."
echo ""

# Verifica se siamo nella cartella giusta
if [ ! -f ".nojekyll" ]; then
    echo "❌ Errore: Questo script deve essere eseguito dalla cartella gh-pages"
    echo "💡 Uso: cd gh-pages && ./deploy.sh"
    exit 1
fi

# Verifica se git è inizializzato
if [ ! -d ".git" ]; then
    echo "📝 Inizializzazione repository Git locale..."
    git init
    git checkout -b gh-pages
    git add .
    git commit -m "Initial commit - Bulltech MSP Quote System Demo"
else
    echo "📝 Aggiunta modifiche al repository esistente..."
    git add .
    git commit -m "Update - $(date '+%Y-%m-%d %H:%M:%S')"
fi

echo ""
echo "✅ File locali pronti per il deploy!"
echo ""
echo "📋 Prossimi passi per pubblicare su GitHub Pages:"
echo ""
echo "1. 🔗 Crea un nuovo repository pubblico su GitHub (o usa uno esistente)"
echo "2. 📤 Aggiungi il repository remoto:"
echo "   git remote add origin https://github.com/TUO_USERNAME/NOME_REPOSITORY.git"
echo "3. 📤 Push del branch gh-pages:"
echo "   git push -u origin gh-pages"
echo ""
echo "🌐 Una volta completato, il sito sarà disponibile su:"
echo "   https://TUO_USERNAME.github.io/NOME_REPOSITORY/"
echo ""
echo "📚 Leggi il README.md per ulteriori informazioni sulla configurazione"
echo ""
echo "🎉 Deploy completato con successo!"