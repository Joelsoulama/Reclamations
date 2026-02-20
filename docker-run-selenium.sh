#!/bin/bash

echo "🧪 Exécution des tests Selenium..."

docker compose exec selenium-tests python /app/tests_selenium/run_all_tests.py

echo ""
echo "✅ Tests Selenium terminés!"
