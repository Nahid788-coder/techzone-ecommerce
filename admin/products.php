<?php
$isAdmin = true;
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireAdmin();

$categories = getCategories($pdo);
$error = '';
$editProduct = null;

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $name = sanitize($_POST['name'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $description = sanitize($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $stock = (int)($_POST['stock'] ?? 0);
        $image = sanitize($_POST['image'] ?? 'default.jpg');

        if (empty($name) || $categoryId <= 0 || $price <= 0) {
            $error = 'Please fill in all required fields.';
        } else {
            if ($action === 'add') {
                $stmt = $pdo->prepare("INSERT INTO products (category_id, name, description, price, image, stock) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$categoryId, $name, $description, $price, $image, $stock]);
                setFlash('Product added successfully!', 'success');
            } else {
                $id = (int)$_POST['id'];
                $stmt = $pdo->prepare("UPDATE products SET category_id=?, name=?, description=?, price=?, image=?, stock=? WHERE id=?");
                $stmt->execute([$categoryId, $name, $description, $price, $image, $stock, $id]);
                setFlash('Product updated successfully!', 'success');
            }
            header('Location: products.php');
            exit;
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('Product deleted.', 'warning');
        header('Location: products.php');
        exit;
    }
}

// Check if editing
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editProduct = $stmt->fetch();
}

// Get all products
$products = $pdo->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetchAll();

$pageTitle = 'Manage Products';
require_once '../includes/header.php';
?>

<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-box-seam"></i> Manage Products</h3>
        <div class="btn-group">
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">Dashboard</a>
            <a href="products.php" class="btn btn-warning btn-sm active">Products</a>
            <a href="categories.php" class="btn btn-outline-secondary btn-sm">Categories</a>
            <a href="orders.php" class="btn btn-outline-secondary btn-sm">Orders</a>
            <a href="users.php" class="btn btn-outline-secondary btn-sm">Users</a>
        </div>
    </div>

    <div class="row">
        <!-- Add/Edit Form -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5><?= $editProduct ? 'Edit Product' : 'Add Product' ?></h5>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <input type="hidden" name="action" value="<?= $editProduct ? 'edit' : 'add' ?>">
                        <?php if ($editProduct): ?>
                            <input type="hidden" name="id" value="<?= $editProduct['id'] ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label">Product Name *</label>
                            <input type="text" name="name" class="form-control" required value="<?= $editProduct ? sanitize($editProduct['name']) : '' ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category *</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= ($editProduct && $editProduct['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                        <?= sanitize($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"><?= $editProduct ? sanitize($editProduct['description']) : '' ?></textarea>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label">Price ($) *</label>
                                <input type="number" name="price" class="form-control" step="0.01" min="0.01" required value="<?= $editProduct ? $editProduct['price'] : '' ?>">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Stock *</label>
                                <input type="number" name="stock" class="form-control" min="0" required value="<?= $editProduct ? $editProduct['stock'] : '0' ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image Filename</label>
                            <input type="text" name="image" class="form-control" value="<?= $editProduct ? sanitize($editProduct['image']) : 'default.jpg' ?>">
                        </div>
                        <button type="submit" class="btn btn-warning w-100"><?= $editProduct ? 'Update Product' : 'Add Product' ?></button>
                        <?php if ($editProduct): ?>
                            <a href="products.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- Products List -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $p): ?>
                                <tr>
                                    <td><?= $p['id'] ?></td>
                                    <td><?= sanitize($p['name']) ?></td>
                                    <td><span class="badge bg-secondary"><?= sanitize($p['category_name']) ?></span></td>
                                    <td class="fw-bold"><?= formatPrice($p['price']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $p['stock'] > 0 ? 'success' : 'danger' ?>"><?= $p['stock'] ?></span>
                                    </td>
                                    <td>
                                        <a href="products.php?edit=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Delete this product?')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
