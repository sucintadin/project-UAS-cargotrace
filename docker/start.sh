#!/bin/sh
set -e

echo "=== CargoTrace Space Visibility Boot ==="
echo "APP_ENV=${APP_ENV:-production}"
echo "DB_CONNECTION=${DB_CONNECTION:-sqlite}"
echo "PORT=${PORT:-unset}"

cd /var/www/html

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p database
    touch database/database.sqlite
fi

php artisan config:clear || true

ATTEMPT=1
MAX_ATTEMPTS=5
until php artisan migrate --force --seed; do
    if [ "$ATTEMPT" -ge "$MAX_ATTEMPTS" ]; then
        echo "WARNING: Database migration failed after ${MAX_ATTEMPTS} attempts."
        break
    fi
    echo "Database not ready yet (attempt ${ATTEMPT}/${MAX_ATTEMPTS}), retrying in 3s..."
    ATTEMPT=$((ATTEMPT + 1))
    sleep 3
done

cd /var/www/html/public
ROUTER="/var/www/html/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php"

if [ -n "$PORT" ]; then
    echo "Listening on 0.0.0.0:${PORT}"
    exec php -S 0.0.0.0:"$PORT" "$ROUTER"
else
    echo "PORT unset: listening on both 0.0.0.0:8000 and 0.0.0.0:8080"
    php -S 0.0.0.0:8000 "$ROUTER" &
    exec php -S 0.0.0.0:8080 "$ROUTER"
fi
