#!/usr/bin/env zsh

# Script de nettoyage complet Docker
# Complete Docker cleanup script

set -e

# Couleurs pour l'affichage
autoload -U colors && colors
GREEN="%{$fg[green]%}"
BLUE="%{$fg[blue]%}"
YELLOW="%{$fg[yellow]%}"
RED="%{$fg[red]%}"
MAGENTA="%{$fg[magenta]%}"
RESET="%{$reset_color%}"

echo "${MAGENTA}🧹 Nettoyage complet de Docker...${RESET}"
echo "${MAGENTA}🧹 Complete Docker cleanup...${RESET}"
echo ""

# Déterminer la commande docker-compose à utiliser
if docker compose version &> /dev/null; then
    DOCKER_COMPOSE=(docker compose)
elif command -v docker-compose &> /dev/null; then
    DOCKER_COMPOSE=(docker-compose)
else
    echo "${RED}❌ Ni 'docker compose' ni 'docker-compose' n'ont été trouvés.${RESET}"
    exit 1
fi

# Demander confirmation
echo "${RED}⚠️  ATTENTION / WARNING:${RESET}"
echo "${YELLOW}Cette opération va supprimer:${RESET}"
echo "${YELLOW}This operation will remove:${RESET}"
echo "  ${RED}•${RESET} Tous les conteneurs de ce projet / All containers from this project"
echo "  ${RED}•${RESET} Les volumes Docker (base de données) / Docker volumes (database)"
echo "  ${RED}•${RESET} Les réseaux Docker / Docker networks"
echo "  ${RED}•${RESET} Les images Docker / Docker images"
echo ""
echo -n "${YELLOW}Voulez-vous continuer? (oui/non) / Continue? (yes/no): ${RESET}"
read -r response

if [[ ! "$response" =~ ^([oO][uU][iI]|[yY][eE][sS]|[yY])$ ]]; then
    echo "${BLUE}❌ Opération annulée.${RESET}"
    echo "${BLUE}❌ Operation cancelled.${RESET}"
    exit 0
fi

echo ""
echo "${YELLOW}🔄 Arrêt et suppression des conteneurs...${RESET}"
echo "${YELLOW}🔄 Stopping and removing containers...${RESET}"
"${DOCKER_COMPOSE[@]}" down -v

echo ""
echo "${YELLOW}🗑️  Suppression des images Docker du projet...${RESET}"
echo "${YELLOW}🗑️  Removing project Docker images...${RESET}"
"${DOCKER_COMPOSE[@]}" down --rmi all

echo ""
echo "${YELLOW}🧹 Nettoyage des ressources Docker inutilisées...${RESET}"
echo "${YELLOW}🧹 Cleaning unused Docker resources...${RESET}"

# Supprimer les conteneurs arrêtés
echo "${BLUE}  → Suppression des conteneurs arrêtés...${RESET}"
docker container prune -f

# Supprimer les images non utilisées
echo "${BLUE}  → Suppression des images non utilisées...${RESET}"
docker image prune -f

# Supprimer les volumes non utilisés
echo "${BLUE}  → Suppression des volumes non utilisés...${RESET}"
docker volume prune -f

# Supprimer les réseaux non utilisés
echo "${BLUE}  → Suppression des réseaux non utilisés...${RESET}"
docker network prune -f

echo ""
echo "${GREEN}✅ Nettoyage complet terminé!${RESET}"
echo "${GREEN}✅ Complete cleanup finished!${RESET}"
echo ""
echo "${BLUE}📊 Espace disque libéré / Disk space freed:${RESET}"
docker system df

echo ""
echo "${BLUE}💡 Pour redémarrer l'application / To restart:${RESET}"
echo "   ${YELLOW}./docker-start.sh${RESET}"
