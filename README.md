# Sabanix

Application web PHP conteneurisée avec Docker et déployée sur AWS EC2.

## Description

Sabanix est un site web en PHP qui présente des formations et permet aux visiteurs de s'inscrire, de se connecter, de souscrire à une formation, de consulter leurs souscriptions, de prendre rendez-vous et d'envoyer un message de contact. L'application est empaquetée dans une image Docker publiée sur Docker Hub puis déployée sur une instance AWS EC2.

Remarque : les pages qui utilisent la base de données MySQL (inscription, connexion, souscriptions) nécessitent une base de données, qui n'est pas incluse dans le conteneur. Le schéma est fourni dans `databases/database.sql`.

## Technologies

- PHP 8.2 + Apache
- Docker et Docker Hub
- AWS EC2 (Amazon Linux 2023)

## Lancer en local avec Docker

```bash
docker build -t itachi142/sabanix:v1 .
docker run -d -p 8080:80 itachi142/sabanix:v1
```

Puis ouvrir http://localhost:8080

## Lancer depuis Docker Hub

```bash
docker pull itachi142/sabanix:v1
docker run -d -p 80:80 --restart unless-stopped itachi142/sabanix:v1
```

## Déploiement sur AWS EC2

```bash
sudo dnf install -y docker
sudo systemctl enable --now docker
sudo docker pull itachi142/sabanix:v1
sudo docker run -d -p 80:80 --restart unless-stopped itachi142/sabanix:v1
```

Groupe de sécurité : seuls les ports 22 (SSH) et 80 (HTTP) sont ouverts. L'image est récupérée depuis Docker Hub, jamais construite sur le serveur.

## Liens

- Image Docker Hub : https://hub.docker.com/r/itachi142/sabanix
- Application déployée : http://16.170.247.188

## Équipe

- Itachi : développement, conteneurisation et déploiement
- Soro Desire : tests et déploiement
