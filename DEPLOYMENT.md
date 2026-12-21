# HackArena — деплой на учебный сервер

Рабочий сайт: **https://hack.practice.kenvar.ru/**

## Сервер

- Ubuntu 24.04, Nginx, PHP 8.3, MySQL 8
- Каталог проекта: `/home/hack/project`
- Document root: `/home/hack/project/public`
- База данных: `hack`

## Обновление после изменений в main

```bash
cd ~/project
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
npm install && npm run build   # только если менялись resources/css или resources/js
php artisan optimize
```

> Стили уже лежат в `public/css/app.css`, а их исходник — в `resources/css/app.css`.
> `npm run build` нужен только при изменении исходников в `resources/`.

## Тестовые аккаунты

Пароль у всех аккаунтов из сидера: `password`.

| Роль | Email |
|---|---|
| Организатор (Admin) | `admin@hackarena.local` |
| Жюри | `jury1@hackarena.local`, `jury2@hackarena.local`, `jury3@hackarena.local` |
| Участник (команда «Neural Devs», код HACK01) | `user1@hackarena.local` … `user4@hackarena.local` |
| Участник (команда «Cyber Storm», код HACK02) | `user5@hackarena.local` … `user8@hackarena.local` |
| Свободный участник (без команды) | `free1@hackarena.local`, `free2@hackarena.local` |

## Исправлено при переносе на хостинг

1. Убрано дублирующееся имя маршрута `home` (`/` и `/home`) — из-за него падал `php artisan optimize` и ломались ссылки «На главную». Маршрут `/home` переименован в `home.dashboard`.
2. Даты демо-хакатонов в сидере сделаны относительными (`now()`), чтобы активный хакатон не заканчивался до демонстрации.
3. Сидер создаёт демо-архивы решений `sub1.zip` и `sub2.zip` — скачивание архивов у жюри работает.
4. README дополнен ссылкой на рабочий сайт и разделом деплоя; исправлена опечатка в заголовке.
5. CSS скопирован в `resources/css/app.css`, чтобы `npm run build` не затирал стили.
