FROM php:8.2-apache

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libcurl4-openssl-dev \
    zip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        mysqli \
        pdo \
        pdo_mysql \
        gd \
        zip \
        mbstring \
        xml \
        curl \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Set working directory
WORKDIR /var/www/html

# Copy application files
COPY . /var/www/html/

# Set permissions for data.json and uploads
RUN mkdir -p /var/www/html/uploads /var/www/html/builds /var/www/html/apk-builder/builds /var/www/html/apk-builder/uploads/logos \
    && chmod -R 777 /var/www/html/data.json \
    && chmod -R 777 /var/www/html/uploads \
    && chmod -R 777 /var/www/html/builds \
    && chmod -R 777 /var/www/html/apk-builder/builds \
    && chmod -R 777 /var/www/html/apk-builder/uploads

# Apache config - allow .htaccess and increase limits
RUN echo '<Directory /var/www/html>\n\
    Options Indexes FollowSymLinks\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>' > /etc/apache2/conf-available/cybercell.conf \
    && a2enconf cybercell

# Increase PHP limits
RUN echo 'upload_max_filesize = 50M\n\
post_max_size = 50M\n\
max_execution_time = 300\n\
max_input_time = 300\n\
memory_limit = 256M' > /usr/local/etc/php/conf.d/custom.ini

# Expose port
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]