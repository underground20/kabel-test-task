init: docker-down docker-build composer-install migrate import-data

checks: composer-validate cs-check phpstan-check

import-data:
	docker compose exec php-cli bin/console import:characters-and-episodes
	docker compose exec php-cli bin/console import:reviews

migrate:
	docker compose exec php-cli bin/console doctrine:migrations:migrate --no-interaction

docker-up:
	docker compose up -d

docker-build:
	docker compose up -d --build

docker-down:
	docker compose down --remove-orphans --volumes

composer-install:
	docker compose exec php-cli composer install

cs-fix:
	docker compose exec php-cli vendor/bin/php-cs-fixer fix

cs-check:
	docker compose exec php-cli vendor/bin/php-cs-fixer fix --diff --dry-run

test:
	docker compose exec php-cli composer test

phpstan-check:
	docker compose exec php-cli vendor/bin/phpstan analyse --memory-limit=512M

clear-cache:
	rm -rf var/cache/.phpstan var/cache/.phpunit.cache && rm var/cache/php-cs-fixer.cache

composer-validate:
	docker compose exec php-cli composer validate

prepare-test-db:
	docker compose exec php-cli bin/console doctrine:database:create --env=test
	docker compose exec php-cli bin/console doctrine:migrations:migrate --no-interaction --env=test

run-tests:
	docker compose exec php-cli vendor/bin/phpunit --colors=always
