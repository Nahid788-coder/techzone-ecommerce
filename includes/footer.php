</main>

<footer class="bg-dark text-light py-4 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5><i class="bi bi-lightning-charge-fill text-warning"></i> TechZone</h5>
                <p class="text-muted">Your one-stop shop for the latest electronics, gadgets, and accessories.</p>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <?php $fb = isset($isAdmin) ? '../' : ''; ?>
                    <li><a href="<?= $fb ?>index.php" class="text-muted text-decoration-none">Home</a></li>
                    <li><a href="<?= $fb ?>search.php" class="text-muted text-decoration-none">All Products</a></li>
                    <li><a href="<?= $fb ?>cart.php" class="text-muted text-decoration-none">Cart</a></li>
                    <li><a href="<?= $fb ?>orders.php" class="text-muted text-decoration-none">My Orders</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Contact Us</h5>
                <p class="text-muted mb-1"><i class="bi bi-envelope"></i> support@techzone.com</p>
                <p class="text-muted mb-1"><i class="bi bi-telephone"></i> +1 (555) 123-4567</p>
                <p class="text-muted"><i class="bi bi-geo-alt"></i> 123 Tech Street, Silicon Valley</p>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="text-center text-muted mb-0">&copy; <?= date('Y') ?> TechZone. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= isset($isAdmin) ? '../assets/js/main.js' : 'assets/js/main.js' ?>"></script>
</body>
</html>
