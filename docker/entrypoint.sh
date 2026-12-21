#!/bin/sh
set -e

echo "==> Starting Zahid Telecom & Stationary deployment entrypoint..."

# 1. Configure Port for Coolify / Render / VPS (Coolify defaults to 80; overridable via $PORT)
PORT="${PORT:-80}"
echo "==> Configuring Nginx to listen on port ${PORT}..."
sed -i "s/PORT_PLACEHOLDER/${PORT}/g" /etc/nginx/http.d/default.conf

# 2. Ensure all storage and framework directories exist (vital when mounting empty persistent volumes)
echo "==> Ensuring required storage and cache directories exist..."
mkdir -p \
    /var/www/html/storage/app/public \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache \
    /var/www/html/database

# 3. Ensure .env exists in /var/www/html with essential fallbacks
if [ ! -f /var/www/html/.env ]; then
    echo "==> Creating production .env file..."
    touch /var/www/html/.env
fi

# Ensure APP_KEY exists and is exported + written to .env
if [ -z "$APP_KEY" ]; then
    echo "==> Notice: APP_KEY is empty. Checking .env or generating key..."
    EXISTING_KEY=$(grep -E "^APP_KEY=base64:" /var/www/html/.env 2>/dev/null | head -n 1 | cut -d '=' -f2- || true)
    if [ -n "$EXISTING_KEY" ]; then
        export APP_KEY="$EXISTING_KEY"
    else
        GENERATED_KEY=$(php artisan key:generate --show)
        export APP_KEY="$GENERATED_KEY"
        if grep -q "^APP_KEY=" /var/www/html/.env; then
            sed -i "s|^APP_KEY=.*|APP_KEY=${GENERATED_KEY}|" /var/www/html/.env
        else
            echo "APP_KEY=${GENERATED_KEY}" >> /var/www/html/.env
        fi
    fi
else
    if grep -q "^APP_KEY=" /var/www/html/.env; then
        sed -i "s|^APP_KEY=.*|APP_KEY=${APP_KEY}|" /var/www/html/.env
    else
        echo "APP_KEY=${APP_KEY}" >> /var/www/html/.env
    fi
fi

# 4. Database initialization & connection check
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_PATH="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    mkdir -p "$(dirname "$DB_PATH")"
    if [ ! -f "$DB_PATH" ]; then
        echo "==> Creating SQLite database at $DB_PATH..."
        touch "$DB_PATH"
    fi
    chown -R www-data:www-data "$(dirname "$DB_PATH")"
    chmod -R 775 "$(dirname "$DB_PATH")"
    chmod 664 "$DB_PATH"
else
    # For MySQL / MariaDB / PostgreSQL: wait for DB to accept connections
    echo "==> Waiting for database connection (${DB_CONNECTION} at ${DB_HOST:-127.0.0.1}:${DB_PORT:-3306})..."
    RETRIES=15
    CONNECTED=0
    while [ $CONNECTED -eq 0 ] && [ $RETRIES -gt 0 ]; do
        if php artisan tinker --execute 'DB::connection()->getPdo();' >/dev/null 2>&1; then
            CONNECTED=1
        else
            RETRIES=$((RETRIES-1))
            echo "    Database not ready yet. Retrying in 2 seconds... ($RETRIES attempts remaining)"
            sleep 2
        fi
    done
    if [ $CONNECTED -eq 1 ]; then
        echo "==> Database connected successfully!"
    else
        echo "==> Warning: Database did not respond in time. Proceeding with migration attempts..."
    fi
fi

# 5. Create Storage Symlink
echo "==> Ensuring public storage link exists..."
php artisan storage:link --force || true

# 6. Clear stale caches before running migrations
php artisan optimize:clear || true

# 7. Run Migrations
echo "==> Running database migrations..."
php artisan migrate --force || echo "Migration encountered an issue, proceeding..."

# 8. Auto-seed catalog if database is empty or if AUTO_SEED is true
echo "==> Checking if database needs initial seeding..."
PRODUCT_COUNT=$(php artisan tinker --execute 'echo \App\Models\Product::count();' 2>/dev/null || echo "0")
echo "==> Current product count in database: ${PRODUCT_COUNT}"

if [ "${AUTO_SEED:-false}" = "true" ] || [ "$PRODUCT_COUNT" = "0" ] || [ -z "$PRODUCT_COUNT" ]; then
    echo "==> Seeding catalog (DatabaseSeeder & GadgetSeeder)..."
    php artisan db:seed --force || echo "Seeder encountered an issue, proceeding..."
fi

# 9. Optimize Laravel caches for production
echo "==> Caching Laravel configuration, routes, and views..."
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

# 10. Optional: Configure Queue Worker in Supervisord if enabled
if [ "${RUN_QUEUE_WORKER:-false}" = "true" ]; then
    echo "==> Enabling Laravel Queue Worker in Supervisord..."
    cat <<EOF >> /etc/supervisor/conf.d/supervisord.conf

[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/html/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/dev/stdout
stdout_logfile_maxbytes=0
EOF
fi

# 11. Optional: Configure Scheduler in Supervisord if enabled
if [ "${RUN_SCHEDULER:-false}" = "true" ]; then
    echo "==> Enabling Laravel Scheduler in Supervisord..."
    cat <<EOF >> /etc/supervisor/conf.d/supervisord.conf

[program:laravel-scheduler]
command=sh -c "while true; do php /var/www/html/artisan schedule:run --verbose --no-interaction; sleep 60; done"
autostart=true
autorestart=true
user=www-data
redirect_stderr=true
stdout_logfile=/dev/stdout
stdout_logfile_maxbytes=0
EOF
fi

# 12. Ensure correct file ownership for storage, database, and bootstrap caches
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database /var/www/html/.env
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database
chmod 664 /var/www/html/.env

echo "==> Handing off to Supervisord..."
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
