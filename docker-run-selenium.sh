#!/bin/bash

echo "🧪 Exécution des tests Selenium"
echo "================================"
echo ""

# Vérifier que l'application est démarrée
if ! docker compose ps | grep -q "reclamations_app.*Up"; then
    echo "❌ L'application n'est pas démarrée"
    echo "Démarrez-la avec: ./docker-start.sh"
    exit 1
fi

# Exécuter les tests
docker compose exec selenium-tests python tests_selenium/run_all_tests.py

echo ""
echo "✅ Tests terminés"
