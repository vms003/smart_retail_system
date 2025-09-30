<?php
require_once 'includes/config.php';

// Fetch all products with vendor shop name
$stmt = $pdo->prepare('SELECT p.*, v.shop_name as vendor_name FROM products p JOIN vendors v ON p.vendor_id = v.id ORDER BY p.created_at DESC');
$stmt->execute();
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Retail System</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
    /* General body styles */
body {
    font-family: 'Arial', sans-serif;
    background-color: #f5f5f5;
    margin: 0;
    padding: 0;
    color: #333;
}

/* Header/footer styles */
header, footer {
    background-color: #2c3e50;
    color: white;
    padding: 15px 20px;
    text-align: center;
}


/* Home Container */
.home-container {
    max-width: 1200px;
    margin: 30px auto;
    padding: 0 20px;
}

.home-container h2 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 32px;
    color: #222;
}

/* Products Grid */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
}

/* Product Card */
.product-card {
    background-color: #fff;
    border-radius: 10px;
    padding: 15px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}

.product-card img {
    max-width: 100%;
    border-radius: 10px;
    margin-bottom: 15px;
}

.product-card h3 {
    font-size: 20px;
    margin-bottom: 10px;
    color: #222;
}

.product-card p {
    margin-bottom: 8px;
    font-size: 14px;
    color: #555;
}

/* Price and Vendor */
.product-card p strong,
.product-card p span {
    font-weight: 600;
}

/* Buttons */
.product-card form button,
.product-card a button {
    background-color: #28a745;
    color: #fff;
    border: none;
    padding: 10px 15px;
    font-size: 14px;
    border-radius: 5px;
    cursor: pointer;
    transition: background 0.3s;
}

.product-card form button:hover,
.product-card a button:hover {
    background-color: #218838;
}

/* Vendor notice */
.product-card p em {
    font-style: italic;
    color: #888;
}

/* Guest login prompt */
.product-card p a {
    color: #007bff;
    text-decoration: none;
}

.product-card p a:hover {
    text-decoration: underline;
}


/* Responsive tweaks */
@media (max-width: 768px) {


    .home-container h2 {
        font-size: 26px;
    }

    .product-card h3 {
        font-size: 18px;
    }

    .product-card p {
        font-size: 13px;
    }
}

    </style>
</head>
<body>

<?php
// Include header with dynamic nav based on login and role
include 'includes/header.php';
?>

<div class="home-container">
    <?php if (empty($products)): ?>
        <p>No products available currently.</p>
    <?php else: ?>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <?php if ($product['image']): ?>
                        <img src="assets/uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['title']) ?>">
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($product['title']) ?></h3>
                    <p><?= htmlspecialchars($product['description']) ?></p>
                    <p>Price: $<?= number_format($product['price'], 2) ?></p>
                    <p>Vendor: <?= htmlspecialchars($product['vendor_name']) ?></p>

                    <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'customer'): ?>
                        <!-- Customer can add product to cart -->
                        <form method="POST" action="customer/cart.php">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <button type="submit">Add to Cart</button>
                        </form>
                    <?php elseif (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'vendor'): ?>
                        <!-- Vendor cannot add to cart -->
                        <p><em>Vendor cannot purchase products.</em></p>
                    <?php else: ?>
                        <!-- Guests prompt to login -->
                        <p><a href="auth/login.php">Login</a> to purchase</p>
                    <?php endif; ?>

                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>
