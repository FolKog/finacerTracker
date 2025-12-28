# Схема базы данных для Finance Tracker

## Таблицы

### users

- id: INT, PRIMARY KEY, AUTO_INCREMENT
- email: VARCHAR(255), UNIQUE, NOT NULL
- password_hash: VARCHAR(255), NOT NULL
- created_at: DATETIME, DEFAULT CURRENT_TIMESTAMP

### categories

- id: INT, PRIMARY KEY, AUTO_INCREMENT
- name: VARCHAR(100), NOT NULL
- type: ENUM('expense', 'income'), NOT NULL

### transactions

- id: INT, PRIMARY KEY, AUTO_INCREMENT
- user_id: INT, FOREIGN KEY REFERENCES users(id), NOT NULL
- category_id: INT, FOREIGN KEY REFERENCES categories(id), NOT NULL
- amount: DECIMAL(10,2), NOT NULL
- description: TEXT
- date: DATE, DEFAULT CURRENT_DATE

## Связи

- transactions.user_id -> users.id
- transactions.category_id -> categories.id
