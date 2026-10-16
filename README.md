# Sabanix

Application web PHP conteneurisée avec Docker et déployée sur AWS EC2.

## Description

Décrivez ici en 2 ou 3 phrases ce que fait l'application et ses pages principales
(page d'accueil, formulaire, etc.).

## Technologies

- PHP 8.2 + Apache
- Docker
- AWS EC2

## Lancer en local avec Docker

```bash
docker build -t USERNAME/sabanix:v1 .
docker run -d -p 8080:80 USERNAME/sabanix:v1
```

Puis ouvrir http://localhost:8080

## Lancer depuis Docker Hub

```bash
docker pull USERNAME/sabanix:v1
docker run -d -p 80:80 --restart unless-stopped USERNAME/sabanix:v1
```

## Liens

- Image Docker Hub : https://hub.docker.com/r/USERNAME/sabanix
- Application déployée : http://IP_PUBLIQUE

## Équipe

- Membre 1
- Membre 2
- Soro Desire : tests et deploiement
