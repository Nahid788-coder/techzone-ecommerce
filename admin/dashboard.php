<?php
$isAdmin = true;
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireAdmin();

// Stats
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status != 'cancelled'")->fetchColumn();

// Recent orders
$recentOrders = $pdo->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5")->fetchAll();

// Monthly sales data for chart (last 6 months)
$salesData = $pdo->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month,
           SUM(total) as revenue,
           COUNT(*) as orders
    FROM orders
    WHERE status != 'cancelled'
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month DESC
    LIMIT 6
")->fetchAll();
$salesData = array_reverse($salesData);

// Category sales for pie chart
$categorySales = $pdo->query("
    SELECT c.name, SUM(oi.price * oi.quantity) as total
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN categories c ON p.category_id = c.id
    GROUP BY c.id
")->fetchAll();

$pageTitle = 'Admin Dashboard';
require_once '../includes/header.php';
?>

<div class="container my-4">
    <!-- Admin Nav -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-speedometer2"></i> Admin Dashboard</h3>
        <div class="btn-group">
            <a href="dashboard.php" class="btn btn-warning btn-sm active">Dashboard</a>
            <a href="products.php" class="btn btn-outline-secondary btn-sm">Products</a>
            <a href="categories.php" class="btn btn-outline-secondary btn-sm">Categories</a>
            <a href="orders.php" class="btn btn-outline-secondary btn-sm">Orders</a>
            <a href="users.php" class="btn btn-outline-secondary btn-sm">Users</a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-uppercase">Users</h6>
                            <h2 class="fw-bold"><?= $totalUsers ?></h2>
                        </div>
                        <i class="bi bi-people" style="font-size:2.5rem;opacity:0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-uppercase">Products</h6>
                            <h2 class="fw-bold"><?= $totalProducts ?></h2>
                        </div>
                        <i class="bi bi-box-seam" style="font-size:2.5rem;opacity:0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-uppercase">Orders</h6>
                            <h2 class="fw-bold"><?= $totalOrders ?></h2>
                        </div>
                        <i class="bi bi-bag-check" style="font-size:2.5rem;opacity:0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-uppercase">Revenue</h6>
                            <h2 class="fw-bold"><?= formatPrice($totalRevenue) ?></h2>
                        </div>
                        <i class="bi bi-currency-dollar" style="font-size:2.5rem;opacity:0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row g-3 mb-4">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Monthly Revenue</h5>
                    <canvas id="salesChart" height="120"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Sales by Category</h5>
                    <canvas id="categoryChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h5>Recent Orders</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td>#<?= $order['id'] ?></td>
                                <td><?= sanitize($order['user_name']) ?></td>
                                <td class="fw-bold"><?= formatPrice($order['total']) ?></td>
                                <td>
                                    <?php
                                    $sc = match($order['status']) {
                                        'pending' => 'warning', 'processing' => 'info',
                                        'shipped' => 'primary', 'delivered' => 'success',
                                        'cancelled' => 'danger', default => 'secondary'
                                    };
                                    ?>
                                    <span class="badge bg-<?= $sc ?>"><?= ucfirst($order['status']) ?></span>
                                </td>
                                <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Sales Chart
new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($salesData, 'month')) ?>,
        datasets: [{
            label: 'Revenue ($)',
            data: <?= json_encode(array_map('floatval', array_column($salesData, 'revenue'))) ?>,
            backgroundColor: 'rgba(255, 193, 7, 0.7)',
            borderColor: '#ffc107',
            borderWidth: 2
        }]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true } } }
});

// Category Chart
new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_column($categorySales, 'name')) ?>,
        datasets: [{
            data: <?= json_encode(array_map('floatval', array_column($categorySales, 'total'))) ?>,
            backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545', '#0dcaf0']
        }]
    },
    options: { responsive: true }
});
</script>

<?php require_once '../includes/footer.php'; ?>
