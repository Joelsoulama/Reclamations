#!/usr/bin/env zsh

# Script de démarrage pour l'application Réclamations Docker
# Quick start script for Reclamations Docker application

set -e

# Couleurs pour l'affichage
autoload -U colors && colors
GREEN="%{$fg[green]%}"
BLUE="%{$fg[blue]%}"
YELLOW="%{$fg[yellow]%}"
RED="%{$fg[red]%}"
RESET="%{$reset_color%}"

echo "${BLUE}🐳 Démarrage de l'application Réclamations avec Docker...${RESET}"
echo "${BLUE}🐳 Starting Reclamations application with Docker...${RESET}"
echo ""

# Vérifier que Docker est installé
if ! command -v docker &> /dev/null; then
    echo "${RED}❌ Docker n'est pas installé. Veuillez installer Docker.${RESET}"
    echo "${RED}❌ Docker is not installed. Please install Docker.${RESET}"
    exit 1
fi

# Vérifier que Docker Compose est installé
if ! command -v docker-compose &> /dev/null && ! docker compose version &> /dev/null; then
    echo "${RED}❌ Docker Compose n'est pas installé. Veuillez installer Docker Compose.${RESET}"
    echo "${RED}❌ Docker Compose is not installed. Please install Docker Compose.${RESET}"
    exit 1
fi

# Déterminer la commande docker-compose à utiliser
if docker compose version &> /dev/null; then
    DOCKER_COMPOSE=(docker compose)
elif command -v docker-compose &> /dev/null; then
    DOCKER_COMPOSE=(docker-compose)
else
    echo "${RED}❌ Ni 'docker compose' ni 'docker-compose' n'ont été trouvés.${RESET}"
    exit 1
fi

echo "${YELLOW}📦 Construction de l'image Docker...${RESET}"
echo "${YELLOW}📦 Building Docker image...${RESET}"
"${DOCKER_COMPOSE[@]}" build

echo ""
echo "${YELLOW}🚀 Lancement des conteneurs...${RESET}"
echo "${YELLOW}🚀 Starting containers...${RESET}"
"${DOCKER_COMPOSE[@]}" up -d

echo ""
echo "${YELLOW}⏳ Attente du démarrage de l'application (30 secondes)...${RESET}"
echo "${YELLOW}⏳ Waiting for application to start (30 seconds)...${RESET}"
sleep 30

echo ""
echo "${GREEN}✅ Application démarrée avec succès!${RESET}"
echo "${GREEN}✅ Application started successfully!${RESET}"
echo ""
echo "${BLUE}📍 L'application est accessible sur: http://localhost:8080${RESET}"
echo "${BLUE}📍 Application is available at: http://localhost:8080${RESET}"
echo ""
echo "${BLUE}📊 Commandes utiles / Useful commands:${RESET}"
echo "  ${GREEN}•${RESET} Voir les logs / View logs:           ${YELLOW}$DOCKER_COMPOSE logs -f${RESET}"
echo "  ${GREEN}•${RESET} Arrêter / Stop:                      ${YELLOW}./docker-stop.sh${RESET}"
echo "  ${GREEN}•${RESET} Redémarrer / Restart:                ${YELLOW}$DOCKER_COMPOSE restart${RESET}"
echo "  ${GREEN}•${RESET} Accéder au shell / Access shell:     ${YELLOW}$DOCKER_COMPOSE exec app sh${RESET}"
echo ""
echo "${BLUE}📖 Pour plus d'informations, consultez DOCKER_README.md${RESET}"
echo "${BLUE}📖 For more information, see DOCKER_README.md${RESET}"
