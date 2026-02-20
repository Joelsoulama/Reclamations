#!/bin/bash

echo "🚀 Exécution de TOUS les tests (PHPUnit + Selenium)..."
echo ""

echo "1️⃣ Tests PHPUnit Laravel..."
docker compose exec app ./vendor/bin/phpunit --testdox
PHPUNIT_EXIT=$?

echo ""
echo "2️⃣ Tests Selenium Python..."
docker compose exec selenium-tests python /app/tests_selenium/run_all_tests.py
SELENIUM_EXIT=$?

echo ""
echo "📊 Résumé:"
if [ $PHPUNIT_EXIT -eq 0 ]; then
    echo "✅ Tests PHPUnit: RÉUSSIS"
else
    echo "❌ Tests PHPUnit: ÉCHOUÉS"
fi

if [ $SELENIUM_EXIT -eq 0 ]; then
    echo "✅ Tests Selenium: RÉUSSIS"
else
    echo "❌ Tests Selenium: ÉCHOUÉS"
fi

if [ $PHPUNIT_EXIT -eq 0 ] && [ $SELENIUM_EXIT -eq 0 ]; then
    echo ""
    echo "🎉 Tous les tests sont passés avec succès!"
    exit 0
else
    echo ""
    echo "⚠️  Certains tests ont échoué"
    exit 1
fi
