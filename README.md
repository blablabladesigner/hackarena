# HackArena

Веб-платформа для проведения хакатонов и IT-олимпиад: команды, сдача решений, оценка жюри, турнирная таблица и экспорт результатов в Excel.

## Рабочий сайт

**https://hack.practice.kenvar.ru/**

## Стек

- **Backend:** Laravel 8 (PHP 8.1)
- **База данных:** MySQL 8
- **Frontend:** Blade, HTML5, CSS3, нативный JavaScript (без jQuery)

## Требования

- PHP 8.1 с расширениями `openssl`, `pdo_mysql`, `zip`, `curl`, `mbstring`
- MySQL 8
- Composer
- (Опционально) OSPanel / Apache для виртуального хоста

## Установка и запуск

```bash
composer install
cp .env.example .env        # при необходимости поправить параметры БД
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Сайт откроется по адресу `http://127.0.0.1:8000`.

### Настройки БД (пример `.env`)

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

### Через OSPanel / Apache

Документ-рут домена должен указывать на папку `public/` проекта (или на корень проекта, где лежит `.htaccess` с переписыванием на `index.php`).
Локально сайт доступен по адресу `http://localhost2/`, рабочий — `https://hack.practice.kenvar.ru/`.

### Деплой на сервер (production)

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env
# в .env: APP_ENV=production, APP_DEBUG=false, APP_URL=https://hack.practice.kenvar.ru, DB_*
php artisan key:generate
php artisan migrate --seed --force
php artisan storage:link
npm install && npm run build
php artisan optimize
```

> Стили уже собраны в `public/css/app.css`; `npm run build` нужен только при изменении `resources/css/app.css` или `resources/js/app.js`.

Требования сервера: PHP 8.1, MySQL 8, Composer, Node.js/npm, расширения `openssl`, `pdo_mysql`, `mbstring`, `zip`, `curl`, `fileinfo`, `gd`. Документ-рут должен указывать на `public/`.

## Тестовые аккаунты

Пароль у всех аккаунтов из сидера: **`password`**

| Роль | Email |
|---|---|
| Организатор (Admin) | `admin@hackarena.local` |
| Жюри | `jury1@hackarena.local`, `jury2@hackarena.local`, `jury3@hackarena.local` |
| Участник (команда «Neural Devs», код **HACK01**) | `user1@hackarena.local` … `user4@hackarena.local` |
| Участник (команда «Cyber Storm», код **HACK02**) | `user5@hackarena.local` … `user8@hackarena.local` |
| Свободный участник (без команды) | `free1@hackarena.local`, `free2@hackarena.local` |

> В текущей рабочей базе также есть дополнительный администратор: `admin2@hackarena.local` / `admin123` (создан вручную, в сидер не входит).

## Роли и возможности

- **Участник** (`/team`, `/hackathons/{id}/workspace`): создать команду или вступить по 6-значному коду, сдавать решение (ссылка на Git-репозиторий, `.zip` до 20 МБ, комментарий), перезаливать решение до финиша.
- **Жюри** (`/jury`): видит работы только в статусе «Оценка», ставит баллы по критериям, пишет отзыв, скачивает архив решения.
- **Организатор** (`/admin/hackathons`): создаёт и редактирует хакатоны, задаёт критерии, переключает статусы, дисквалифицирует команды, экспортирует результаты в `.xlsx`.

## Как провести хакатон

Статусы: `Черновик → Регистрация → Идёт → Оценка → Завершён`.

1. Админ создаёт хакатон, указывает задание, даты, максимальный размер команды и критерии.
2. Статус **Регистрация** — участники собирают команды.
3. Статус **Идёт** — приём решений открыт (только между стартом и финишем).
   Кнопка **«Запустить сейчас»** ставит старт на текущий момент и продлевает окно на прежнюю длительность.
4. Статус **Оценка** — жюри выставляет баллы.
5. Статус **Завершён** — открывается турнирная таблица и экспорт в Excel.

> Время вводится в **UTC**. Москва = UTC+3.

## Безопасность

- Серверная проверка времени сдачи (после финиша решение не принимается).
- Загрузка архивов: проверка размера (≤ 20 МБ), расширения (`zip`), сигнатуры файла (magic bytes) и переименование в UUID.
- Ограничение попыток ввода инвайт-кода (10 в минуту).
- Разграничение доступа по ролям (`admin`, `jury`, `participant`).
- Самостоятельная регистрация создаёт только участника; роли организатора и жюри назначаются администратором.

## Экспорт результатов

`/admin/hackathons/{id}/export` (только для завершённого хакатона) формирует `.xlsx`:
место, команда, участники (ФИО и группа), баллы каждого члена жюри, итоговый и средний балл.
