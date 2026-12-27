FROM php:8.3-apache

# Gerekli PHP eklentilerini (MySQL PDO, SQLite PDO) ve Apache mod_rewrite modülünü kur
RUN apt-get update && apt-get install -y --no-install-recommends \
    libsqlite3-dev \
    && docker-php-ext-install pdo pdo_mysql pdo_sqlite \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Apache .htaccess izinlerini aktif et
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY . /var/www/html/

# Yazılabilir klasör izinlerini ayarla
RUN mkdir -p /var/www/html/storage /var/www/html/assets/uploads \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/assets/uploads \
    && chmod -R 755 /var/www/html/storage /var/www/html/assets/uploads

EXPOSE 80
