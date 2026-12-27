FROM php:8.3-apache

RUN apt-get update && apt-get install -y 
git 
unzip 
libzip-dev 
libpng-dev 
libonig-dev 
libxml2-dev 
libsqlite3-dev 
sqlite3 
curl 
nodejs 
npm 
&& docker-php-ext-install pdo pdo_sqlite mbstring zip bcmath gd 
&& a2enmod rewrite headers 
&& rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' 
/etc/apache2/sites-available/000-default.conf 
&& sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' 
/etc/apache2/apache2.conf

WORKDIR /var/www/html

COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction

RUN npm install && npm run build

RUN mkdir -p storage/framework/cache 
storage/framework/sessions 
storage/framework/views 
storage/logs 
bootstrap/cache 
database 
&& touch database/database.sqlite 
&& chown -R www-data:www-data storage bootstrap/cache database 
&& chmod -R 775 storage bootstrap/cache database

ENV APP_ENV=production
ENV DB_CONNECTION=sqlite
ENV DB_DATABASE=/var/www/html/database/database.sqlite

EXPOSE 80

CMD ["apache2-foreground"]
