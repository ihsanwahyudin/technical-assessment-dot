#!/bin/sh
# Prepares the application, then starts the web server.
set -e

# The key is generated inside the container, so no key is stored in the repository.
if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate --no-interaction
fi

php artisan migrate --force --no-interaction

# Seed only an empty database. Otherwise a restart would bring back deleted demo data.
user_count=$(php artisan tinker --execute='echo App\Models\User::query()->count();')
if [ "$user_count" = "0" ]; then
    php artisan db:seed --force --no-interaction
fi

exec "$@"
