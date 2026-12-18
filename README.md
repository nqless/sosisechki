# Students MVC

Учебный PHP-проект (лабораторная работа №7) на PHP 8.x и MySQL/MariaDB по теме «Объектно-ориентированная разработка сайта на PHP: ORM и архитектура MVC».

## Архитектура

Проект организован по паттерну MVC с применением сущностей (Entity) и репозиториев (Repository):

```
project/
├── core.php              # Единая инициализация: автозагрузка App\, единственный PDO, e()
├── app/
│   ├── Controllers/      # UserController, ProductController — без SQL
│   ├── Models/           # User, Product — сущности, сопоставление строк БД объектам
│   ├── Repositories/     # UserRepository, ProductRepository — весь SQL
│   └── Views/            # users/, products/ — только HTML и вывод через e()
├── config/
│   ├── database.php      # Параметры PDO (не коммитить)
│   └── database.example.php
├── include/              # header.php, footer.php
└── public/               # Точка входа index.php, assets/css
```

- Все SQL-запросы находятся только в методах Repository-классов.
- Контроллеры, маршрутизатор и HTML-представления не содержат SQL и вызовов `PDO`.
- `core.php` настраивает автозагрузку пространства имён `App\`, создаёт одно подключение PDO и объявляет функцию безопасного вывода `e()`.
- Каждая строка таблицы преобразуется в объект сущности (`User::fromArray()`, `Product::fromArray()`).

## Требования

- PHP 8.1 или новее;
- расширения `PDO` и `pdo_mysql`;
- MySQL или MariaDB (Open Server Panel).

## Запуск

1. Импортируйте `database/schema.sql` через phpMyAdmin — создастся база `students_db` с таблицами `users` и `products`.
2. Создайте `config/database.php` из `config/database.example.php` и при необходимости укажите host, имя пользователя и пароль MySQL.
3. Корень виртуального хоста — каталог `public` (настроен в `.osp/project.ini`).
4. Откройте сайт в браузере: список пользователей — `public/index.php`.

## Возможности

- список пользователей (объекты `User`), карточка пользователя, добавление;
- список товаров, карточка товара, добавление;
- безопасный вывод данных через `e()` против XSS;
- валидация форм на стороне сервера;
- подготовленные выражения PDO против SQL-инъекций.

## Важно

`config/database.php` с рабочими параметрами подключения не следует публиковать в репозиторий — в `.gitignore` он уже исключён.