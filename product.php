<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: index.php');
    exit;
}

// Related products
$relStmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? LIMIT 4");
$relStmt->execute([$product['category_id'], $id]);
$related = $relStmt->fetchAll();

// Check if in wishlist
$inWishlist = false;
if (isLoggedIn()) {
    $wStmt = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
    $wStmt->execute([$_SESSION['user_id'], $id]);
    $inWishlist = (bool)$wStmt->fetch();
}

$pageTitle = $product['name'];
require_once 'includes/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="search.php?category=<?= $product['category_id'] ?>"><?= sanitize($product['category_name']) ?></a></li>
        <li class="breadcrumb-item active"><?= sanitize($product['name']) ?></li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-5">
        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height:400px;">
            <i class="bi bi-image text-muted" style="font-size:8rem;"></i>
        </div>
    </div>
    <div class="col-md-7">
        <span class="badge bg-secondary mb-2"><?= sanitize($product['category_name']) ?></span>
        <h2 class="fw-bold"><?= sanitize($product['name']) ?></h2>
        <p class="text-muted"><?= sanitize($product['description']) ?></p>

        <h3 class="text-warning fw-bold my-3"><?= formatPrice($product['price']) ?></h3>

        <p>
            <?php if ($product['stock'] > 0): ?>
                <span class="badge bg-success"><i class="bi bi-check-circle"></i> In Stock (<?= $product['stock'] ?> available)</span>
            <?php else: ?>
                <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Out of Stock</span>
            <?php endif; ?>
        </p>

        <?php if (isLoggedIn()): ?>
            <div class="d-flex gap-2 mt-4">
                <?php if ($product['stock'] > 0): ?>
                    <form method="POST" action="cart.php">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="action" value="add">
                        <div class="input-group" style="width:200px;">
                            <input type="number" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>" class="form-control">
                            <button type="submit" class="btn btn-warning fw-bold"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                        </div>
                    </form>
                <?php endif; ?>

                <form method="POST" action="wishlist.php">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="hidden" name="action" value="<?= $inWishlist ? 'remove' : 'add' ?>">
                    <button type="submit" class="btn <?= $inWishlist ? 'btn-danger' : 'btn-outline-danger' ?>">
                        <i class="bi bi-heart<?= $inWishlist ? '-fill' : '' ?>"></i>
                    </button>
                </form>
            </div>
        <?php else: ?>
            <a href="login.php" class="btn btn-warning">Login to Purchase</a>
        <?php endif; ?>
    </div>
</div>

<!-- Related Products -->
<?php if (!empty($related)): ?>
    <h4 class="mt-5 mb-3">Related Products</h4>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
        <?php foreach ($related as $rel): ?>
            <div class="col">
                <div class="card h-100 product-card shadow-sm">
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height:150px;">
                        <i class="bi bi-image text-muted" style="font-size:3rem;"></i>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title"><?= sanitize($rel['name']) ?></h6>
                        <p class="fw-bold text-warning"><?= formatPrice($rel['price']) ?></p>
                        <a href="product.php?id=<?= $rel['id'] ?>" class="btn btn-sm btn-outline-warning w-100">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
