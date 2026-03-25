# News Portal

Веб-приложение для просмотра новостей с сайта [kaktus.media](https://kaktus.media) с фильтрацией по дате и поиском по заголовкам.

Стек: **Laravel** + **React** + **Inertia.js**

## Требования

- PHP 8.2+
- Composer
- Node.js 18+
- npm

## Установка

```bash
git clone <repository-url>
cd news-portal

composer install

npm install

cp .env.example .env
php artisan key:generate

npm run build
```

## Запуск

```bash
php artisan serve

npm run dev
```

Открыть [http://localhost:8000](http://localhost:8000) в браузере.

## Возможности

- Просмотр новостей с kaktus.media
- Фильтрация по дате через date picker
- Поиск по заголовкам (фильтрация на стороне сервера)
- Адаптивная карточная верстка с изображениями
- Кэширование на стороне сервера (10 мин)

## Структура проекта

```
app/
  Contracts/
    NewsParserInterface.php    — Интерфейс парсера новостей
  Dto/
    News.php                   — DTO класс (date, title, url, image)
  Parsers/
    KaktusMediaParser.php      — Парсер новостей с kaktus.media
  Services/
    NewsService.php            — Бизнес-логика: получение, кэширование, поиск
  Http/Controllers/
    NewsController.php         — Контроллер, передает данные через Inertia

resources/js/
  Pages/News/Index.jsx         — Страница новостей с фильтрами
  Components/NewsCard.jsx      — Компонент карточки новости
```

## Архитектура

Приложение построено на чистой слоистой архитектуре:

1. **Contract** (`NewsParserInterface`) — интерфейс парсера, позволяет легко заменить источник новостей
2. **DTO** (`News`) — простой класс данных (не Eloquent модель), переносит данные между слоями
3. **Parser** (`KaktusMediaParser`) — реализует интерфейс, парсит HTML с kaktus.media
4. **Service** (`NewsService`) — координирует парсинг, кэширование и фильтрацию по поиску
5. **Controller** (`NewsController`) — тонкий контроллер, делегирует логику сервису
6. **Frontend** — React компоненты через Inertia.js, стилизация Tailwind CSS

Парсер привязан к интерфейсу в `AppServiceProvider` — для смены источника достаточно написать новый класс парсера.

## Стек технологий

- **Backend:** PHP 8.2, Laravel, Inertia.js
- **Frontend:** React, Inertia.js, Tailwind CSS
- **Парсинг:** Symfony DomCrawler, Guzzle HTTP
- **Сборка:** Vite
