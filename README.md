# Шаги установки проекта

1. Создайте файл окружения, скопировав пример:

```cp .env.example .env```


2. Убедитесь, что переменные `WWWUSER=1000` и `WWWGROUP=1000` в `.env` соответствуют ID вашего пользователя в системе. Это важно для корректных прав доступа.

3. Установите PHP-зависимости проекта через Composer в контейнере Laravel Sail:

для начала поднимите все контейнеры:

```docker compose up -d```

после установите зависимости проекта

```docker compose exec laravel.test composer install```

4. Сгенерируйте ключ приложения:

```./vendor/bin/sail artisan key:generate```

5. Выполните миграции базы данных:

```./vendor/bin/sail artisan migrate```

6. Установите npm-зависимости:

```./vendor/bin/sail npm install```

7. Запустите сборку фронтенда в режиме разработки:

```./vendor/bin/sail npm run dev```


