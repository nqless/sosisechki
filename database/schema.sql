-- database/schema.sql
-- База данных students_db для курсовой работы / ЛР7 + СР7
-- Выполнить через phpMyAdmin один раз для инициализации.

CREATE DATABASE IF NOT EXISTS students_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE students_db;

-- Таблица пользователей (из ЛР5/ЛР7)
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL,
    city VARCHAR(100) NULL,
    phone VARCHAR(50) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица товаров (из ЛР5/ЛР7)
CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица курсов (СР7)
CREATE TABLE IF NOT EXISTS courses (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(120) NOT NULL,
    description TEXT NULL,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица записей на курсы (СР7)
CREATE TABLE IF NOT EXISTS enrollments (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    course_id INT UNSIGNED NOT NULL,
    enrolled_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    PRIMARY KEY (id),
    UNIQUE KEY uq_user_course (user_id, course_id),
    KEY idx_enroll_course (course_id),
    CONSTRAINT fk_enroll_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_enroll_course
        FOREIGN KEY (course_id) REFERENCES courses(id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Тестовые данные (пример)
INSERT INTO users (name, email, city, phone) VALUES
('Иван Иванов', 'ivan@example.com', 'Москва', '+7-900-000-00-01'),
('Пётр Петров', 'petr@example.com', 'Санкт-Петербург', '+7-900-000-00-02'),
('Анна Смирнова', 'anna@example.com', 'Казань', '+7-900-000-00-03');

INSERT INTO courses (title, description, price) VALUES
('Основы PHP', 'Введение в серверную разработку', 1500.00),
('MySQL для разработчика', 'Проектирование и запросы к БД', 1200.00),
('Архитектура MVC', 'Разделение приложения на слои', 1800.00);

INSERT INTO enrollments (user_id, course_id, status) VALUES
(1, 1, 'active'),
(2, 2, 'active'),
(1, 3, 'completed');
