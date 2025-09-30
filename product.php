<?php
require_once 'includes/config.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$product_id = $_GET['id'];
$stmt = $pdo->prepare('SELECT p.*, v.name as vendor_name FROM products p JOIN vendors v ON p.vendor_id = v.id WHERE p.id = ?');
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    exit('Product not found.');
}

// Handle adding review
$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user']) && $_SESSION['user']['role'] === 'customer') {
    $rating = $_POST['rating'];
    $comment = trim($_POST['comment']);
    if ($rating < 1 || $rating > 5) {
        $error = 'Invalid rating.';
    } else {
        $stmt_review = $pdo->prepare('INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)');
        $stmt_review->execute([$product_id, $_SESSION['user']['id'], $rating, $comment]);
        $success = 'Review submitted successfully!';
    }
}

// Fetch reviews
$stmt_reviews = $pdo->prepare('SELECT r.*, u.name as customer_name FROM reviews r JOIN customers u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.created_at DESC');
$stmt_reviews->execute([$product_id]);
$reviews = $stmt_reviews->fetchAll();
?>

<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['title']) ?> - Smart Retail</title>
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

        /* Product Details Container */
.product-details-container {
    max-width: 800px;
    margin: 40px auto;
    padding: 0 20px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    padding: 30px;
}

/* Product Title */
.product-details-container h2 {
    font-size: 28px;
    color: #2c3e50;
    margin-bottom: 20px;
    text-align: center;
}

/* Product Image */
.product-details-container img {
    max-width: 100%;
    height: 300px;
    object-fit: cover;
    border-radius: 10px;
    display: block;
    margin: 0 auto 20px;
}

/* Product Description */
.product-details-container p {
    font-size: 16px;
    color: #555;
    margin-bottom: 12px;
}

/* Price with ₹ */
.product-details-container p:nth-of-type(2)::before {
    content: "₹";
    margin-right: 2px;
    font-weight: 600;
}

/* Vendor Name */
.product-details-container p:nth-of-type(3) {
    font-style: italic;
    font-size: 14px;
    color: #888;
}

/* Review Form */
.product-details-container form {
    margin-top: 20px;
    background: #f9f9f9;
    padding: 15px 20px;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

.product-details-container form label {
    display: block;
    margin: 10px 0 5px;
    font-weight: 600;
}

.product-details-container form input[type="number"],
.product-details-container form textarea {
    width: 100%;
    padding: 8px 10px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    box-sizing: border-box;
}

.product-details-container form textarea {
    resize: vertical;
    min-height: 80px;
}

.product-details-container form button {
    background-color: #3498db;
    color: #fff;
    border: none;
    padding: 10px 16px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    transition: background 0.3s ease, transform 0.2s ease;
}

.product-details-container form button:hover {
    background-color: #2980b9;
    transform: translateY(-2px);
}

/* Success & Error Messages */
.product-details-container .success {
    color: #27ae60;
    font-weight: 600;
    margin: 10px 0;
}

.product-details-container .error {
    color: #e74c3c;
    font-weight: 600;
    margin: 10px 0;
}

/* Reviews List */
.product-details-container h3 {
    margin-top: 30px;
    font-size: 20px;
    color: #34495e;
}

.product-details-container ul {
    list-style: none;
    padding: 0;
    margin-top: 10px;
}

.product-details-container ul li {
    padding: 10px 15px;
    background: #f5f5f5;
    margin-bottom: 10px;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.05);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .product-details-container h2 {
        font-size: 24px;
    }

    .product-details-container img {
        height: 250px;
    }

    .product-details-container form button {
        width: 100%;
    }
}

    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="product-details-container">
    <h2><?= htmlspecialchars($product['title']) ?></h2>
    <?php if($product['image']): ?><img src="assets/uploads/<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['title']) ?>"><?php endif; ?>
    <p><?= htmlspecialchars($product['description']) ?></p>
    <p>Price: $<?= number_format($product['price'],2) ?></p>
    <p>Vendor: <?= htmlspecialchars($product['vendor_name']) ?></p>

```
<?php if(isset($_SESSION['user']) && $_SESSION['user']['role'] === 'customer'): ?>
    <form method="POST" action="product.php?id=<?= $product_id ?>">
        <label>Rating (1-5):</label>
        <input type="number" name="rating" min="1" max="5" required>
        <label>Comment:</label>
        <textarea name="comment" required></textarea>
        <button type="submit">Submit Review</button>
    </form>
<?php endif; ?>

<?php if($success): ?><p class="success"><?= htmlspecialchars($success) ?></p><?php endif; ?>
<?php if($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<h3>Reviews</h3>
<?php if(empty($reviews)): ?>
    <p>No reviews yet.</p>
<?php else: ?>
    <ul>
        <?php foreach($reviews as $review): ?>
            <li><strong><?= htmlspecialchars($review['customer_name']) ?></strong> rated <?= $review['rating'] ?>/5<br><?= htmlspecialchars($review['comment']) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
```

</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>
