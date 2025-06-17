FROM php:8.3-apache

# apt-get
RUN apt-get update \
    && apt-get install -y \
    git \
    zip \
    unzip \
    vim \
    libzip-dev \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libmcrypt-dev \
    libpng-dev \
    libfontconfig1 \
    libxrender1 \
&& docker-php-ext-configure gd --with-freetype --with-jpeg \
&& docker-php-ext-install -j$(nproc) gd \
&& docker-php-ext-install pdo_mysql mysqli exif zip

RUN apt-get install libicu-dev -y
RUN docker-php-ext-install intl

# nodejs
RUN apt-get update \
 && apt-get -y install --no-install-recommends \
    nodejs \
    npm \
    curl \
 && apt-get clean

# composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/bin --filename=composer

# Apacheのmod_rewriteを有効化
RUN a2enmod rewrite

# コンテナ内で作業するディレクトリを指定
WORKDIR /var/www/html

# php.ini
COPY ./docker/app/php.ini /usr/local/etc/php/

# ドキュメントルートを設定
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf

# SSL
COPY ./docker/app/ssl/server.crt /etc/ssl/certs/
COPY ./docker/app/ssl/server.key /etc/ssl/private/
RUN sed -i 's!/var/www/html!/var/www/app/public!g' /etc/apache2/sites-available/default-ssl.conf \
    && sed -i 's!/etc/ssl/certs/ssl-cert-snakeoil.pem!/etc/ssl/certs/server.crt!g' /etc/apache2/sites-available/default-ssl.conf \
    && sed -i 's!/etc/ssl/private/ssl-cert-snakeoil.key!/etc/ssl/private/server.key!g' /etc/apache2/sites-available/default-ssl.conf
RUN a2enmod ssl \
    && a2ensite default-ssl.conf

# サーバー再起動
RUN service apache2 restart

CMD ["apache2-foreground"]
