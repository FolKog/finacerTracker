<?php

$count = 0;

require_once './src/auth_functions.php';
if (!is_logged_in()) {
    header('Location: /login');
    exit;
}

require_once './src/transaction_functions.php';
$user_id = get_current_user_id();
$balance = get_balance($user_id);
$expenses = get_expenses_by_category($user_id);
$user_id = get_current_user_id();
$transactions = get_user_transactions($user_id);
?>

<?php include './templates/header.php'; ?>

<h1 class="page-title">Дашборд</h1>

<div class="dashboard container">
    <div class="block">
        <div class="left-block">
            <div class="balance-card">
                <div class="card-body">
                    <h5 class="card-title">Баланс</h5>
                    <p class="card-text <?php echo $balance >= 0 ? 'positive' : 'negative'; ?>">
                        <?php echo number_format($balance, 2); ?> руб.
                    </p>
                </div>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Категория</th>
                        <th>Сумма</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $transaction):
                        if ($count >= 9) break;
                        $count++;
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($transaction['category_name']); ?></td>
                            <td class="<?php echo $transaction['type'] == 'income' ? 'text-success' : 'text-danger'; ?>">
                                <?php echo $transaction['type'] == 'income' ? '+' : '-'; ?><?php echo number_format($transaction['amount'], 2); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="right-block">
            <div class="chart-container">
                <canvas id="expenseChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    // Добавьте это перед инициализацией Chart
    Chart.defaults.color = '#cbd5e1';
    Chart.defaults.borderColor = '#334155';

    const ctx = document.getElementById('expenseChart').getContext('2d');
    const data = <?php echo json_encode($expenses); ?>;
    const labels = data.map(item => item.name);
    const values = data.map(item => parseFloat(item.total));
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                backgroundColor: ['#f87171', '#60a5fa', '#fbbf24', '#34d399', '#a78bfa', '#fb923c'],
                borderColor: '#1e293b',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        color: '#e2e8f0',
                        padding: 15,
                        font: {
                            size: 13
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'Расходы по категориям',
                    color: '#f1f5f9',
                    font: {
                        size: 16,
                        weight: 'bold'
                    },
                    padding: 20
                }
            }
        }
    });
</script>

<?php include './templates/footer.php'; ?>