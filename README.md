# VOVO API

REST API маркетплейса VOVO. Тестовое задание — поиск товаров с фильтрацией, сортировкой и пагинацией.

## Стек

- **PHP 8.4** + **Laravel 11**
- **MariaDB 11.4**
- **Nginx** + **PHP-FPM** (Alpine)
- `spatie/laravel-query-builder` — фильтры и сортировка
- `darkaonline/l5-swagger` — документация API
- `larastan/larastan` level 6 — статический анализ
- `laravel/pint` — форматирование кода

## Быстрый старт (Docker)

```bash
# 1. Клонировать репозиторий
git clone <repo-url> && cd vovo-api

# 2. Настроить окружение
cp .env.example .env

# 3. Поднять контейнеры и накатить миграции
make up
make migrate-fresh
```

Готово. Доступные адреса:

| Сервис  | URL                                     |
|---------|-----------------------------------------|
| API     | http://localhost:8080/api/v1            |
| Swagger | http://localhost:8080/api/documentation |
| Adminer | http://localhost:8888                   |

> Adminer: сервер `db`, пользователь и пароль из `.env`

## Команды

```bash
make help          # список всех команд
make up            # запустить контейнеры
make down          # остановить контейнеры
make build         # пересобрать образы
make logs          # логи всех контейнеров
make shell         # bash внутри PHP-контейнера

make migrate       # применить миграции
make migrate-fresh # пересоздать БД и залить сиды
make seed          # залить сиды

make test          # запустить тесты
make pint          # проверить code style
make stan          # запустить статический анализ
make ci            # pint + stan + test (как в GitHub Actions)
```

## Эндпоинт

### `GET /api/v1/products`

#### Параметры фильтрации

| Параметр      | Тип     | Описание                     |
|---------------|---------|------------------------------|
| `q`           | string  | Поиск по названию (LIKE)     |
| `price_from`  | numeric | Цена от                      |
| `price_to`    | numeric | Цена до                      |
| `category_id` | integer | ID категории                 |
| `in_stock`    | boolean | В наличии (`true` / `false`) |
| `rating_from` | numeric | Рейтинг от (0–5)             |

#### Сортировка (`sort`)

`price_asc` · `price_desc` · `rating_desc` · `newest`

#### Пагинация

| Параметр   | По умолчанию | Максимум |
|------------|-------------|---------|
| `page`     | 1           | —       |
| `per_page` | 15          | 500     |

#### Пример запроса

```
GET /api/v1/products?q=телефон&price_from=1000&price_to=50000&in_stock=true&sort=price_asc&page=1&per_page=10
```

#### Пример ответа

```json
{
  "message": "Products retrieved successfully",
  "data": {
    "pagination": {
      "page": 1,
      "per_page": 10,
      "total": 3,
      "last_page": 1
    },
    "items": [
      {
        "id": 12,
        "name": "Телефон Xiaomi Redmi 13",
        "price": "12990.00",
        "category_id": 2,
        "category_name": "Смартфоны",
        "in_stock": true,
        "rating": 4.3,
        "created_at": "2026-04-21T10:00:00.000000Z",
        "updated_at": "2026-04-21T10:00:00.000000Z"
      }
    ]
  }
}
```

## Разработка без Docker

```bash
composer install
cp .env.example .env
# Настроить DB_* в .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

#### Запуск тестов (SQLite in-memory)

```bash
vendor/bin/phpunit
vendor/bin/pint --test
vendor/bin/phpstan analyse --memory-limit=256M
```
