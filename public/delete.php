<?php
require_once './src/auth_functions.php';
if (!is_logged_in()) {
    header('Location: /login');
    exit;
}

require_once './src/transaction_functions.php';
$user_id = get_current_user_id();
$id = $_GET['id'] ?? '';

if (delete_transaction($id, $user_id)) {
    header('Location: transactions.php?message=Транзакция удалена');
} else {
    header('Location: transactions.php?message=Ошибка удаления');
}
exit;
