<?php
$isAdmin = true;
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireAdmin();

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([sanitize($_POST['status']), (int)$_POST['order_id']]);
    setFlash('Order status updated!', 'success');
    header('Location: orders.php');
    exit;
}

// Get all orders
$orders = $pdo->query("SELECT o.*, u.name as user_name, u.email as user_email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC")->fetchAll();

$pageTitle = 'Manage Orders';
require_once '../includes/header.php';
?>

<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-bag-check"></i> Manage Orders</h3>
        <div class="btn-group">
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">Dashboard</a>
            <a href="products.php" class="btn btn-outline-secondary btn-sm">Products</a>
            <a href="categories.php" class="btn btn-outline-secondary btn-sm">Categories</a>
            <a href="orders.php" class="btn btn-warning btn-sm active">Orders</a>
            <a href="users.php" class="btn btn-outline-secondary btn-sm">Users</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <?php
                        $sc = match($order['status']) {
                            'pending' => 'warning', 'processing' => 'info',
                            'shipped' => 'primary', 'delivered' => 'success',
                            'cancelled' => 'danger', default => 'secondary'
                        };
                        ?>
                        <tr>
                            <td><strong>#<?= $order['id'] ?></strong></td>
                            <td><?= sanitize($order['user_name']) ?></td>
                            <td class="text-muted"><?= sanitize($order['user_email']) ?></td>
                            <td class="fw-bold"><?= formatPrice($order['total']) ?></td>
                            <td><span class="badge bg-<?= $sc ?>"><?= ucfirst($order['status']) ?></span></td>
                            <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                            <td>
                                <form method="POST" class="d-flex gap-1">
                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                    <select name="status" class="form-select form-select-sm" style="width:130px;">
                                        <?php foreach (['pending','processing','shipped','delivered','cancelled'] as $s): ?>
                                            <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-check-lg"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
