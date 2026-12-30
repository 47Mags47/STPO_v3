# Права доступа после развёртывания

Инструкция по назначению владельца и прав на каталоги, в которые пишет приложение
(Laravel). Цель — чтобы и деплой-пользователь (`administrator`), и веб-сервер
(`www-data`) могли читать/писать файлы, а новые подкаталоги автоматически получали
группу `www-data` (через бит **setgid**).

> Приложение (`php-fpm` и воркеры очереди `queue:work`) работает под пользователем
> `www-data`. Владелец новых файлов — это всегда пользователь процесса (то есть
> `www-data`), наследовать владельца ФС не умеет. Поэтому деплой-пользователя
> добавляем в группу `www-data` и включаем групповую запись.

## Переменные

Измените под своё окружение:

```bash
PROJECT_DIR=/var/www/STPO
DEPLOY_USER=administrator
WEB_USER=www-data
WEB_GROUP=www-data
PHP_FPM_SERVICE=php8.5-fpm      # проверьте версию: ls /etc/systemd/system | grep fpm
```

## 1. Деплой-пользователь в группе веб-сервера

```bash
sudo usermod -aG "$WEB_GROUP" "$DEPLOY_USER"
# применить группу в текущей сессии:
newgrp "$WEB_GROUP"
# либо просто перелогиниться
```

## 2. Структура каталогов хранилища (создать, если отсутствует)

```bash
cd "$PROJECT_DIR"

mkdir -p storage/app/private/{temp,parts,chats,uploads,fsd,payments,appeals,templates}
```

## 3. Владелец и права на записываемые каталоги

Каталоги — `2775` (setgid → новые подкаталоги наследуют группу `www-data`),
файлы — `664` (групповая запись).

```bash
cd "$PROJECT_DIR"

sudo chown -R "$DEPLOY_USER:$WEB_GROUP" storage bootstrap/cache

sudo find storage bootstrap/cache -type d -exec chmod 2775 {} +
sudo find storage bootstrap/cache -type f -exec chmod 664 {} +
```

## 4. umask 002 для php-fpm

Чтобы новые каталоги создавались как `775`, а файлы как `664` (а не `700`/`600`):

```bash
sudo mkdir -p "/etc/systemd/system/${PHP_FPM_SERVICE}.service.d"
sudo tee "/etc/systemd/system/${PHP_FPM_SERVICE}.service.d/umask.conf" >/dev/null <<'EOF'
[Service]
UMask=0002
EOF

sudo systemctl daemon-reload
sudo systemctl restart "$PHP_FPM_SERVICE"
```

## 5. umask 002 для воркеров очереди (supervisor)

Убедитесь, что в `/etc/supervisor/supervisord.conf` в секции `[supervisord]`
есть строка (ровно одна):

```ini
[supervisord]
...
umask=002
```

Затем:

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl restart all
```

## 6. Симлинк public/storage

```bash
cd "$PROJECT_DIR"
php artisan storage:link
```

## 7. Проверка

```bash
cd "$PROJECT_DIR"

# права каталогов
stat -c '%a %U:%G %n' storage storage/app/private storage/app/private/appeals

# приложение должно иметь доступ на запись
sudo -u "$WEB_USER" test -w storage/app/private && echo "WRITE OK"
sudo -u "$WEB_USER" test -w bootstrap/cache      && echo "CACHE OK"

# новые каталоги наследуют группу www-data (setgid)
mkdir -p storage/app/private/_probe
stat -c '%a %U:%G %n' storage/app/private/_probe
rmdir storage/app/private/_probe
```

Ожидаемо: каталоги `2775 administrator:www-data`, файлы `664`.

## Примечания
- Пункты 3–7 идемпотентны — их можно запускать повторно после каждого деплоя.
- Если разворачиваете под другого пользователя/версию PHP — поменяйте переменные
  в начале файла.
- После изменения `supervisord.conf`/юнита systemd перезапустите соответствующие
  сервисы (пункты 4–5), иначе umask не применится.
