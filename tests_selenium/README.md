# Tests Selenium - Plateforme de Réclamations IBAM

## 📋 Vue d'ensemble

Cette suite de tests Selenium couvre tous les exercices du TP 2 - Test de la plateforme « demande de réclamation ».

## 🗂️ Structure des tests

```
tests_selenium/
├── config.py                          # Configuration de base
├── run_all_tests.py                   # Script pour exécuter tous les tests
├── functional/                        # Tests fonctionnels (Exercice 1)
│   ├── test_auth_success.py          # Authentification réussie
│   └── test_auth_failure.py          # Authentification échouée
├── load/                              # Tests de charge (Exercice 2)
│   └── test_load_auth.py             # Test avec 10 et 100 utilisateurs
├── performance/                       # Tests de performance (Exercice 3)
│   └── test_performance_auth.py      # Mesure des temps de réponse
├── unit/                              # Tests unitaires (Exercice 6)
│   └── test_page_title.py            # Vérification des titres
└── smoke/                             # Tests smoke
    └── test_smoke.py                 # Tests de vérification rapide
```

## 🚀 Installation

### Prérequis
- Python 3.8+
- Google Chrome installé
- Application Laravel démarrée sur http://localhost:8080

### Installation des dépendances

```bash
# Installer les dépendances Python
pip install -r requirements.txt
```

## 🧪 Exécution des tests

### Démarrer l'application

```bash
# Avec Docker
./docker-start.sh

# Ou avec PHP Artisan
php artisan serve --port=8080
```

### Exécuter tous les tests

```bash
cd tests_selenium
python run_all_tests.py
```

### Exécuter des tests spécifiques

#### Exercice 1 : Tests fonctionnels

```bash
# Test d'authentification réussie
python functional/test_auth_success.py

# Test d'authentification échouée
python functional/test_auth_failure.py
```

#### Exercice 2 : Tests de charge

```bash
# Test avec 10 et 100 utilisateurs en parallèle
python load/test_load_auth.py
```

Les résultats sont enregistrés dans :
- `load_test_10_users.csv`
- `load_test_100_users.csv`

#### Exercice 3 : Tests de performance

```bash
# Test de performance avec mesure des temps
python performance/test_performance_auth.py
```

Les résultats sont enregistrés dans :
- `performance_test_10_users.csv`
- `performance_test_100_users.csv`

#### Exercice 6 : Tests unitaires

```bash
# Test de vérification des titres de page
python unit/test_page_title.py
```

#### Tests Smoke

```bash
# Tests de vérification rapide
python smoke/test_smoke.py
```

## 📊 Résultats des tests

### Fichiers CSV générés

Les tests de charge et de performance génèrent des fichiers CSV avec les métriques suivantes :

**Tests de charge** (`load_test_*.csv`) :
- `user_id` : Identifiant de l'utilisateur
- `email` : Email utilisé
- `start_time` : Heure de début
- `end_time` : Heure de fin
- `duration_seconds` : Durée en secondes
- `status` : SUCCESS ou FAILED
- `error_message` : Message d'erreur si échec

**Tests de performance** (`performance_test_*.csv`) :
- `user_id` : Identifiant de l'utilisateur
- `email` : Email utilisé
- `timestamp` : Horodatage
- `page_load_time` : Temps de chargement de la page
- `form_fill_time` : Temps de remplissage du formulaire
- `submit_time` : Temps de soumission
- `redirect_time` : Temps de redirection
- `total_time` : Temps total
- `status` : SUCCESS ou FAILED
- `error_message` : Message d'erreur si échec

## 🔍 Description des tests

### Exercice 1 : Tests fonctionnels

#### 1.1 Authentification réussie
- Accès à la page de connexion
- Vérification du formulaire
- Saisie des identifiants valides
- Vérification de la redirection vers le dashboard
- Test de déconnexion

