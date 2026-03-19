#!/bin/bash
set -e

# =============================================================================
# PS Module Generator PHP Entrypoint Script
# =============================================================================

echo "Starting PS Module Generator PHP container..."

# -----------------------------------------------------------------------------
# Create .env file from example if it doesn't exist
# -----------------------------------------------------------------------------
setup_env() {
    if [ ! -f ".env" ]; then
        if [ -f ".env.example" ]; then
            echo "Creating .env from .env.example..."
            cp .env.example .env
            if [ "$(id -u)" = "0" ]; then
                chown www:www .env
            fi
        fi
    fi
}

# -----------------------------------------------------------------------------
# Create necessary directories and fix permissions (runs as root)
# -----------------------------------------------------------------------------
setup_directories() {
    echo "Setting up directories..."

    # Create storage directories if they don't exist
    mkdir -p storage/framework/{cache,sessions,views,testing}
    mkdir -p storage/logs
    mkdir -p storage/app/public
    mkdir -p storage/modules
    mkdir -p bootstrap/cache
    mkdir -p database

    # Create vendor directory if needed
    mkdir -p vendor

    # Create log directory for PHP with proper permissions
    mkdir -p /var/log/php
    touch /var/log/php/access.log /var/log/php/slow.log /var/log/php/error.log /var/log/php/fpm-error.log 2>/dev/null || true

    # Fix permissions if running as root
    if [ "$(id -u)" = "0" ]; then
        echo "Fixing permissions..."
        chown -R www:www storage bootstrap/cache database /var/log/php vendor
        chmod -R 775 storage bootstrap/cache database /var/log/php vendor
    fi
}

# -----------------------------------------------------------------------------
# Install Composer dependencies if needed
# -----------------------------------------------------------------------------
install_dependencies() {
    if [ ! -f "vendor/autoload.php" ]; then
        echo "Installing Composer dependencies..."
        if [ -f "composer.lock" ]; then
            # Run as www user if we're root
            if [ "$(id -u)" = "0" ]; then
                su-exec www:www composer install --no-interaction --optimize-autoloader
            else
                composer install --no-interaction --optimize-autoloader
            fi
        else
            echo "Warning: composer.lock not found, skipping installation"
        fi
    fi
}

# -----------------------------------------------------------------------------
# Ensure SQLite database exists
# -----------------------------------------------------------------------------
setup_sqlite() {
    if [ ! -f "database/database.sqlite" ]; then
        echo "Creating SQLite database file..."
        touch database/database.sqlite
        if [ "$(id -u)" = "0" ]; then
            chown www:www database/database.sqlite
            chmod 664 database/database.sqlite
        fi
    fi
}

# -----------------------------------------------------------------------------
# Generate application key if not set
# -----------------------------------------------------------------------------
generate_app_key() {
    if [ -z "$APP_KEY" ] || [ "$APP_KEY" = "" ]; then
        echo "Generating application key..."
        php artisan key:generate --no-interaction
    fi
}

# -----------------------------------------------------------------------------
# Run Laravel optimizations (Production only)
# -----------------------------------------------------------------------------
optimize_laravel() {
    if [ "$APP_ENV" = "production" ] || [ "$APP_ENV" = "prod" ]; then
        echo "Running Laravel optimizations for production..."

        # Cache configuration
        php artisan config:cache

        # Cache routes
        php artisan route:cache

        # Cache views
        php artisan view:cache

        # Cache events
        php artisan event:cache

        echo "Laravel optimization complete!"
    else
        echo "Development environment - skipping optimization..."

        # Clear caches in development for fresh state
        php artisan config:clear 2>/dev/null || true
        php artisan route:clear 2>/dev/null || true
        php artisan view:clear 2>/dev/null || true
    fi
}

# -----------------------------------------------------------------------------
# Run migrations (if enabled)
# -----------------------------------------------------------------------------
run_migrations() {
    if [ "$RUN_MIGRATIONS" = "true" ] || [ "$RUN_MIGRATIONS" = "1" ]; then
        echo "Running database migrations..."
        php artisan migrate --force
        echo "Migrations complete!"
    fi
}

# -----------------------------------------------------------------------------
# Create storage link
# -----------------------------------------------------------------------------
create_storage_link() {
    if [ ! -L "public/storage" ]; then
        echo "Creating storage link..."
        php artisan storage:link 2>/dev/null || true
    fi
}

# -----------------------------------------------------------------------------
# Main execution
# -----------------------------------------------------------------------------
main() {
    # Setup directories first (runs as root to fix permissions)
    setup_directories

    # Ensure .env exists
    setup_env

    # Install composer dependencies if needed
    install_dependencies

    # Ensure SQLite database exists
    setup_sqlite

    # Laravel setup
    if [ -f "artisan" ] && [ -f "vendor/autoload.php" ]; then
        generate_app_key
        run_migrations
        create_storage_link
        optimize_laravel
    fi

    echo "Container initialization complete!"
    echo "Starting PHP-FPM..."

    # Execute the main command as www user if we're root
    if [ "$(id -u)" = "0" ]; then
        exec su-exec www:www "$@"
    else
        exec "$@"
    fi
}

# Run main function with all arguments
main "$@"
