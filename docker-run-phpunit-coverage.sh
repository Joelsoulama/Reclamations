#!/bin/bash

echo "📊 Exécution des tests PHPUnit avec couverture de code..."

docker compose exec app php vendor/bin/phpunit --coverage-text --coverage-html coverage

echo ""
echo "✅ Tests avec couverture terminés!"
echo "📁 Rapport HTML : coverage/index.html"
