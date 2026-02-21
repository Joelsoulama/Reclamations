#!/bin/bash

echo "🔥 Tests Smoke - Vérification rapide"
echo "====================================="
echo ""

docker compose exec selenium-tests python tests_selenium/smoke/test_smoke.py
