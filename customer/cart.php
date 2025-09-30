<?php
require_once '../includes/config.php';

// Restrict to customers only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'customer') {
    header('Location: ../auth/login.php');
    exit;
}

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle adding product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    $_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + 1;
    header('Location: cart.php');
    exit;
}

// Handle quantity update or remove
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update'], $_POST['quantity']) && is_array($_POST['quantity'])) {
        foreach ($_POST['quantity'] as $id => $qty) {
            $id = (int)$id;
            $qty = (int)$qty;
            if ($qty <= 0) {
                unset($_SESSION['cart'][$id]);
            } else {
                $_SESSION['cart'][$id] = $qty;
            }
        }
    } elseif (isset($_POST['remove'])) {
        $remove_id = (int)$_POST['remove'];
        unset($_SESSION['cart'][$remove_id]);
    }
}

$cart = $_SESSION['cart'];
$items = [];
$total = 0;

if ($cart) {
    $placeholders = implode(',', array_fill(0, count($cart), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute(array_keys($cart));
    $items = $stmt->fetchAll();
    foreach ($items as &$item) {
        $item['quantity'] = $cart[$item['id']];
        $total += $item['price'] * $item['quantity'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shopping Cart - Smart Retail</title>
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


/* Cart container */
.cart-container {
    max-width: 900px;
    margin: 50px auto;
    background-color: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.cart-container h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #2c3e50;
}

/* Cart table */
.cart-container table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

.cart-container th,
.cart-container td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.cart-container th {
    background-color: #f8f8f8;
    font-weight: bold;
    color: #555;
}

.cart-container tr:hover {
    background-color: #f1f1f1;
}

/* Quantity input */
.cart-container input[type="number"] {
    width: 60px;
    padding: 6px 8px;
    border-radius: 5px;
    border: 1px solid #ccc;
    text-align: center;
}

/* Buttons */
.cart-container button,
.cart-container .checkout-btn {
    padding: 10px 18px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
    margin-right: 10px;
    transition: 0.3s;
}

.cart-container button {
    background-color: #e74c3c; /* remove button */
    color: #fff;
}

.cart-container button:hover {
    background-color: #c0392b;
}

.cart-container .checkout-btn {
    background-color: #3498db;
    color: #fff;
    text-decoration: none;
}

.cart-container .checkout-btn:hover {
    background-color: #2980b9;
}

/* Total amount */
.cart-container p {
    font-size: 18px;
    font-weight: bold;
    text-align: right;
    margin-top: 10px;
}

/* Links */
.cart-container a {
    text-decoration: none;
    color: #3498db;
}

.cart-container a:hover {
    text-decoration: underline;
}

/* Empty cart message */
.cart-container p a {
    color: #3498db;
    font-weight: bold;
}

/* Responsive */
@media (max-width: 768px) {
    .cart-container {
        margin: 20px;
        padding: 20px;
    }

    .cart-container table,
    .cart-container th,
    .cart-container td {
        font-size: 14px;
    }

    .cart-container input[type="number"] {
        width: 50px;
    }

    .cart-container button,
    .cart-container .checkout-btn {
        font-size: 14px;
        padding: 8px 12px;
    }
}

</style>
<body>
<?php include '../includes/header.php'; ?>

<div class="cart-container">
    <h2>Your Shopping Cart</h2>
    <?php if (empty($items)): ?>
        <p>Your cart is empty. <a href="../index.php">Shop now</a></p>
    <?php else: ?>
    <form method="POST">
        <table>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['title']) ?></td>
                <td>₹<?= number_format($item['price'],2) ?></td>
                <td><input type="number" name="quantity[<?= $item['id'] ?>]" value="<?= $item['quantity'] ?>" min="1"></td>
                <td>₹<?= number_format($item['price'] * $item['quantity'],2) ?></td>
                <td><button type="submit" name="remove" value="<?= $item['id'] ?>">Remove</button></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p><strong>Total: ₹<?= number_format($total,2) ?></strong></p>
        <!-- <button type="submit" name="update">Update Cart</button> -->
        <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
    </form>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
