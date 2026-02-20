#!/bin/bash

echo "🧪 Exécution des tests PHPUnit Laravel..."

docker compose exec app ./vendor/bin/phpunit --testdox

echo ""
echo "✅ Tests terminés!"
