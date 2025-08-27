# MSP Preventivi - Docker Container
FROM php:8.2-apache

# Install system dependencies and clean cache to reduce image size
RUN apt-get update && apt-get install -y \
    sqlite3 \
    libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Create non-root user for security
RUN useradd -r -s /bin/false msp_user

# Set working directory
WORKDIR /var/www/html

# Copy application files
COPY . /var/www/html/

# Create logs directory and set proper permissions
RUN mkdir -p /var/www/html/logs \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && find /var/www/html -type f -name "*.php" -exec chmod 644 {} \; \
    && find /var/www/html -type f -name "*.db" -exec chmod 666 {} \; \
    && find /var/www/html -type d -exec chmod 755 {} \;

# Health check for container
HEALTHCHECK --interval=30s --timeout=3s --start-period=5s --retries=3 \
    CMD curl -f http://localhost/ || exit 1

# Expose port 80
EXPOSE 80

# Switch to non-root user
USER www-data

# Start Apache
CMD ["apache2-foreground"]