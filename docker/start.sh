#!/bin/sh
set -e

echo "=== CargoTrace Space Visibility Boot ==="
echo "APP_ENV=${APP_ENV:-production}"
echo "DB_CONNECTION=${DB_CONNECTION:-sqlite}"
echo "PORT=${PORT:-unset}"

cd /var/www/html

if [ -z "${APP_KEY:-}" ]; then
    echo "WARNING: APP_KEY is not set in Railway Variables. Generating temporary runtime key."
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p database
    touch database/database.sqlite
    chown -R www-data:www-data database
fi

chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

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

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    chown -R www-data:www-data database
fi
chown -R www-data:www-data storage bootstrap/cache

# Listen on PORT (if set) plus 8080 and 8000 so Railway proxy always reaches Nginx
LISTEN_DIRECTIVES="    listen 8080 default_server;\n    listen 8000;"
if [ -n "${PORT:-}" ] && [ "$PORT" != "8080" ] && [ "$PORT" != "8000" ]; then
    LISTEN_DIRECTIVES="    listen ${PORT} default_server;\n    listen 8080;\n    listen 8000;"
fi

mkdir -p /etc/nginx/sites-available /etc/nginx/sites-enabled
cat > /etc/nginx/sites-available/default <<EOF
server {
$(printf "$LISTEN_DIRECTIVES")
    server_name _;

    root /var/www/html/public;
    index index.php index.html;

    client_max_body_size 20M;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location ~ \.php$ {
        try_files \$uri =404;
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME \$document_root\$fastcgi_script_name;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
EOF

ln -sf /etc/nginx/sites-available/default /etc/nginx/sites-enabled/default
nginx -t

echo "Starting PHP-FPM and Nginx..."
php-fpm -D
exec nginx -g "daemon off;"
