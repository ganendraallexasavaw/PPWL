#!/usr/bin/env bash
set -e

PORT=${PORT:-10000}
echo "Listen ${PORT}" > /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure .env exists for artisan commands
if [ ! -f /var/www/html/.env ]; then
    touch /var/www/html/.env
fi

# Generate APP_KEY if not supplied via environment variables
if [ -z "${APP_KEY}" ]; then
    GENERATED_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
    export APP_KEY="$GENERATED_KEY"
    echo "APP_KEY=$GENERATED_KEY" >> /var/www/html/.env
fi

# Default to SQLite if no external DB_CONNECTION is configured
export DB_CONNECTION="${DB_CONNECTION:-sqlite}"
if [ "${DB_CONNECTION}" = "sqlite" ]; then
    export DB_DATABASE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    mkdir -p "$(dirname "$DB_DATABASE")"
    touch "$DB_DATABASE"
    chown www-data:www-data "$DB_DATABASE"
    chmod 664 "$DB_DATABASE"
fi

# Run migrations automatically
php artisan migrate --force

# Seed initial users & library data only if database is still empty
USER_COUNT=$(php -r "
    require 'vendor/autoload.php';
    \$app = require 'bootstrap/app.php';
    \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    echo \App\Models\User::count();
" 2>/dev/null || echo "0")

if [ "$USER_COUNT" = "0" ]; then
    php artisan db:seed --force
fi

# Clear stale caches so environment variables take effect cleanly
php artisan config:clear
php artisan view:clear

# Ensure Apache (www-data) owns writable paths
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/public/uploads /var/www/html/database

# Optional background queue worker inside container when QUEUE_CONNECTION=database
if [ "${QUEUE_CONNECTION}" = "database" ]; then
    php artisan queue:work --sleep=3 --tries=3 --max-time=3600 >> /var/www/html/storage/logs/queue.log 2>&1 &
fi

exec apache2-foreground
