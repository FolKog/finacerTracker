-- Создание базы данных
CREATE DATABASE IF NOT EXISTS finance_tracker;
USE finance_tracker;

-- Таблица пользователей
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Таблица категорий
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    type ENUM('expense', 'income') NOT NULL
);

-- Таблица транзакций
CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    description TEXT,
    date DATE DEFAULT CURRENT_DATE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Заполнение стандартных категорий
INSERT INTO categories (name, type) VALUES
('Еда', 'expense'),
('Жилье', 'expense'),
('Транспорт', 'expense'),
('Развлечения', 'expense'),
('Здоровье', 'expense'),
('Образование', 'expense'),
('Зарплата', 'income'),
('Фриланс', 'income'),
('Инвестиции', 'income'),
('Другое', 'expense'),
('Другое', 'income');