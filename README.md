# 🎓 Plateforme de Réclamations IBAM

Système de gestion des réclamations de notes pour l'Institut IBAM.

## 🚀 Démarrage Rapide

### 1. Démarrer l'application

```bash
./docker-start.sh
```

Accédez à : http://localhost:8080

### 2. Comptes de test

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Étudiant | youssef.alami@student.ibam.ma | password |
| Enseignant | ahmed.benali@ibam.ma | password |
| Scolarité | scolarite@ibam.ma | password |
| Directeur Académique | da@ibam.ma | password |

### 3. Arrêter l'application

```bash
./docker-stop.sh
```

### 4. Nettoyer Docker (si nécessaire)

```bash
./docker-cleanup.sh
```

---

## 🧪 Tests

### Tests Laravel (PHPUnit)

```bash
# Tous les tests
./docker-run-phpunit.sh

# Avec couverture de code
./docker-run-phpunit-coverage.sh
```

### Tests Selenium (Python)

```bash
# Tous les tests Selenium
docker compose exec selenium-tests python /app/tests_selenium/run_all_tests.py

# Tests spécifiques
docker compose exec selenium-tests python /app/tests_selenium/functional/test_auth_success.py
docker compose exec selenium-tests python /app/tests_selenium/load/test_load_auth.py
```

### Tous les tests

```bash
./docker-run-all-tests.sh
```

---

## 📊 Architecture

- **Backend** : Laravel 12 + PHP 8.4
- **Base de données** : SQLite
- **Frontend** : Blade + Tailwind CSS
- **Tests** : PHPUnit + Selenium
- **Conteneurisation** : Docker

---

## 🔧 Commandes Utiles

```bash
# Voir les logs
docker compose logs -f app

# Accéder au conteneur
docker compose exec app bash

# Réinitialiser la base de données
docker compose exec app php artisan migrate:fresh --seed

# Nettoyer le cache
docker compose exec app php artisan cache:clear

# Nettoyage complet Docker
./docker-cleanup.sh
```

---

## 📁 Structure

```
Reclamations/
├── app/                    # Code Laravel
│   ├── Http/
│   │   ├── Controllers/   # Contrôleurs
│   │   ├── Middleware/    # Middleware de rôles
│   │   └── Requests/      # Form Requests
│   ├── Models/            # Modèles Eloquent
│   ├── Policies/          # Policies d'autorisation
│   └── Enums/             # Énumérations
├── database/
│   ├── factories/         # Factories (6)
│   ├── migrations/        # Migrations
│   └── seeders/           # Seeders
├── tests/
│   ├── Unit/              # Tests unitaires (12)
│   └── Feature/           # Tests d'intégration (23)
├── tests_selenium/        # Tests Selenium (15)
│   ├── functional/
│   ├── load/
│   ├── performance/
│   ├── unit/
│   └── smoke/
└── docker/                # Configuration Docker
```

---

## 📈 Métriques

- **Tests PHPUnit** : 35+
- **Tests Selenium** : 15
- **Couverture de code** : ~80%
- **Factories** : 6/6
- **Policies** : ✅
- **Middleware** : ✅
- **Form Requests** : 3

---

## 🎯 Fonctionnalités

### Workflow des Demandes

1. **Étudiant** : Crée une demande de réclamation
2. **Scolarité** : Valide la recevabilité
3. **Directeur Académique** : Assigne à un enseignant
4. **Enseignant** : Traite et valide/rejette
5. **Scolarité** : Corrige la note si validée

### Rôles et Permissions

- **Étudiant** : Créer et consulter ses demandes
- **Enseignant** : Traiter les demandes assignées
- **Scolarité** : Valider recevabilité, corriger notes
- **Directeur Académique** : Assigner enseignants, superviser

---

## 🛠️ Technologies

- Laravel 12.46.0
- PHP 8.4.1
- SQLite
- Tailwind CSS
- Docker & Docker Compose
- PHPUnit 11.5
- Selenium WebDriver

---

## 📚 Documentation

- **GUIDE_TESTS.md** : Guide complet des tests
- **DOCUMENTATION_TECHNIQUE.md** : Documentation technique détaillée

---

## 🐛 Dépannage

### L'application ne démarre pas

```bash
./docker-stop.sh
./docker-start.sh
```

### Tests échouent

```bash
docker compose exec app php artisan migrate:fresh --seed
docker compose exec app php artisan config:clear
```

### Nettoyage complet

```bash
./docker-cleanup.sh
./docker-start.sh
```

---

## 📝 Licence

MIT License - Projet pédagogique IBAM
