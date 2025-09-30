<?php
require_once '../includes/config.php';

// Restrict to customers only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'customer') {
    header('Location: ../auth/login.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    header('Location: cart.php');
    exit;
}

// Fetch products
$placeholders = implode(',', array_fill(0, count($cart), '?'));
$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute(array_keys($cart));
$items = $stmt->fetchAll();

$total = 0;
foreach ($items as &$item) {
    $item['quantity'] = $cart[$item['id']];
    $total += $item['price'] * $item['quantity'];
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        // Insert order
        $stmt_order = $pdo->prepare('INSERT INTO orders (user_id, total_amount) VALUES (?, ?)');
        $stmt_order->execute([$_SESSION['user']['id'], $total]);
        $order_id = $pdo->lastInsertId();

        // Insert order items with status 'pending'
        $stmt_item = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, price, status) VALUES (?, ?, ?, ?, ?)');
        $stmt_update_stock = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');

        foreach ($items as $item) {
            $stmt_item->execute([$order_id, $item['id'], $item['quantity'], $item['price'], 'pending']);
            $stmt_update_stock->execute([$item['quantity'], $item['id']]);
        }

        $pdo->commit();
        unset($_SESSION['cart']);
        $success = 'Order placed successfully! Each item is pending vendor approval.';
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = 'Failed to place order: ' . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - Smart Retail</title>
<link rel="stylesheet" href="../assets/css/styles.css">
</head>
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


/* Checkout container */
.checkout-container {
    max-width: 900px;
    margin: 50px auto;
    background-color: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.checkout-container h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #2c3e50;
}

.checkout-container h3 {
    margin-bottom: 15px;
    color: #2c3e50;
}

/* Table */
.checkout-container table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

.checkout-container th,
.checkout-container td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.checkout-container th {
    background-color: #f8f8f8;
    font-weight: bold;
    color: #555;
}

.checkout-container tr:hover {
    background-color: #f1f1f1;
}

/* Buttons */
.checkout-container button {
    background-color: #3498db;
    color: #fff;
    padding: 12px 20px;
    font-size: 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 10px;
}

.checkout-container button:hover {
    background-color: #2980b9;
}

/* Success and error messages */
.checkout-container .success {
    background-color: #dff0d8;
    color: #3c763d;
    padding: 15px;
    border-radius: 6px;
    margin-bottom: 20px;
}

.checkout-container .error {
    background-color: #f2dede;
    color: #a94442;
    padding: 15px;
    border-radius: 6px;
    margin-bottom: 20px;
}

/* Total amount */
.checkout-container p {
    font-size: 18px;
    font-weight: bold;
    text-align: right;
    margin-top: 10px;
}

/* Links */
.checkout-container a {
    text-decoration: none;
    color: #3498db;
    font-weight: bold;
}

.checkout-container a:hover {
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 768px) {
    .checkout-container {
        margin: 20px;
        padding: 20px;
    }

    .checkout-container table,
    .checkout-container th,
    .checkout-container td {
        font-size: 14px;
    }

    .checkout-container button {
        font-size: 14px;
        padding: 10px 16px;
    }
}

</style>
<body>
<?php include '../includes/header.php'; ?>

<div class="checkout-container">
    <h2>Checkout</h2>

    <?php if ($success): ?>
        <p class="success"><?= htmlspecialchars($success) ?></p>
        <p><a href="../index.php">Continue Shopping</a></p>
    <?php elseif ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php else: ?>
        <h3>Order Summary</h3>
        <table>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['title']) ?></td>
                <td>₹<?= number_format($item['price'], 2) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td>₹<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                <td>Pending</td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p><strong>Total: ₹<?= number_format($total, 2) ?></strong></p>
        <form method="POST">
            <button type="submit">Place Order</button>
        </form>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
