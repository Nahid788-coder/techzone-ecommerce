<?php
$pageTitle = 'Home';
require_once 'includes/header.php';

// Get category filter
$catFilter = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Pagination
$perPage = 8;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

// Build query
$where = '';
$params = [];
if ($catFilter > 0) {
    $where = 'WHERE p.category_id = ?';
    $params[] = $catFilter;
}

// Total count
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM products p $where");
$countStmt->execute($params);
$totalProducts = $countStmt->fetchColumn();
$totalPages = ceil($totalProducts / $perPage);

// Get products
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id $where ORDER BY p.created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<!-- Hero Banner -->
<div class="bg-dark text-white rounded-3 p-5 mb-4 hero-banner">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h1 class="display-5 fw-bold"><i class="bi bi-lightning-charge-fill text-warning"></i> Welcome to TechZone</h1>
            <p class="lead">Discover the latest electronics, smartphones, laptops, and gadgets at unbeatable prices.</p>
            <a href="search.php" class="btn btn-warning btn-lg fw-bold">Shop Now <i class="bi bi-arrow-right"></i></a>
            <a href="ai-recommend.php" class="btn btn-outline-light btn-lg ms-2"><i class="bi bi-robot"></i> AI Recommendations</a>
        </div>
        <div class="col-md-4 text-center d-none d-md-block">
            <i class="bi bi-phone" style="font-size:8rem;opacity:0.3;"></i>
        </div>
    </div>
</div>

<!-- Category Filter -->
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="index.php" class="btn btn-sm <?= $catFilter === 0 ? 'btn-warning' : 'btn-outline-secondary' ?>">All</a>
    <?php foreach ($categories as $cat): ?>
        <a href="index.php?category=<?= $cat['id'] ?>" class="btn btn-sm <?= $catFilter === $cat['id'] ? 'btn-warning' : 'btn-outline-secondary' ?>">
            <?= sanitize($cat['name']) ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- Products Grid -->
<?php if (empty($products)): ?>
    <div class="alert alert-info">No products found.</div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php foreach ($products as $product): ?>
            <div class="col">
                <div class="card h-100 product-card shadow-sm">
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height:200px;">
                        <i class="bi bi-image text-muted" style="font-size:4rem;"></i>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-secondary mb-2 align-self-start"><?= sanitize($product['category_name']) ?></span>
                        <h6 class="card-title"><?= sanitize($product['name']) ?></h6>
                        <p class="text-muted small mb-2"><?= sanitize(substr($product['description'], 0, 80)) ?>...</p>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-warning fs-5"><?= formatPrice($product['price']) ?></span>
                                <span class="text-muted small"><?= $product['stock'] > 0 ? 'In Stock' : '<span class="text-danger">Out of Stock</span>' ?></span>
                            </div>
                            <div class="d-flex gap-2 mt-2">
                                <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-warning flex-grow-1">View Details</a>
                                <?php if (isLoggedIn() && $product['stock'] > 0): ?>
                                    <form method="POST" action="cart.php" class="d-inline">
                                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                        <input type="hidden" name="action" value="add">
                                        <button type="submit" class="btn btn-sm btn-warning"><i class="bi bi-cart-plus"></i></button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page - 1 ?>&category=<?= $catFilter ?>">Previous</a>
                </li>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&category=<?= $catFilter ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page + 1 ?>&category=<?= $catFilter ?>">Next</a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
