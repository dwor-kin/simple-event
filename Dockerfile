FROM php:8.5-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    libssl-dev \
    librabbitmq-dev \
    unzip \
    zlib1g-dev \
    && docker-php-ext-install pdo_mysql

RUN apt-get update && apt-get install -y \
    libz-dev libssl-dev \
    && pecl install redis \
    && docker-php-ext-enable redis

# Install AMQP extension via PECL
RUN pecl install amqp \
    && docker-php-ext-enable amqp

RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www
