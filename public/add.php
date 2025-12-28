<?php
require_once './src/auth_functions.php';
if (!is_logged_in()) {
    header('Location: /login');
    exit;
}

require_once './src/transaction_functions.php';
$user_id = get_current_user_id();
$categories = get_categories();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = $_POST['category_id'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $description = $_POST['description'] ?? '';
    $date = $_POST['date'] ?? '';

    if (add_transaction($user_id, $category_id, $amount, $description, $date)) {
        header('Location: /');
        exit;
    } else {
        $message = 'Ошибка добавления транзакции.';
    }
}
?>

<?php include './templates/header.php'; ?>

<h1>Добавить транзакцию</h1>
<?php if ($message): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>
<form method="post">
    <div class="mb-3">
        <label for="category_id" class="form-label">Категория</label>
        <select class="form-control" id="category_id" name="category_id" required>
            <option value="">Выберите категорию</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?> (<?php echo $category['type']; ?>)</option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="amount" class="form-label">Сумма</label>
        <input type="number" step="0.01" class="form-control" id="amount" name="amount" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Описание</label>
        <textarea class="form-control" id="description" name="description"></textarea>
    </div>
    <div class="mb-3">
        <label for="date" class="form-label">Дата</label>
        <input type="date" class="form-control" id="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Добавить</button>
</form>

<?php include './templates/footer.php'; ?>