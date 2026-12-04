# Деплой Abdy Market на Render (Docker + GitHub)

## 1. Подключение репозитория GitHub к Render
1. Загрузите проект в свой репозиторий GitHub:
   ```bash
   git add .
   git commit -m "Prepare Docker & production config for Render"
   git push origin main
   ```
2. Откройте [dashboard.render.com](https://dashboard.render.com) → **New +** → **Web Service**.
3. Подключите ваш GitHub-репозиторий.
4. Укажите настройки сервиса:
   - **Runtime / Language:** `Docker` (Render автоматически обнаружит `Dockerfile` в корне)
   - **Branch:** `main`
   - **Health Check Path:** `/up`

---

## 2. Переменные окружения (`Environment Variables`) на Render

Добавьте следующие переменные во вкладке **Environment** перед запуском или сразу после создания сервиса:

### Обязательные параметры приложения
| Переменная | Значение |
|---|---|
| `APP_NAME` | `Abdy Market` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | Сгенерируйте локально командой `php artisan key:generate --show` (формат `base64:...`) |
| `APP_URL` | `https://ваш-сервис.onrender.com` |
| `APP_LOCALE` | `tk` |
| `APP_FALLBACK_LOCALE` | `en` |
| `LOG_CHANNEL` | `stderr` |
| `AUTO_SEED` | `true` *(автоматически наполнит каталог товарами при первом запуске, если БД пуста)* |

### Внешняя база данных (выберите один вариант)

**Вариант A — PostgreSQL (Neon.tech или Render PostgreSQL):**
| Переменная | Значение |
|---|---|
| `DB_CONNECTION` | `pgsql` |
| `DB_HOST` | `ep-xxxx.region.aws.neon.tech` |
| `DB_PORT` | `5432` |
| `DB_DATABASE` | `neondb` |
| `DB_USERNAME` | `ваш_логин` |
| `DB_PASSWORD` | `ваш_пароль` |
| `DB_SSLMODE` | `require` |

*(Либо используйте одну строку `DB_CONNECTION=pgsql` и `DB_URL=postgresql://user:pass@host:5432/dbname?sslmode=require`)*

**Вариант B — MySQL (Aiven):**
| Переменная | Значение |
|---|---|
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | `mysql-xxxx.aivencloud.com` |
| `DB_PORT` | `25060` |
| `DB_DATABASE` | `defaultdb` |
| `DB_USERNAME` | `avnadmin` |
| `DB_PASSWORD` | `ваш_пароль` |
| `MYSQL_ATTR_SSL_CA` | `/etc/ssl/certs/ca-certificates.crt` |

### Сессии и кэш
| Переменная | Значение |
|---|---|
| `SESSION_DRIVER` | `database` *(или `cookie`)* |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `database` |

### Почта Gmail SMTP (для 6-значных кодов сброса пароля)
| Переменная | Значение |
|---|---|
| `MAIL_MAILER` | `smtp` |
| `MAIL_HOST` | `smtp.gmail.com` |
| `MAIL_PORT` | `587` |
| `MAIL_ENCRYPTION` | `tls` |
| `MAIL_USERNAME` | `ваш_адрес@gmail.com` |
| `MAIL_PASSWORD` | `16-значный Google App Password (без пробелов)` |
| `MAIL_FROM_ADDRESS` | `ваш_адрес@gmail.com` |
| `MAIL_FROM_NAME` | `Abdy Market` |

---

## 3. Что выполняется автоматически при старте контейнера (`entrypoint.sh`)
1. Привязка Apache к порту `$PORT` от Render.
2. Создание символьной ссылки `php artisan storage:link`.
3. Накат миграций `php artisan migrate --force`.
4. Начальное заполнение товаров при `AUTO_SEED=true` (только если таблица категорий пустая).
5. Кэширование конфигурации, маршрутов и шаблонов (`config:cache`, `route:cache`, `view:cache`).
6. Принудительное включение HTTPS в `AppServiceProvider` при `APP_ENV=production`.

