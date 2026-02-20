# 🧪 Guide des Tests

## 🚀 Lancement Rapide

### Tests Laravel (PHPUnit)

```bash
# Tous les tests
./docker-run-phpunit.sh

# Avec couverture de code
./docker-run-phpunit-coverage.sh

# Directement avec Docker
docker compose exec app ./vendor/bin/phpunit --testdox
```

### Tests Selenium (Python)

```bash
# Tous les tests
docker compose exec selenium-tests python /app/tests_selenium/run_all_tests.py

# Tests fonctionnels
docker compose exec selenium-tests python /app/tests_selenium/functional/test_auth_success.py

# Tests de charge
docker compose exec selenium-tests python /app/tests_selenium/load/test_load_auth.py

# Tests de performance
docker compose exec selenium-tests python /app/tests_selenium/performance/test_performance_auth.py
```

### Tous les tests

```bash
./docker-run-all-tests.sh
```

---

## 📊 Tests Disponibles

### Tests Laravel PHPUnit (35+ tests)

#### Tests Unitaires (12 tests)
- **UserTest** : Méthodes de rôle, relations
- **DemandeModelTest** : Relations, casting enum

#### Tests Feature (23 tests)
- **DemandeTest** : CRUD, autorisations
- **AuthorizationTest** : Contrôle d'accès par rôle
- **ValidationTest** : Validation des formulaires
- **WorkflowTest** : Workflow complet
- **PolicyTest** : Tests des policies

### Tests Selenium Python (15 tests)

#### Tests Fonctionnels
- Authentification réussie/échouée
- Workflow création de demande

#### Tests de Charge
- 10 utilisateurs en parallèle
- 100 utilisateurs en parallèle

#### Tests de Performance
- Mesure des temps de réponse
- Génération de rapports CSV

#### Tests Smoke
- Vérification rapide des fonctionnalités critiques

---

## 📈 Résultats

### Tests Laravel
Résultats affichés dans le terminal avec :
- ✅ Tests réussis en vert
- ❌ Tests échoués en rouge
- Temps d'exécution
- Couverture de code (si demandée)

### Tests Selenium
Résultats enregistrés dans :
- `load_test_10_users.csv`
- `load_test_100_users.csv`
- `performance_test_10_users.csv`
- `performance_test_100_users.csv`

---

## 🎓 Comptes de Test

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Étudiant | youssef.alami@student.ibam.ma | password |
| Enseignant | ahmed.benali@ibam.ma | password |
| Scolarité | scolarite@ibam.ma | password |
| Directeur Académique | da@ibam.ma | password |

---

## 🔧 Dépannage

### Tests PHPUnit échouent

```bash
docker compose exec app php artisan migrate:fresh --seed
docker compose exec app php artisan config:clear
```

### Tests Selenium échouent

```bash
# Vérifier que l'application est accessible
curl http://localhost:8080

# Redémarrer les conteneurs
docker compose restart
```

---

## 📊 Métriques de Qualité

| Métrique | Valeur |
|----------|--------|
| Tests PHPUnit | 35+ |
| Tests Selenium | 15 |
| Couverture de code | ~80% |
| Factories | 6/6 |
| Policies | ✅ |
| Middleware | ✅ |
| Form Requests | 3 |

---

## ✅ Checklist

- [ ] Application démarrée (`./docker-start.sh`)
- [ ] URL http://localhost:8080 accessible
- [ ] Conteneurs en cours (`docker compose ps`)
- [ ] Base de données initialisée

---

**🎉 Tous les tests sont prêts à être exécutés !**
