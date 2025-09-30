<?php
require_once '../includes/config.php';

// Restrict to customers only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'customer') {
    header('Location: ../auth/login.php');
    exit;
}

// Fetch all orders for this customer
$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['user']['id']]);
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Orders - Smart Retail</title>
<link rel="stylesheet" href="../assets/css/styles.css">
</head>
<style>
/* ===== General Body & Container ===== */
body {
    font-family: 'Arial', sans-serif;
    background-color: #f9f9f9;
    margin: 0;
    padding: 0;
    color: #333;
}

.orders-container {
    max-width: 1000px;
    margin: 50px auto;
    padding: 30px 25px;
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

.orders-container h2 {
    text-align: center;
    font-size: 32px;
    color: #2c3e50;
    margin-bottom: 35px;
}

/* ===== Order Card ===== */
.order-card {
    background-color: #fdfdfd;
    padding: 25px;
    margin-bottom: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    transition: transform 0.3s, box-shadow 0.3s;
}

.order-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}

.order-card h3 {
    margin-bottom: 12px;
    color: #34495e;
    font-size: 22px;
}

.order-card p {
    margin: 6px 0;
    color: #555;
    font-size: 15px;
}

/* ===== Table ===== */
.order-card table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    font-size: 14px;
}

.order-card th,
.order-card td {
    padding: 12px 15px;
    border-bottom: 1px solid #e0e0e0;
    text-align: left;
}

.order-card th {
    background-color: #f4f6f8;
    font-weight: 600;
    color: #2c3e50;
}

.order-card tr:hover {
    background-color: #f1f5f9;
}

/* ===== Links ===== */
.orders-container a {
    text-decoration: none;
    color: #3498db;
    font-weight: 500;
}

.orders-container a:hover {
    text-decoration: underline;
}

/* ===== Status Styling ===== */
.order-card td {
    text-transform: capitalize;
}

.order-card td.status-pending {
    color: #e67e22;
    font-weight: bold;
}

.order-card td.status-approved {
    color: #27ae60;
    font-weight: bold;
}

.order-card td.status-rejected {
    color: #c0392b;
    font-weight: bold;
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
    .orders-container {
        margin: 20px;
        padding: 20px;
    }

    .order-card h3 {
        font-size: 20px;
    }

    .order-card table, .order-card th, .order-card td {
        font-size: 13px;
    }
}

</style>
<body>
<?php include '../includes/header.php'; ?>

<div class="orders-container">
    <h2>My Orders</h2>

    <?php if (empty($orders)): ?>
        <p>You have no orders yet. <a href="../index.php">Shop now</a></p>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <div class="order-card">
                <h3>Order #<?= $order['id'] ?> - <?= ucfirst($order['status']) ?></h3>
                <p>Placed on: <?= $order['created_at'] ?></p>
                <p>Total Amount: ₹<?= number_format($order['total_amount'], 2) ?></p>

                <?php
                // Fetch order items with item-level status
                $stmt_items = $pdo->prepare('
                    SELECT oi.*, p.title
                    FROM order_items oi
                    JOIN products p ON oi.product_id = p.id
                    WHERE oi.order_id = ?
                ');
                $stmt_items->execute([$order['id']]);
                $items = $stmt_items->fetchAll();
                ?>

                <table>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Status</th>
                    </tr>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['title']) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>₹<?= number_format($item['price'], 2) ?></td>
<td class="status-<?= strtolower($item['status']) ?>"><?= ucfirst($item['status']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
