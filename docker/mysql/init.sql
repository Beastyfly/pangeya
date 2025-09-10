-- Создание базы данных для Битрикс
CREATE DATABASE IF NOT EXISTS pangeya_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Создание пользователя для Битрикс
CREATE USER IF NOT EXISTS 'pangeya_user'@'%' IDENTIFIED BY 'pangeya_password';

-- Предоставление прав пользователю
GRANT ALL PRIVILEGES ON pangeya_db.* TO 'pangeya_user'@'%';

-- Обновление привилегий
FLUSH PRIVILEGES;

-- Использование базы данных
USE pangeya_db;

-- Создание таблиц для тестирования (опционально)
-- Здесь можно добавить базовые таблицы если нужно


