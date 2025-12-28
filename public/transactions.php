<?php
require_once './src/auth_functions.php';
if (!is_logged_in()) {
    header('Location: /login');
    exit;
}

require_once './src/transaction_functions.php';
$user_id = get_current_user_id();
$transactions = get_user_transactions($user_id);
?>

<?php include './templates/header.php'; ?>

<h1>История транзакций</h1>
<table class="table">
    <thead>
        <tr>
            <th>Дата</th>
            <th>Категория</th>
            <th>Описание</th>
            <th>Сумма</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($transactions as $transaction): ?>
            <tr>
                <td><?php echo htmlspecialchars($transaction['date']); ?></td>
                <td><?php echo htmlspecialchars($transaction['category_name']); ?> (<?php echo $transaction['type']; ?>)</td>
                <td><?php echo htmlspecialchars($transaction['description']); ?></td>
                <td class="<?php echo $transaction['type'] == 'income' ? 'text-success' : 'text-danger'; ?>">
                    <?php echo $transaction['type'] == 'income' ? '+' : '-'; ?><?php echo number_format($transaction['amount'], 2); ?>
                </td>
                <td>
                    <a href="/edit?id=<?php echo $transaction['id']; ?>" class="btn btn-sm btn-warning">Редактировать</a>
                    <a href="/delete?id=<?php echo $transaction['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')">Удалить</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include './templates/footer.php'; ?>