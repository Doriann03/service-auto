# Folosim imagine oficiala PHP cu Apache
FROM php:8.2-apache

# Copiem tot continutul site-ului in directorul web al Apache
COPY . /var/www/html/

# Daca site-ul foloseste extensii PHP (ex. mysqli pentru MySQL):
RUN docker-php-ext-install mysqli

# Expunem portul 80
EXPOSE 80
