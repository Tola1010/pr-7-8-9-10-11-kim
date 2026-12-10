# Практическая работа №9 — Корзина на PHP Session
Запуск из папки PR09:
```bash
php -S localhost:8009 -t public public/router.php
```
Откройте http://localhost:8009.
Реализованы сессия, CartService, добавление/удаление/изменение количества/очистка, проверка ID товара по `data/products.json`, подсчёт суммы вне View и Post/Redirect/Get (HTTP 303).
Сценарии `data/cart_scenarios.json`: add:1×2 + add:2; add:3/remove:3; add:4/set:4:3.
