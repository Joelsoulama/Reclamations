#!/usr/bin/env zsh

# Script d'arrêt pour l'application Réclamations Docker
# Stop script for Reclamations Docker application

set -e

# Couleurs pour l'affichage
autoload -U colors && colors
GREEN="%{$fg[green]%}"
BLUE="%{$fg[blue]%}"
YELLOW="%{$fg[yellow]%}"
RED="%{$fg[red]%}"
RESET="%{$reset_color%}"

echo "${BLUE}🛑 Arrêt de l'application Réclamations...${RESET}"
echo "${BLUE}🛑 Stopping Reclamations application...${RESET}"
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

# Vérifier si des conteneurs sont en cours d'exécution
if ! "${DOCKER_COMPOSE[@]}" ps --quiet 2>/dev/null | grep -q .; then
    echo "${YELLOW}⚠️  Aucun conteneur en cours d'exécution.${RESET}"
    echo "${YELLOW}⚠️  No running containers.${RESET}"
    exit 0
fi

echo "${YELLOW}🔄 Arrêt des conteneurs...${RESET}"
echo "${YELLOW}🔄 Stopping containers...${RESET}"
"${DOCKER_COMPOSE[@]}" down

echo ""
echo "${GREEN}✅ Application arrêtée avec succès!${RESET}"
echo "${GREEN}✅ Application stopped successfully!${RESET}"
echo ""
echo "${BLUE}💡 Pour redémarrer l'application / To restart:${RESET}"
echo "   ${YELLOW}./docker-start.sh${RESET}"
echo ""
echo "${BLUE}💡 Pour supprimer tous les conteneurs / To remove all containers:${RESET}"
echo "   ${YELLOW}./docker-cleanup.sh${RESET}"
