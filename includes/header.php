<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';

$cartCount = getCartCount($pdo);
$wishlistCount = getWishlistCount($pdo);
$categories = getCategories($pdo);
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' - ' : '' ?>TechZone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= isset($isAdmin) ? '../assets/css/style.css' : 'assets/css/style.css' ?>" rel="stylesheet">
</head>
<body>
<?php $base = isset($isAdmin) ? '../' : ''; ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= $base ?>index.php">
            <i class="bi bi-lightning-charge-fill text-warning"></i> TechZone
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <form class="d-flex mx-auto my-2 my-lg-0" action="<?= $base ?>search.php" method="GET" style="max-width:400px;width:100%;">
                <div class="input-group">
                    <input type="text" name="q" class="form-control" placeholder="Search products..." value="<?= isset($_GET['q']) ? sanitize($_GET['q']) : '' ?>">
                    <button class="btn btn-warning" type="submit"><i class="bi bi-search"></i></button>
                </div>
            </form>
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>index.php"><i class="bi bi-house"></i> Home</a>
                </li>
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="<?= $base ?>wishlist.php">
                            <i class="bi bi-heart"></i> Wishlist
                            <?php if ($wishlistCount > 0): ?>
                                <span class="badge bg-danger rounded-pill position-absolute top-0"><?= $wishlistCount ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="<?= $base ?>cart.php">
                            <i class="bi bi-cart3"></i> Cart
                            <?php if ($cartCount > 0): ?>
                                <span class="badge bg-warning text-dark rounded-pill position-absolute top-0"><?= $cartCount ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= sanitize($_SESSION['user_name']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= $base ?>profile.php"><i class="bi bi-person"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="<?= $base ?>orders.php"><i class="bi bi-bag"></i> My Orders</a></li>
                            <?php if (isAdmin()): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= $base ?>admin/dashboard.php"><i class="bi bi-speedometer2"></i> Admin Panel</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= $base ?>login.php?logout=1"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>register.php"><i class="bi bi-person-plus"></i> Register</a>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <button class="btn btn-sm btn-outline-light ms-2" id="themeToggle" title="Toggle Dark/Light Mode">
                        <i class="bi bi-moon-fill"></i>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Toast Container -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:9999;">
    <?php
    $flash = getFlash();
    if ($flash):
    ?>
    <div class="toast show align-items-center text-bg-<?= $flash['type'] ?> border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body"><?= sanitize($flash['message']) ?></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    <?php endif; ?>
</div>

<main class="<?= isset($isAdmin) ? '' : 'container my-4' ?>">
