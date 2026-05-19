<?php
$pageTitle = 'AI Recommendations';
require_once 'includes/header.php';

// Get all products for recommendations
$stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY RAND() LIMIT 20");
$allProducts = $stmt->fetchAll();

// Get user's order history for personalized recommendations
$userProducts = [];
if (isLoggedIn()) {
    $stmt = $pdo->prepare("SELECT DISTINCT p.category_id, c.name as category_name
        FROM order_items oi
        JOIN orders o ON oi.order_id = o.id
        JOIN products p ON oi.product_id = p.id
        JOIN categories c ON p.category_id = c.id
        WHERE o.user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $userProducts = $stmt->fetchAll();
}

$recommendation = '';
$recommendedProducts = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userQuery = sanitize($_POST['query'] ?? '');
    $apiKey = sanitize($_POST['api_key'] ?? '');

    if (!empty($userQuery) && !empty($apiKey)) {
        // Build product context
        $productList = '';
        foreach ($allProducts as $p) {
            $productList .= "- {$p['name']} ({$p['category_name']}) - \${$p['price']}\n";
        }

        $prompt = "You are a helpful electronics store assistant for TechZone. Based on the customer's request, recommend the best products from our inventory.\n\nOur Products:\n$productList\n\nCustomer Request: $userQuery\n\nGive a brief, helpful recommendation (2-3 sentences). Mention specific product names and why they'd be a good choice.";

        // Call Gemini API
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . $apiKey;

        $data = [
            'contents' => [
                ['parts' => [['text' => $prompt]]]
            ]
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT => 30
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            $result = json_decode($response, true);
            $recommendation = $result['candidates'][0]['content']['parts'][0]['text'] ?? 'No recommendation available.';

            // Find mentioned products
            foreach ($allProducts as $p) {
                if (stripos($recommendation, $p['name']) !== false || stripos($recommendation, explode(' ', $p['name'])[0]) !== false) {
                    $recommendedProducts[] = $p;
                }
            }
        } else {
            $recommendation = 'Error connecting to AI service. Please check your API key and try again.';
        }
    }
}
?>

<div class="text-center mb-4">
    <h2><i class="bi bi-robot text-warning"></i> AI-Powered Recommendations</h2>
    <p class="text-muted">Tell us what you need and our AI will recommend the perfect products for you!</p>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">What are you looking for?</label>
                        <textarea name="query" class="form-control" rows="3" required placeholder="e.g., I need a phone with great camera for photography under $1000..."><?= isset($userQuery) ? sanitize($userQuery) : '' ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Gemini API Key</label>
                        <input type="password" name="api_key" class="form-control" required placeholder="Enter your Gemini API key" value="<?= isset($apiKey) ? sanitize($apiKey) : '' ?>">
                        <small class="text-muted">Get your free API key from <a href="https://aistudio.google.com/apikey" target="_blank">Google AI Studio</a></small>
                    </div>
                    <button type="submit" class="btn btn-warning fw-bold w-100">
                        <i class="bi bi-stars"></i> Get AI Recommendations
                    </button>
                </form>
            </div>
        </div>

        <?php if (!empty($recommendation)): ?>
            <div class="card shadow-sm mb-4 border-warning">
                <div class="card-body">
                    <h5><i class="bi bi-stars text-warning"></i> AI Recommendation</h5>
                    <p class="mb-0"><?= nl2br(sanitize($recommendation)) ?></p>
                </div>
            </div>

            <?php if (!empty($recommendedProducts)): ?>
                <h5>Recommended Products</h5>
                <div class="row row-cols-1 row-cols-md-2 g-3">
                    <?php foreach ($recommendedProducts as $p): ?>
                        <div class="col">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <span class="badge bg-secondary"><?= sanitize($p['category_name']) ?></span>
                                    <h6 class="mt-2"><?= sanitize($p['name']) ?></h6>
                                    <p class="fw-bold text-warning"><?= formatPrice($p['price']) ?></p>
                                    <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-warning">View Details</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Quick Suggestion Buttons -->
        <div class="mt-4">
            <h5>Popular Queries</h5>
            <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-outline-secondary btn-sm suggestion-btn" onclick="document.querySelector('textarea[name=query]').value=this.textContent">Best phone under $1000</button>
                <button class="btn btn-outline-secondary btn-sm suggestion-btn" onclick="document.querySelector('textarea[name=query]').value=this.textContent">Gaming laptop with RTX</button>
                <button class="btn btn-outline-secondary btn-sm suggestion-btn" onclick="document.querySelector('textarea[name=query]').value=this.textContent">Best wireless headphones</button>
                <button class="btn btn-outline-secondary btn-sm suggestion-btn" onclick="document.querySelector('textarea[name=query]').value=this.textContent">Gift ideas under $100</button>
                <button class="btn btn-outline-secondary btn-sm suggestion-btn" onclick="document.querySelector('textarea[name=query]').value=this.textContent">Best tablet for students</button>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