#### 1.2 Authentification échouée
- Test avec identifiants invalides (1ère tentative)
- Vérification du message d'erreur
- Test de multiples tentatives échouées (3 tentatives)
- Vérification que l'utilisateur reste sur la page de connexion

### Exercice 2 : Tests de charge

- Test avec 10 utilisateurs en parallèle
- Test avec 100 utilisateurs en parallèle
- Enregistrement des résultats dans des fichiers CSV
- Calcul des statistiques (taux de réussite, durée moyenne, etc.)

### Exercice 3 : Tests de performance

- Mesure du temps de chargement de la page
- Mesure du temps de remplissage du formulaire
- Mesure du temps de soumission
- Mesure du temps de redirection
- Test avec 10 et 100 utilisateurs en parallèle
- Enregistrement des métriques dans des fichiers CSV

### Exercice 6 : Tests unitaires

- Vérification du titre de la page de connexion
- Vérification des éléments du formulaire
- Vérification du titre de la page dashboard
- Vérification de la présence des éléments après connexion

### Tests Smoke

Tests de vérification rapide des fonctionnalités critiques :
1. Application accessible
2. Formulaire de connexion présent
3. Connexion fonctionnelle
4. Déconnexion fonctionnelle
5. Rejet des identifiants invalides

## 👥 Comptes de test

Les comptes suivants sont disponibles pour les tests :

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Étudiant | youssef.alami@student.ibam.ma | password |
| Enseignant | ahmed.benali@ibam.ma | password |
| Scolarité | scolarite@ibam.ma | password |
| Directeur Académique | da@ibam.ma | password |

## 🛠️ Configuration

La configuration des tests se trouve dans `config.py` :

```python
BASE_URL = "http://localhost:8080"  # URL de l'application
```

Pour modifier l'URL de l'application, éditez ce fichier.

## 📝 Notes importantes

1. **Mode headless** : Les tests s'exécutent en mode headless (sans interface graphique) pour plus de rapidité.

2. **Parallélisation** : Les tests de charge et de performance utilisent ThreadPoolExecutor pour exécuter plusieurs tests en parallèle.

3. **Timeouts** : Les tests utilisent des attentes explicites (WebDriverWait) pour gérer les temps de chargement.

4. **ChromeDriver** : Le driver Chrome est téléchargé automatiquement via webdriver-manager.

## 🐛 Dépannage

### L'application n'est pas accessible
```bash
# Vérifier que l'application est démarrée
curl http://localhost:8080
```

### Erreur de ChromeDriver
```bash
# Réinstaller les dépendances
pip install --upgrade selenium webdriver-manager
```

### Tests trop lents
- Réduire le nombre d'utilisateurs dans les tests de charge
- Augmenter les ressources système
- Vérifier la connexion réseau

## 📈 Interprétation des résultats

### Taux de réussite acceptable
- **Smoke tests** : 100% (critique)
- **Tests fonctionnels** : 100% (critique)
- **Tests unitaires** : 100% (critique)
- **Tests de charge** : > 95% (acceptable)
- **Tests de performance** : > 90% (acceptable)

### Temps de réponse acceptable
- **Chargement de page** : < 2s
- **Soumission de formulaire** : < 1s
- **Redirection** : < 1s
- **Total** : < 5s

## 🎯 Objectifs pédagogiques

Ces tests couvrent :
- ✅ Tests fonctionnels (authentification réussie/échouée)
- ✅ Tests de charge (10 et 100 utilisateurs)
- ✅ Tests de performance (mesure des temps)
- ✅ Tests unitaires (vérification des titres)
- ✅ Tests smoke (vérification rapide)
- ✅ Génération de rapports CSV
- ✅ Exécution parallèle
- ✅ Gestion des erreurs

## 📚 Ressources

- [Documentation Selenium](https://www.selenium.dev/documentation/)
- [Documentation Python](https://docs.python.org/3/)
- [Documentation Laravel](https://laravel.com/docs)

## 👨‍💻 Auteur

Tests créés pour le TP 2 - MIAGE L3
Plateforme de Réclamations IBAM
