<?php
$pageTitle = 'Search Products';
require_once 'includes/header.php';

$q = isset($_GET['q']) ? sanitize($_GET['q']) : '';
$catFilter = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$minPrice = isset($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
$maxPrice = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 0;
$sort = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'newest';

// Build query
$where = [];
$params = [];

if (!empty($q)) {
    $where[] = '(p.name LIKE ? OR p.description LIKE ?)';
    $params[] = "%$q%";
    $params[] = "%$q%";
}
if ($catFilter > 0) {
    $where[] = 'p.category_id = ?';
    $params[] = $catFilter;
}
if ($minPrice > 0) {
    $where[] = 'p.price >= ?';
    $params[] = $minPrice;
}
if ($maxPrice > 0) {
    $where[] = 'p.price <= ?';
    $params[] = $maxPrice;
}

$whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$orderBy = match ($sort) {
    'price_low' => 'p.price ASC',
    'price_high' => 'p.price DESC',
    'name' => 'p.name ASC',
    default => 'p.created_at DESC',
};

// Pagination
$perPage = 12;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM products p $whereClause");
$countStmt->execute($params);
$total = $countStmt->fetchColumn();
$totalPages = ceil($total / $perPage);

$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id $whereClause ORDER BY $orderBy LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<h3 class="mb-4">
    <?php if (!empty($q)): ?>
        Search Results for "<?= sanitize($q) ?>" <small class="text-muted">(<?= $total ?> found)</small>
    <?php else: ?>
        All Products <small class="text-muted">(<?= $total ?>)</small>
    <?php endif; ?>
</h3>

<div class="row">
    <!-- Filters Sidebar -->
    <div class="col-md-3">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5>Filters</h5>
                <form method="GET" action="">
                    <input type="hidden" name="q" value="<?= sanitize($q) ?>">

                    <div class="mb-3">
                        <label class="form-label fw-bold">Category</label>
                        <select name="category" class="form-select">
                            <option value="0">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $catFilter === $cat['id'] ? 'selected' : '' ?>>
                                    <?= sanitize($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Price Range</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="min_price" class="form-control" placeholder="Min" value="<?= $minPrice > 0 ? $minPrice : '' ?>">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" class="form-control" placeholder="Max" value="<?= $maxPrice > 0 ? $maxPrice : '' ?>">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Sort By</label>
                        <select name="sort" class="form-select">
                            <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest First</option>
                            <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
                            <option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
                            <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Name: A-Z</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-warning w-100">Apply Filters</button>
                    <a href="search.php" class="btn btn-outline-secondary w-100 mt-2">Clear Filters</a>
                </form>
            </div>
        </div>
    </div>

    <!-- Products -->
    <div class="col-md-9">
        <?php if (empty($products)): ?>
            <div class="alert alert-info">No products found matching your criteria.</div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
                <?php foreach ($products as $product): ?>
                    <div class="col">
                        <div class="card h-100 product-card shadow-sm">
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height:180px;">
                                <i class="bi bi-image text-muted" style="font-size:3rem;"></i>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-secondary mb-2 align-self-start"><?= sanitize($product['category_name']) ?></span>
                                <h6 class="card-title"><?= sanitize($product['name']) ?></h6>
                                <div class="mt-auto">
                                    <span class="fw-bold text-warning fs-5"><?= formatPrice($product['price']) ?></span>
                                    <div class="d-flex gap-2 mt-2">
                                        <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-warning flex-grow-1">View</a>
                                        <?php if (isLoggedIn() && $product['stock'] > 0): ?>
                                            <form method="POST" action="cart.php">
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
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                <a class="page-link" href="?q=<?= urlencode($q) ?>&category=<?= $catFilter ?>&min_price=<?= $minPrice ?>&max_price=<?= $maxPrice ?>&sort=<?= $sort ?>&page=<?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
