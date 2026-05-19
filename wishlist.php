<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

// Handle wishlist actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $productId = (int)($_POST['product_id'] ?? 0);

    if ($action === 'add' && $productId > 0) {
        $stmt = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$_SESSION['user_id'], $productId]);
        if (!$stmt->fetch()) {
            $stmt = $pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
            $stmt->execute([$_SESSION['user_id'], $productId]);
            setFlash('Added to wishlist!', 'success');
        }
    } elseif ($action === 'remove' && $productId > 0) {
        $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$_SESSION['user_id'], $productId]);
        setFlash('Removed from wishlist.', 'warning');
    }

    // Redirect back to referring page
    $redirect = $_SERVER['HTTP_REFERER'] ?? 'wishlist.php';
    header("Location: $redirect");
    exit;
}

// Get wishlist items
$stmt = $pdo->prepare("SELECT w.*, p.name, p.price, p.image, p.stock, c.name as category_name FROM wishlist w JOIN products p ON w.product_id = p.id JOIN categories c ON p.category_id = c.id WHERE w.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$wishlistItems = $stmt->fetchAll();

$pageTitle = 'Wishlist';
require_once 'includes/header.php';
?>

<h3 class="mb-4"><i class="bi bi-heart"></i> My Wishlist</h3>

<?php if (empty($wishlistItems)): ?>
    <div class="text-center py-5">
        <i class="bi bi-heart" style="font-size:5rem;color:#6c757d;"></i>
        <h4 class="mt-3 text-muted">Your wishlist is empty</h4>
        <a href="index.php" class="btn btn-warning mt-2">Browse Products</a>
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php foreach ($wishlistItems as $item): ?>
            <div class="col">
                <div class="card h-100 product-card shadow-sm">
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height:180px;">
                        <i class="bi bi-image text-muted" style="font-size:3rem;"></i>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-secondary mb-2 align-self-start"><?= sanitize($item['category_name']) ?></span>
                        <h6 class="card-title"><?= sanitize($item['name']) ?></h6>
                        <div class="mt-auto">
                            <span class="fw-bold text-warning fs-5"><?= formatPrice($item['price']) ?></span>
                            <div class="d-flex gap-2 mt-2">
                                <?php if ($item['stock'] > 0): ?>
                                    <form method="POST" action="cart.php">
                                        <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                        <input type="hidden" name="action" value="add">
                                        <button type="submit" class="btn btn-sm btn-warning"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                                    </form>
                                <?php endif; ?>
                                <form method="POST">
                                    <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                    <input type="hidden" name="action" value="remove">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
