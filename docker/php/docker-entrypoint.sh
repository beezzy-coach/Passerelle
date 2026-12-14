#!/bin/sh
set -e

if [ ! -f vendor/autoload_runtime.php ]; then
    composer install --no-interaction --prefer-dist
fi

echo "En attente de la base de données…"
until php bin/console dbal:run-sql "SELECT 1" >/dev/null 2>&1; do sleep 1; done

# TODO: À implémenter par le développeur (PAS-007) — remplacer par les migrations Doctrine (doctrine:migrations:migrate)
php bin/console doctrine:schema:update --force --complete
php bin/console app:demo:seed

exec docker-php-entrypoint "$@"
