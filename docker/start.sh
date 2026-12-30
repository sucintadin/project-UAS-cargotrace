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

HAS_IPV6=0
if [ -f /proc/net/if_inet6 ]; then
    HAS_IPV6=1
fi

build_listen_lines() {
    p="$1"
    def="$2"
    if [ "$def" = "1" ]; then
        echo "    listen ${p} default_server;"
        if [ "$HAS_IPV6" = "1" ]; then
            echo "    listen [::]:${p} default_server ipv6only=on;"
        fi
    else
        echo "    listen ${p};"
        if [ "$HAS_IPV6" = "1" ]; then
            echo "    listen [::]:${p} ipv6only=on;"
        fi
    fi
}

LISTEN_BLOCK=""
if [ -n "${PORT:-}" ] && [ "$PORT" != "8080" ] && [ "$PORT" != "8000" ]; then
    LISTEN_BLOCK="$(build_listen_lines "$PORT" 1)
$(build_listen_lines 8080 0)
$(build_listen_lines 8000 0)"
else
    LISTEN_BLOCK="$(build_listen_lines 8080 1)
$(build_listen_lines 8000 0)"
fi

mkdir -p /etc/nginx/sites-available /etc/nginx/sites-enabled
cat > /etc/nginx/sites-available/default <<EOF
server {
${LISTEN_BLOCK}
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

echo "Starting PHP-FPM and Nginx (IPv6=${HAS_IPV6})..."
php-fpm -D
exec nginx -g "daemon off;"
