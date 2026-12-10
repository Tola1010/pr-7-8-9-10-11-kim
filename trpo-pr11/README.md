# Практическая работа №11 — финальный аудит MVC

Запуск: `php -S 127.0.0.1:8000 -t public public/index.php` (PHP 8.0+).

Проект демонстрирует один entry point, `App\\` namespace, `spl_autoload_register`, ProductRepository, Product model, централизованные View::render()/View::e(), GET для просмотра и POST для добавления в корзину, CSRF-проверку, 404 и защищённый вывод. В моделях нет `$_GET`, `$_POST` или `$_SESSION`; view не открывает файлы.

## Архитектурный чек-лист

| Пункт | Реализация |
|---|---|
| Single entry point | `public/index.php` |
| Router без HTML | разбор пути в index.php, представления рендерит View |
| Controller выбирает view | диспетчеризация в HTTP-точке входа; View получает только данные |
| Model без HTTP globals | `src/Model/Product.php` |
| View без доступа к данным | `App\\Core\\View` только форматирует уже подготовленные значения |
| Namespaces и autoload | `src/autoload.php`, префикс `App\\` |
| 404 | неизвестный путь получает статус 404 |
| GET/POST | просмотр каталога GET; изменение корзины только POST |

## Данные и сценарии

`products.json` взят из предыдущего этапа магазина. `route_tests.csv`, `security_cases.json` и `architecture_checklist.csv` приложены из задания. Security-проверки: `<script>` выводится экранированно; отрицательное количество не используется; неизвестный `product_id` отклоняется. POST добавления требует действующий CSRF-токен.

## Ограничения

Это учебный каркас, не production-система: нет базы данных, управления пользователями и ограничения частоты запросов. Route-тесты описаны в dataset для ручного прохождения; автоматический тестовый стенд не подключён. Команда для проверки синтаксиса PHP: `php -l public/index.php` и `php -l src/Core/View.php`.
