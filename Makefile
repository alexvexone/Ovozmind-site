-include ./docker/.env

command ?= $(firstword $(MAKECMDGOALS))
container ?= $(or $(firstword $(MAKECMDGOALS)), app)

override MAKEFLAGS += --silent
MAKECMDGOALS := $(wordlist 2,$(words $(MAKECMDGOALS)),$(MAKECMDGOALS))

init: docker-build \
	docker-up

docker compose:
	docker compose --env-file ./docker/.env ${command}
docker-up:
	make docker compose command="up -d"
docker-down:
	make docker compose command="down --remove-orphans"
docker-restart:
	make docker-down
	make docker-up
docker-pull:
	make docker compose command="pull"
docker-build:
	make docker compose command="build --pull"
docker-sh:
	make docker compose command="exec ${container} sh"
docker-exec:
	make docker compose command="exec ${container} ${command}"
composer:
	make docker-exec command="composer ${command}"
a:
	make docker-exec command="php artisan ${command}"
pint:
	make docker-exec command="./vendor/bin/pint ${files}"
larastan:
	make docker-exec command="./vendor/bin/phpstan analyse --memory-limit=2G ${files}"
