# API Inventario.

Sistema Inventario.

# Technologies

-   Apache 2
-   Laravel 9.19
-   PHP 8.1
-   Composer 2.0.x

# Production

## Composer 2.0

Install composer 2.0

```
cd ~
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
sudo chmod +x /usr/local/bin/composer
composer --version

```

See:

> Composer version 2.2.5 2022-01-21 17:25:52

## Apache 2 and PHP 8.1 

Install Apache 2 and PHP 8.1 

```
sudo apt update
sudo apt install php8.1 php8.1-fpm php8.1-xml php8.1-mbstring php8.1-mysql php8.1-gd php8.1-curl php8.1-zip
apache2 libapache2-mod-fcgid curl
sudo systemctl status php8.1-fpm
sudo apt autoclean && sudo apt clean
sudo a2enmod actions fcgid alias proxy_fcgi
sudo service apache2 restart
```

## DataBase

### MySQL

#### Create

```
mysql -u root -p
CREATE DATABASE inventario CHARACTER SET utf8 COLLATE utf8_general_ci;
```

#### Privileges

```
GRANT ALL PRIVILEGES ON inventario.* TO inventario@'localhost' IDENTIFIED BY 'xxxZZZ';
FLUSH PRIVILEGES;
```

## Project

```
sudo apt update
sudo apt install git
sudo apt autoclean && sudo apt clean
cd /var/www/html/
https://github.com/Gestion-de-proyectos-Informaticos-GPI/inventario.git
sudo chown -R www-data:www-data inventario
cd inventario
cp .env.example .env
composer install
php artisan key:generate
```

### Change values from .env

```
APP_URL=

DB_CONNECTION=
DB_HOST=
DB_PORT=
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=
ITEMS_POR_PARGINA=
```

### Permissions

```
cd /var/www/html/
sudo chown -R www-data:www-data inventario
cd inventario
sudo chown www-data:www-data storage -R
sudo chown www-data:www-data bootstrap/cache -R
sudo chmod -R ug+rwx storage bootstrap/cache

```

### Migration

```
php artisan migrate --seed
```

Las credenciales por defecto son

```
email: admin@admin.local
password: admin
```

### Active modules

```
sudo a2enmod rewrite
sudo a2enmod headers
sudo a2enmod expires
```

### Add site

```
sudo a2ensite inventario.local.com.py
sudo systemctl restart apache2
```

### Add hosts

```
sudo nano /etc/hosts
```

```
127.0.0.1   inventario.local.com.py
```
#### No hace falta en el local

```
sudo a2dissite 000-default.conf
```

## Access web browser

http://inventario.local.com.py

## Migracion

eliminar todas las tablas y datos y volver a migrar.

```
php artisan migrate:fresh --seed
```

# Development
## Server

Run development server

```
php artisan serve
```

### Access web browser (temporal)

To access http://localhost:8000/
