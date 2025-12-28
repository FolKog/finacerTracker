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

    $category = array_filter($categories, fn($c) => $c['id'] == $category_id && $c['type'] == 'income');
    if (!$category) {
        $message = 'Выберите категорию дохода.';
    } else {
        if (add_transaction($user_id, $category_id, $amount, $description, $date)) {
            header('Location: /?message=Доход начислен');
            exit;
        } else {
            $message = 'Ошибка начисления.';
        }
    }
}
?>

<?php include './templates/header.php'; ?>

<h1 class="page-title">Начислить доход</h1>

<?php if ($message): ?>
    <div class="alert alert-error">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<form method="post" class="form-card">

    <div class="form-group">
        <label for="category_id">Категория дохода</label>
        <select id="category_id" name="category_id" required>
            <option value="">Выберите категорию</option>
            <?php foreach ($categories as $category): ?>
                <?php if ($category['type'] == 'income'): ?>
                    <option value="<?php echo $category['id']; ?>">
                        <?php echo htmlspecialchars($category['name']); ?>
                    </option>
                <?php endif; ?>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="amount">Сумма</label>
        <input type="number" step="0.01" id="amount" name="amount" required>
    </div>

    <div class="form-group">
        <label for="description">Описание</label>
        <textarea id="description" name="description"></textarea>
    </div>

    <div class="form-group">
        <label for="date">Дата</label>
        <input type="date" id="date" name="date"
            value="<?php echo date('Y-m-d'); ?>" required>
    </div>

    <button type="submit" class="btn btn-success">Начислить</button>
</form>

<?php include './templates/footer.php'; ?>