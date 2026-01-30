# 🐳 Scripts Docker - Réclamations

Scripts Zsh pour gérer les conteneurs Docker de l'application.

## 🚀 Utilisation

### Démarrer l'application
```zsh
./docker-start.sh
```
→ Build + Lance les conteneurs  
→ Accessible sur http://localhost:8080

### Arrêter l'application
```zsh
./docker-stop.sh
```
→ Arrête les conteneurs (conserve les données)

### Nettoyage complet
```zsh
./docker-cleanup.sh
```
→ Supprime tout (conteneurs, volumes, images)  
→ Demande confirmation avant suppression

## 📋 Prérequis

- Docker
- Docker Compose
- Zsh (terminal par défaut)

## 🔧 Commandes Docker Compose

```zsh
# Logs
docker-compose logs -f

# Status
docker-compose ps

# Shell
docker-compose exec app sh

# Artisan
docker-compose exec app php artisan migrate
```
