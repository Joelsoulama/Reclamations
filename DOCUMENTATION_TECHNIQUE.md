# 📘 Documentation Technique

## 🏗️ Architecture

### Stack Technique
- **Backend** : Laravel 12.46.0
- **PHP** : 8.4.1
- **Base de données** : SQLite
- **Frontend** : Blade + Tailwind CSS
- **Conteneurisation** : Docker + Docker Compose

---

## 📊 Modèle de Données

### Entités Principales

```
User (Personne)
├── role: etudiant|enseignant|scolarite|directeur_academique
├── filiere_id (pour étudiants)
└── niveau (pour étudiants)

Demande
├── etudiant_id → User
├── matiere_id → Matiere
├── enseignant_id → User (nullable)
├── statut: recevable|non_recevable|en_cours|validee|rejetee
└── note_concernee

Historique
├── demande_id → Demande
├── user_id → User
├── ancien_statut
├── nouveau_statut
└── commentaire

Note
├── etudiant_id → User
├── matiere_id → Matiere
└── valeur

Matiere
├── filiere_id → Filiere
└── enseignants (many-to-many)

Filiere
├── nom
└── code
```

---

## 🔄 Workflow des Demandes

```
1. Étudiant crée demande → RECEVABLE
2. Scolarité valide → EN_COURS ou NON_RECEVABLE
3. DA assigne enseignant → EN_COURS (avec enseignant_id)
4. Enseignant traite → VALIDEE ou REJETEE
5. DA transmet à scolarité
6. Scolarité corrige note (si VALIDEE)
```

---

## 🔐 Sécurité

### Middleware
- **EnsureUserHasRole** : Contrôle d'accès par rôle
- **auth** : Authentification requise

### Policies
- **DemandePolicy** : Autorisations granulaires
  - `view()` : Voir une demande
  - `create()` : Créer une demande
  - `updateStatut()` : Modifier le statut
  - `assignEnseignant()` : Assigner un enseignant
  - `corrigerNote()` : Corriger une note

### Form Requests
- **StoreDemandeRequest** : Validation création
- **UpdateStatutRequest** : Validation changement statut
- **AssignEnseignantRequest** : Validation assignation

---

## 🧪 Tests

### Tests Laravel (35+ tests)

#### Tests Unitaires
- Relations entre modèles
- Méthodes de rôle
- Casting des enums

#### Tests Feature
- CRUD des demandes
- Autorisations par rôle
- Validation des formulaires
- Workflow complet
- Policies

### Tests Selenium (15 tests)
- Tests fonctionnels (authentification, workflow)
- Tests de charge (10 et 100 utilisateurs)
- Tests de performance
- Tests smoke

### Factories
- UserFactory
- FiliereFactory
- MatiereFactory
- NoteFactory
- DemandeFactory (avec states)
- HistoriqueFactory

---

## 🐳 Docker

### Services
- **app** : Application Laravel (Nginx + PHP-FPM)
- **selenium-tests** : Tests Selenium Python

### Volumes
- Code source monté en volume
- Base de données SQLite persistante

### Ports
- **8080** : Application web

---

## 📁 Structure du Code

```
app/
├── Enums/
│   └── StatutDemande.php
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   └── DemandeController.php
│   ├── Middleware/
│   │   └── EnsureUserHasRole.php
│   └── Requests/
│       ├── StoreDemandeRequest.php
│       ├── UpdateStatutRequest.php
│       └── AssignEnseignantRequest.php
├── Models/
│   ├── User.php
│   ├── Demande.php
│   ├── Note.php
│   ├── Matiere.php
│   ├── Filiere.php
│   └── Historique.php
└── Policies/
    └── DemandePolicy.php
```

---

## 🔧 Configuration

### Base de Données
- **Driver** : SQLite
- **Fichier** : `database/database.sqlite`
- **Migrations** : 8 fichiers
- **Seeders** : Données de test complètes

### Authentification
- **Sessions** : Base de données
- **Guards** : web (default)
- **Providers** : users (Eloquent)

---

## 📊 Métriques de Qualité

- **Couverture de code** : ~80%
- **Tests** : 50+ (PHPUnit + Selenium)
- **Factories** : 6/6
- **Policies** : 1
- **Middleware** : 1
- **Form Requests** : 3

---

## 🚀 Déploiement

### Prérequis
- Docker & Docker Compose
- Ports 8080 disponible

### Installation

```bash
# Cloner le projet
git clone <repo>

# Démarrer
./docker-start.sh

# Accéder
http://localhost:8080
```

---

## 🛠️ Maintenance

### Commandes Utiles

```bash
# Logs
docker compose logs -f app

# Shell
docker compose exec app bash

# Migrations
docker compose exec app php artisan migrate:fresh --seed

# Cache
docker compose exec app php artisan cache:clear
docker compose exec app php artisan config:clear

# Tests
./docker-run-phpunit.sh
./docker-run-all-tests.sh
```

---

## 📚 Ressources

- [Laravel Documentation](https://laravel.com/docs)
- [PHPUnit Documentation](https://phpunit.de/)
- [Selenium Documentation](https://www.selenium.dev/)
- [Docker Documentation](https://docs.docker.com/)

---

**Version** : 1.0  
**Dernière mise à jour** : Février 2026
