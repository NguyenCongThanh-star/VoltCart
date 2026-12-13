#!/bin/sh
# Runs when the container starts: prepares storage, updates the database, starts Apache.
set -e
cd /app/CODE

# storage/app/public is a Railway volume (product images). It is empty on the first start.
mkdir -p storage/app/public/products storage/framework/cache/data storage/framework/sessions \
         storage/framework/views storage/logs bootstrap/cache
php artisan storage:link --force > /dev/null 2>&1 || true

php artisan migrate --force

# Sample data only when the database has no products yet (first deploy).
# Later deploys keep the orders, customers and images created on the site.
PRODUCTS=$(php artisan tinker --execute='echo \App\Models\Product::count();' 2>/dev/null | tail -n 1)
if [ "$PRODUCTS" = "0" ]; then
    echo "Empty database: loading the sample data"
    php artisan db:seed --force
fi

chown -R www-data:www-data storage bootstrap/cache
php artisan view:cache

# Apache listens on the port Railway gives us.
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
exec apache2-foreground
