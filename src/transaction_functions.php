<?php
require_once 'db.php';
require_once 'auth_functions.php';

function get_user_transactions($user_id)
{
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT t.*, c.name as category_name, c.type
        FROM transactions t
        JOIN categories c ON t.category_id = c.id
        WHERE t.user_id = ?
        ORDER BY t.date DESC
    ");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function add_transaction($user_id, $category_id, $amount, $description, $date)
{
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, category_id, amount, description, date) VALUES (?, ?, ?, ?, ?)");
    return $stmt->execute([$user_id, $category_id, $amount, $description, $date]);
}

function get_transaction($id, $user_id)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function update_transaction($id, $user_id, $category_id, $amount, $description, $date)
{
    global $pdo;
    $stmt = $pdo->prepare("UPDATE transactions SET category_id = ?, amount = ?, description = ?, date = ? WHERE id = ? AND user_id = ?");
    return $stmt->execute([$category_id, $amount, $description, $date, $id, $user_id]);
}

function delete_transaction($id, $user_id)
{
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ? AND user_id = ?");
    return $stmt->execute([$id, $user_id]);
}

function get_categories()
{
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY type, name");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_balance($user_id)
{
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT 
            SUM(CASE WHEN c.type = 'income' THEN t.amount ELSE 0 END) as total_income,
            SUM(CASE WHEN c.type = 'expense' THEN t.amount ELSE 0 END) as total_expense
        FROM transactions t
        JOIN categories c ON t.category_id = c.id
        WHERE t.user_id = ?
    ");
    $stmt->execute([$user_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return ($result['total_income'] ?? 0) - ($result['total_expense'] ?? 0);
}

function get_expenses_by_category($user_id)
{
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT c.name, SUM(t.amount) as total
        FROM transactions t
        JOIN categories c ON t.category_id = c.id
        WHERE t.user_id = ? AND c.type = 'expense'
        GROUP BY c.id
        ORDER BY total DESC
    ");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
