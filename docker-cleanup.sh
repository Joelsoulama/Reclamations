#!/bin/bash

echo "🧹 Nettoyage complet Docker..."
echo ""

# Confirmation
read -p "⚠️  Voulez-vous vraiment nettoyer tous les conteneurs Docker ? (o/N) : " confirm
if [[ ! $confirm =~ ^[Oo]$ ]]; then
    echo "❌ Nettoyage annulé"
    exit 0
fi

echo ""
echo "1️⃣ Arrêt de tous les conteneurs du projet..."
docker compose down -v 2>/dev/null || true

echo ""
echo "2️⃣ Suppression des conteneurs arrêtés..."
docker container prune -f

echo ""
echo "3️⃣ Suppression des images non utilisées..."
docker image prune -f

echo ""
echo "4️⃣ Suppression des volumes non utilisés..."
docker volume prune -f

echo ""
echo "5️⃣ Suppression des réseaux non utilisés..."
docker network prune -f

echo ""
echo "6️⃣ Nettoyage du cache de build..."
docker builder prune -f

echo ""
echo "📊 Espace libéré :"
docker system df

echo ""
echo "✅ Nettoyage terminé !"
echo ""
echo "💡 Pour redémarrer l'application : ./docker-start.sh"
