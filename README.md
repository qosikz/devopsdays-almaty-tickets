# DevOpsDays Tickets Platform

Система управления билетами и регистрации участников для конференции DevOpsDays.


## 📋 Описание проекта

Laravel 8 приложение для управления регистрацией участников конференции DevOpsDays с интеграцией платежной системы PayBox.

## 🛠 Технологический стек

- **Backend**: Laravel 8.65
- **PHP**: 8.0+
- **База данных**: PostgreSQL 13
- **Веб-сервер**: Nginx
- **Контейнеризация**: Docker & Docker Compose
- **Платежная система**: PayBox
- **QR-коды**: Simple QR Code
- **PDF генерация**: DomPDF
- **Аутентификация**: Laravel Sanctum + UI

## 🏗 Архитектура

### Основные модули:
- **Регистрация участников** (физические и юридические лица)
- **Управление билетами**
- **Система платежей** (PayBox)
- **Генерация QR-кодов**
- **Отправка билетов по email**
- **Административная панель**
- **API для интеграций**

### Модели данных:
- `Visitor` - участники конференции
- `VisitorOnline` - онлайн участники
- `Legal` - юридические лица
- `User` - пользователи системы
- `Role` - роли пользователей
- `AccessConfig` - конфигурация доступа

## 🚀 Установка и запуск

### Предварительные требования:
- Docker & Docker Compose
- Git

### Шаги установки:

1. **Клонирование репозитория:**
   ```bash
   git clone <repository-url>
   cd devopsdays-almaty-tickets
   ```

2. **Настройка переменных окружения:**
   ```bash
   cd platform
   cp .env.example .env
   ```
   
   **Обязательные переменные:**
   ```env
   APP_KEY=base64:your-app-key
   DB_CONNECTION=pgsql
   DB_HOST=platform-postgres
   DB_PORT=5432
   DB_DATABASE=postgres
   DB_USERNAME=postgres
   DB_PASSWORD=postgres
   
   # PayBox интеграция
   paybox_merchant_id=your_merchant_id
   paybox_merchant_secret=your_secret_key
   paybox_merchant_salt=your_salt
   paybox_url=https://paybox.kz/api
   
   # Mail настройки
   MAIL_MAILER=smtp
   MAIL_HOST=your_smtp_host
   MAIL_PORT=587
   MAIL_USERNAME=your_email
   MAIL_PASSWORD=your_password
   MAIL_ENCRYPTION=tls
   ```

3. **Запуск контейнеров:**
   ```bash
   docker-compose up -d
   ```

4. **Установка зависимостей:**
   ```bash
   docker-compose exec platform-php composer install
   ```

5. **Генерация ключа приложения:**
   ```bash
   docker-compose exec platform-php php artisan key:generate
   ```

6. **Миграции базы данных:**
   ```bash
   docker-compose exec platform-php php artisan migrate
   ```

7. **Заполнение базы тестовыми данными:**
   ```bash
   docker-compose exec platform-php php artisan db:seed
   ```

## 🌐 Доступ к приложению

- **Основное приложение**: http://localhost:8889
- **PHP-FPM**: localhost:9000
- **PostgreSQL**: localhost:54132

## 📱 Основные функции

### Для участников:
- Регистрация на конференцию
- Выбор типа билета
- Оплата через PayBox
- Получение билета с QR-кодом
- Онлайн участие

### Для администраторов:
- Управление участниками
- Мониторинг платежей
- Генерация отчетов
- Управление пользователями системы


### Полезные команды:
```bash
# Очистка кэша
docker-compose exec platform-php php artisan cache:clear
docker-compose exec platform-php php artisan config:clear
docker-compose exec platform-php php artisan route:clear
```


## 📄 Лицензия

MIT License
