# Documentation Technique - Plateforme de Réclamations IBAM

## 🏗️ Architecture Générale

### Framework Principal
- **Laravel 12.46.0** - Framework PHP moderne pour le développement web
- **PHP 8.4.1** - Langage de programmation backend

### Base de Données
- **SQLite** - Base de données légère intégrée
- **Eloquent ORM** - Mapping objet-relationnel de Laravel
- **Migrations Laravel** - Gestion des versions de la base de données

## 🎨 Frontend & Interface Utilisateur

### Technologies CSS
- **Tailwind CSS** - Framework CSS utilitaire via CDN
- **Font Awesome 6.0.0** - Bibliothèque d'icônes
- **Responsive Design** - Interface adaptative multi-écrans

### JavaScript
- **Vanilla JavaScript** - Interactions côté client (toggles, formulaires)
- **Blade Templates** - Moteur de templates Laravel

## 🔐 Authentification & Sécurité

### Système d'Authentification
- **Authentification Laravel native** - Système custom sans packages tiers
- **Sessions Laravel** - Gestion des sessions utilisateur
- **CSRF Protection** - Protection contre les attaques CSRF
- **Middleware Auth** - Protection des routes

### Gestion des Rôles
- **Enum-based Roles** - Rôles définis via énumérations PHP
- **Role-based Access Control** - Contrôle d'accès basé sur les rôles

## 📊 Modèle de Données

### Entités Principales
```
- User (Personne - classe mère)
- Demande (Réclamations)
- Note (Notes étudiants)
- Matiere (Matières enseignées)
- Filiere (Filières d'études)
- Historique (Traçabilité)
```

### Relations
- **One-to-Many** : User → Demandes, Filiere → Matieres
- **Many-to-Many** : User (Enseignants) ↔ Matieres
- **Polymorphic** : Historique pour traçabilité

## 🔄 Architecture MVC

### Contrôleurs
- **AuthController** - Authentification custom
- **DashboardController** - Tableaux de bord par rôle
- **DemandeController** - Gestion des réclamations

### Modèles Eloquent
- **Relations définies** - Associations entre entités
- **Mutators/Accessors** - Transformation des données
- **Enum Casting** - Conversion automatique des statuts

### Vues Blade
- **Layouts modulaires** - Template principal réutilisable
- **Components** - Éléments d'interface réutilisables
- **Conditional Rendering** - Affichage conditionnel par rôle

## 🛠️ Outils de Développement

### Gestionnaire de Dépendances
- **Composer** - Gestionnaire de packages PHP
- **NPM** - Gestionnaire de packages JavaScript (Vite)

### Build Tools
- **Vite** - Bundler moderne pour assets
- **Laravel Mix** - Compilation des assets

### Serveur de Développement
- **Artisan Serve** - Serveur de développement intégré Laravel

## 📁 Structure du Projet

```
recla/
├── app/
│   ├── Enums/           # Énumérations (StatutDemande)
│   ├── Http/Controllers/ # Contrôleurs MVC
│   ├── Models/          # Modèles Eloquent
│   └── ...
├── database/
│   ├── migrations/      # Migrations de base de données
│   └── seeders/         # Données de test
├── resources/
│   └── views/           # Templates Blade
├── routes/
│   └── web.php          # Routes de l'application
└── public/              # Assets publics
```

## 🔧 Fonctionnalités Techniques

### Workflow Engine
- **State Machine** - Gestion des statuts via enum
- **Event Tracking** - Historisation automatique
- **Role-based Actions** - Actions conditionnelles par rôle

### Validation & Sécurité
- **Form Validation** - Validation côté serveur Laravel
- **Input Sanitization** - Nettoyage automatique des données
- **SQL Injection Protection** - Protection via Eloquent ORM

### Performance
- **Eager Loading** - Chargement optimisé des relations
- **Query Optimization** - Requêtes optimisées
- **Caching** - Cache Laravel intégré

## 🚀 Déploiement

### Prérequis Serveur
- **PHP 8.4+** avec extensions : PDO, SQLite, OpenSSL
- **Composer** pour les dépendances
- **Serveur Web** (Apache/Nginx) ou Artisan serve

### Configuration
- **Fichier .env** - Variables d'environnement
- **Clé d'application** - Génération automatique Laravel
- **Base de données** - SQLite (fichier local)

## 📋 Commandes Utiles

```bash
# Installation
composer install
php artisan key:generate

# Base de données
php artisan migrate:fresh --seed

# Serveur de développement
php artisan serve

# Cache
php artisan config:cache
php artisan route:cache
```

## 🎯 Avantages Techniques

### Maintenabilité
- **Code structuré** - Architecture MVC claire
- **Conventions Laravel** - Standards de développement
- **Documentation intégrée** - Commentaires et nommage explicite

### Évolutivité
- **Modularité** - Composants indépendants
- **Extensibilité** - Ajout facile de nouvelles fonctionnalités
- **Migration facile** - Vers d'autres bases de données

### Sécurité
- **Framework mature** - Laravel avec sécurité intégrée
- **Bonnes pratiques** - Respect des standards de sécurité web
- **Validation robuste** - Contrôles multiples des données

---

*Documentation générée pour la plateforme de réclamations IBAM - Version 1.0*