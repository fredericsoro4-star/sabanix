# Image de base : PHP 8.2 avec le serveur web Apache déjà installé
FROM php:8.2-apache

# Installe les extensions PHP pour MySQL (sans effet si l'application n'utilise pas de base de données)
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Active le module de réécriture d'URL d'Apache (utile pour les .htaccess)
RUN a2enmod rewrite

# Définit le dossier de travail = dossier public d'Apache
WORKDIR /var/www/html

# Copie tout le code source du projet dans l'image
COPY . /var/www/html/

# Documente le port d'écoute d'Apache (HTTP)
EXPOSE 80

# Pas de CMD : l'image de base lance déjà Apache au premier plan (apache2-foreground)
