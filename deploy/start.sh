#!/bin/sh
# Runs when the container starts: prepares storage, updates the database, starts Apache.
set -e
cd /app/CODE

# storage/app/public is a Railway volume (product images). It is empty on the first start.
mkdir -p storage/app/public/products storage/framework/cache/data storage/framework/sessions \
         storage/framework/views storage/logs bootstrap/cache
php artisan storage:link --force > /dev/null 2>&1 || true

# The database can start after this container (first deploy, restarts): retry for up to a minute.
TRIES=0
until php artisan migrate --force; do
    TRIES=$((TRIES + 1))
    if [ "$TRIES" -ge 30 ]; then
        echo "The database is still not reachable: check the DB_ variables." >&2
        exit 1
    fi
    echo "Waiting for the database ($TRIES/30)"
    sleep 2
done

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
# Exactly one Apache MPM: on Railway a second one ends up enabled and Apache refuses to start
# ("More than one MPM loaded"). mod_php needs prefork.
rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.*
a2enmod -q mpm_prefork > /dev/null 2>&1 || true

exec apache2-foreground
