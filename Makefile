PHP  = docker compose exec php
ART  = $(PHP) php artisan

.PHONY: help
help: ## Список доступных команд
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) \
		| awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-18s\033[0m %s\n", $$1, $$2}'

# ─── Docker ────────────────────────────────────────────────────────────────────

.PHONY: up
up: ## Запустить контейнеры
	docker compose up -d

.PHONY: down
down: ## Остановить контейнеры
	docker compose down

.PHONY: build
build: ## Пересобрать образы и запустить
	docker compose up -d --build

.PHONY: logs
logs: ## Логи всех контейнеров
	docker compose logs -f

.PHONY: shell
shell: ## Bash внутри PHP-контейнера
	docker compose exec php bash

# ─── Приложение ────────────────────────────────────────────────────────────────

.PHONY: install
install: ## Установить зависимости и подготовить .env
	docker compose exec php composer install
	@if [ ! -f .env ]; then cp .env.example .env && $(ART) key:generate; fi

.PHONY: migrate
migrate: ## Применить миграции
	$(ART) migrate

.PHONY: migrate-fresh
migrate-fresh: ## Пересоздать БД + залить сиды
	$(ART) migrate:fresh --seed

.PHONY: seed
seed: ## Залить сиды
	$(ART) db:seed

.PHONY: swagger
swagger: ## Сгенерировать Swagger-документацию
	$(ART) l5-swagger:generate

# ─── Качество кода ────────────────────────────────────────────────────────────

.PHONY: test
test: ## Запустить тесты
	$(PHP) vendor/bin/phpunit

.PHONY: pint
pint: ## Проверить code style (без изменений)
	$(PHP) vendor/bin/pint --test

.PHONY: pint-fix
pint-fix: ## Исправить code style
	$(PHP) vendor/bin/pint

.PHONY: stan
stan: ## Статический анализ (Larastan)
	$(PHP) vendor/bin/phpstan analyse --memory-limit=256M --no-progress

.PHONY: ci
ci: pint stan test ## Полная проверка: pint + stan + test
