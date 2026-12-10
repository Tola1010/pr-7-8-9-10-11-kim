# Практическая работа №8 — Модели и Repository
Запуск из папки PR08:
```bash
php -S localhost:8008 -t public
```
Откройте http://localhost:8008.
Реализованы модели `Product` и `Category`, `CatalogRepository`, фильтрация по категории и сортировка по названию/цене/остатку. Данные берутся из приложенных `data/products.json` и `data/categories.json`.
Контрольные значения из catalog_cases.csv: все товары — 24; категория ID 1 — 6 товаров; неизвестная категория ID 99 — 0 товаров.
