# Практическая работа №7 — MVC-маршрутизация
Запуск из папки PR07:
```bash
php -S localhost:8007 -t public public/router.php
```
Откройте http://localhost:8007.
Маршруты загружаются из `data/routes.csv`, настройки главной страницы — из `data/pages.json`.
Проверить: `/`, `/catalog`, `/about`, `/missing` (404).
Архитектура: Router → Controller → View. `public/index.php` — единая точка входа.
