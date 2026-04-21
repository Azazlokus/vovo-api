.PHONY: help up down build logs shell \
        install migrate migrate-fresh seed \
        test pint stan ci swagger

PHP  = docker compose exec php
ART  = $(PHP) php artisan

help: ## Список доступных команд
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) \
		| awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-18s\033[0m %s\n", $$1, $$2}'

# ─── Docker ────────────────────────────────────────────────────────────────────

up: ## Запустить контейнеры
	docker compose up -d

down: ## Остановить контейнеры
	docker compose down

build: ## Пересобрать образы и запустить
	docker compose up -d --build

logs: ## Логи всех контейнеров
	docker compose logs -f

shell: ## Bash внутри PHP-контейнера
	docker compose exec php bash

# ─── Приложение ────────────────────────────────────────────────────────────────

install: ## Установить зависимости и подготовить .env
	docker compose exec php composer install
	@if [ ! -f .env ]; then cp .env.example .env && $(ART) key:generate; fi

migrate: ## Применить миграции
	$(ART) migrate

migrate-fresh: ## Пересоздать БД + залить сиды
	$(ART) migrate:fresh --seed

seed: ## Залить сиды
	$(ART) db:seed

swagger: ## Сгенерировать Swagger-документацию
	$(ART) l5-swagger:generate

# ─── Качество кода ────────────────────────────────────────────────────────────

test: ## Запустить тесты
	$(PHP) vendor/bin/phpunit

pint: ## Проверить code style (без изменений)
	$(PHP) vendor/bin/pint --test

pint-fix: ## Исправить code style
	$(PHP) vendor/bin/pint

stan: ## Статический анализ (Larastan)
	$(PHP) vendor/bin/phpstan analyse --memory-limit=256M --no-progress

ci: pint stan test ## Полная проверка: pint + stan + test
