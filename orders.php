<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

$pageTitle = 'My Orders';

// Get user orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<h3 class="mb-4"><i class="bi bi-bag"></i> My Orders</h3>

<?php if (empty($orders)): ?>
    <div class="text-center py-5">
        <i class="bi bi-bag-x" style="font-size:5rem;color:#6c757d;"></i>
        <h4 class="mt-3 text-muted">No orders yet</h4>
        <a href="index.php" class="btn btn-warning mt-2">Start Shopping</a>
    </div>
<?php else: ?>
    <div class="accordion" id="ordersAccordion">
        <?php foreach ($orders as $order): ?>
            <?php
            $itemStmt = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
            $itemStmt->execute([$order['id']]);
            $items = $itemStmt->fetchAll();

            $statusClass = match($order['status']) {
                'pending' => 'warning',
                'processing' => 'info',
                'shipped' => 'primary',
                'delivered' => 'success',
                'cancelled' => 'danger',
                default => 'secondary'
            };
            ?>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#order<?= $order['id'] ?>">
                        <div class="d-flex justify-content-between w-100 me-3">
                            <span>
                                <strong>Order #<?= $order['id'] ?></strong>
                                <span class="badge bg-<?= $statusClass ?> ms-2"><?= ucfirst($order['status']) ?></span>
                            </span>
                            <span>
                                <span class="text-warning fw-bold"><?= formatPrice($order['total']) ?></span>
                                <small class="text-muted ms-2"><?= date('M d, Y', strtotime($order['created_at'])) ?></small>
                            </span>
                        </div>
                    </button>
                </h2>
                <div id="order<?= $order['id'] ?>" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td><?= sanitize($item['name']) ?></td>
                                        <td><?= formatPrice($item['price']) ?></td>
                                        <td><?= $item['quantity'] ?></td>
                                        <td><?= formatPrice($item['price'] * $item['quantity']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
