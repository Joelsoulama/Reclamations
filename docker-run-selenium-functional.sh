#!/bin/bash

echo "✅ Tests Fonctionnels"
echo "===================="
echo ""

echo "Test 1: Authentification réussie"
docker compose exec selenium-tests python tests_selenium/functional/test_auth_success.py

echo ""
echo "Test 2: Authentification échouée"
docker compose exec selenium-tests python tests_selenium/functional/test_auth_failure.py
