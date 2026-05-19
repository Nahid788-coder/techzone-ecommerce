<?php
$isAdmin = true;
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireAdmin();

$error = '';
$editCat = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $name = sanitize($_POST['name'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $image = sanitize($_POST['image'] ?? '');

        if (empty($name)) {
            $error = 'Category name is required.';
        } else {
            if ($action === 'add') {
                $stmt = $pdo->prepare("INSERT INTO categories (name, description, image) VALUES (?, ?, ?)");
                $stmt->execute([$name, $description, $image]);
                setFlash('Category added!', 'success');
            } else {
                $id = (int)$_POST['id'];
                $stmt = $pdo->prepare("UPDATE categories SET name=?, description=?, image=? WHERE id=?");
                $stmt->execute([$name, $description, $image, $id]);
                setFlash('Category updated!', 'success');
            }
            header('Location: categories.php');
            exit;
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('Category deleted.', 'warning');
        header('Location: categories.php');
        exit;
    }
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editCat = $stmt->fetch();
}

$allCategories = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM products WHERE category_id = c.id) as product_count FROM categories c ORDER BY c.name")->fetchAll();

$pageTitle = 'Manage Categories';
require_once '../includes/header.php';
?>

<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-tags"></i> Manage Categories</h3>
        <div class="btn-group">
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">Dashboard</a>
            <a href="products.php" class="btn btn-outline-secondary btn-sm">Products</a>
            <a href="categories.php" class="btn btn-warning btn-sm active">Categories</a>
            <a href="orders.php" class="btn btn-outline-secondary btn-sm">Orders</a>
            <a href="users.php" class="btn btn-outline-secondary btn-sm">Users</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5><?= $editCat ? 'Edit Category' : 'Add Category' ?></h5>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <input type="hidden" name="action" value="<?= $editCat ? 'edit' : 'add' ?>">
                        <?php if ($editCat): ?>
                            <input type="hidden" name="id" value="<?= $editCat['id'] ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label">Category Name *</label>
                            <input type="text" name="name" class="form-control" required value="<?= $editCat ? sanitize($editCat['name']) : '' ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"><?= $editCat ? sanitize($editCat['description']) : '' ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image Filename</label>
                            <input type="text" name="image" class="form-control" value="<?= $editCat ? sanitize($editCat['image']) : '' ?>">
                        </div>
                        <button type="submit" class="btn btn-warning w-100"><?= $editCat ? 'Update' : 'Add Category' ?></button>
                        <?php if ($editCat): ?>
                            <a href="categories.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Products</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($allCategories as $cat): ?>
                                <tr>
                                    <td><?= $cat['id'] ?></td>
                                    <td class="fw-bold"><?= sanitize($cat['name']) ?></td>
                                    <td class="text-muted"><?= sanitize(substr($cat['description'] ?? '', 0, 50)) ?></td>
                                    <td><span class="badge bg-info"><?= $cat['product_count'] ?></span></td>
                                    <td>
                                        <a href="categories.php?edit=<?= $cat['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Delete this category? All its products will also be deleted.')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $cat['id'] ?>">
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
