FROM php:8.2-apache

ENV VIRTUAL_HOST=SITEURL
ENV DBHOST=DBHost
ENV DBNAME=DBName
ENV DBUSER=DBUser
ENV DBPASS=DBPassword
ENV ROLLBAR_TOKEN=ROLLBAR_TOKEN
ENV APP_ENV=APP_ENV
ENV AWS_ANALYTICS_API_ENDPOINT=AWS_ANALYTICS_API_ENDPOINT
ENV AWS_ACCESS_KEY_ID=AWS_ACCESS_KEY_ID
ENV AWS_SECRET_ACCESS_KEY=AWS_ACCESS_KEY_ID
ENV AWS_DEFAULT_REGION=AWS_DEFAULT_REGION
ENV AWS_BUCKET=AWS_BUCKET
ENV AWS_USE_PATH_STYLE_ENDPOINT=AWS_USE_PATH_STYLE_ENDPOINT

RUN mkdir -p /var/www/html/laravel \
	&& mkdir -p /var/www/html/laravel/storage/repository

# Install necessary packages
RUN apt-get update && apt-get install -y \
    vim \
	nodejs \
    npm \
	git \
    curl \
    zip \
	wget \
	libpng-dev \
	libwebp-dev \
	libjpeg62-turbo-dev \
	libfreetype6-dev \
    libzip-dev \
	libxml2-dev \
	&& rm -rf /var/lib/apt/lists/*

# Configure php plugins
RUN docker-php-ext-configure gd --enable-gd --with-jpeg --with-freetype \
  && docker-php-ext-install gd pdo_mysql zip dom \
  && docker-php-ext-install mysqli \
  && docker-php-ext-install xml

# Install composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && composer --ansi --version --no-interaction

# Copy apache site configuration files
COPY /docker/containersite.conf /etc/apache2/sites-available/000-default.conf

# Setup apache users and configure Apache
RUN sed -i 's/Options FollowSymLinks/Options None/g' /etc/apache2/apache2.conf \
	&& sed -i 's/Options Indexes FollowSymLinks/Options -Indexes +FollowSymLinks/g' /etc/apache2/apache2.conf \
	&& echo "ServerSignature Off" >> /etc/apache2/apache2.conf \
	&& echo "ServerTokens Prod" >> /etc/apache2/apache2.conf \
	&& cd /etc/apache2/sites-available/ \
	&& a2ensite 000-default.conf \
	&& a2enmod rewrite \
	&& a2enmod headers

# Copy laravel app and .env file to apache webroot dir
COPY . /var/www/html/laravel
COPY .env.docker /var/www/html/laravel/.env

RUN env
# Install app dependencies with composer and npm
WORKDIR /var/www/html/laravel
RUN composer install --no-interaction
RUN npm install
RUN npm run production

# Set container entrypoint and cmd
COPY /docker/laravel-entrypoint /usr/local/bin/laravel-entrypoint
RUN chmod +x /usr/local/bin/laravel-entrypoint

HEALTHCHECK --interval=30s --timeout=3s \
	CMD wget --no-verbose --tries=1 --spider http://localhost/ || exit 1

ENTRYPOINT [ "laravel-entrypoint" ]
CMD [ "apache2-foreground" ]

EXPOSE 80
