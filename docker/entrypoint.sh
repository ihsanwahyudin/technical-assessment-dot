#!/bin/sh
# Prepares the application, then starts the web server.
set -e

if [ ! -f .env ]; then
    cp .env.example .env

    # Generate a key only when the host does not provide one, so no key is stored in the
    # repository. On a real deployment set APP_KEY; otherwise every deploy logs users out.
    if [ -z "$APP_KEY" ]; then
        php artisan key:generate --no-interaction
    fi
fi

# Optional: DB_CONNECTION=sqlite runs a demo without a MySQL server. The file lives in the
# container, so its data is reset whenever the host replaces the container.
if [ "$DB_CONNECTION" = "sqlite" ]; then
    export DB_DATABASE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    touch "$DB_DATABASE"
fi

php artisan migrate --force --no-interaction

# Seed only an empty database. Otherwise a restart would bring back deleted demo data.
user_count=$(php artisan tinker --execute='echo App\Models\User::query()->count();')
if [ "$user_count" = "0" ]; then
    php artisan db:seed --force --no-interaction
fi

exec "$@"
