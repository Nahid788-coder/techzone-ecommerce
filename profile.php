<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

$error = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';

    if (empty($name) || empty($email)) {
        $error = 'Name and email are required.';
    } else {
        // Check if email is taken by another user
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $_SESSION['user_id']]);
        if ($stmt->fetch()) {
            $error = 'Email is already taken by another user.';
        } else {
            // Update name and email
            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            $stmt->execute([$name, $email, $_SESSION['user_id']]);
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;

            // Update password if provided
            if (!empty($newPassword)) {
                if (strlen($newPassword) < 6) {
                    $error = 'New password must be at least 6 characters.';
                } else {
                    // Verify current password
                    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
                    $stmt->execute([$_SESSION['user_id']]);
                    $user = $stmt->fetch();
                    if (password_verify($currentPassword, $user['password'])) {
                        $hash = password_hash($newPassword, PASSWORD_BCRYPT);
                        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                        $stmt->execute([$hash, $_SESSION['user_id']]);
                        setFlash('Profile and password updated!', 'success');
                    } else {
                        $error = 'Current password is incorrect.';
                    }
                }
            }

            if (empty($error)) {
                setFlash('Profile updated successfully!', 'success');
                header('Location: profile.php');
                exit;
            }
        }
    }
}

// Get user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Get stats
$orderStmt = $pdo->prepare("SELECT COUNT(*) as count, COALESCE(SUM(total),0) as total FROM orders WHERE user_id = ?");
$orderStmt->execute([$_SESSION['user_id']]);
$stats = $orderStmt->fetch();

$pageTitle = 'My Profile';
require_once 'includes/header.php';
?>

<h3 class="mb-4"><i class="bi bi-person-circle"></i> My Profile</h3>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <i class="bi bi-person-circle" style="font-size:5rem;color:#ffc107;"></i>
                <h4 class="mt-2"><?= sanitize($user['name']) ?></h4>
                <p class="text-muted"><?= sanitize($user['email']) ?></p>
                <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : 'primary' ?>"><?= ucfirst($user['role']) ?></span>
                <p class="text-muted small mt-2">Member since <?= date('M Y', strtotime($user['created_at'])) ?></p>
                <hr>
                <div class="row text-center">
                    <div class="col-6">
                        <h5 class="text-warning"><?= $stats['count'] ?></h5>
                        <small class="text-muted">Orders</small>
                    </div>
                    <div class="col-6">
                        <h5 class="text-warning"><?= formatPrice($stats['total']) ?></h5>
                        <small class="text-muted">Total Spent</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Edit Profile</h5>
                <hr>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= sanitize($error) ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" required value="<?= sanitize($user['name']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required value="<?= sanitize($user['email']) ?>">
                    </div>
                    <hr>
                    <h6>Change Password <small class="text-muted">(leave blank to keep current)</small></h6>
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control" minlength="6">
                    </div>
                    <button type="submit" class="btn btn-warning fw-bold">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
