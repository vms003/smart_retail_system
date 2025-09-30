<?php
require_once '../includes/config.php';

// Restrict to vendors only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'vendor') {
    header('Location: ../auth/login.php');
    exit;
}

$vendor_id = $_SESSION['vendor']['id'];

// Handle approve/reject actions for individual items
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['item_id'])) {
    $action = $_POST['action']; // 'approve' or 'reject'
    $item_id = (int)$_POST['item_id'];

    if (in_array($action, ['approve', 'reject'])) {
        $stmt_update = $pdo->prepare('
            UPDATE order_items 
            SET status = ? 
            WHERE id = ? AND product_id IN (SELECT id FROM products WHERE vendor_id = ?)
        ');
        $stmt_update->execute([$action, $item_id, $vendor_id]);

        // Refresh page to show updated status
        header("Location: orders.php");
        exit;
    }
}

// Fetch all order items for this vendor
$stmt = $pdo->prepare('
    SELECT oi.id AS item_id, oi.order_id, oi.product_id, oi.quantity, oi.price, oi.status,
           o.user_id, o.created_at,
           p.title, u.name AS customer_name
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    JOIN products p ON oi.product_id = p.id
    JOIN users u ON o.user_id = u.id
    WHERE p.vendor_id = ?
    ORDER BY o.created_at DESC
');
$stmt->execute([$vendor_id]);
$order_items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Vendor Orders - Smart Retail</title>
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

    /* Vendor Orders Container */
.vendor-orders-container {
    max-width: 1100px;
    margin: 30px auto;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

/* Heading */
.vendor-orders-container h2 {
    font-size: 26px;
    margin-bottom: 20px;
    color: #2c3e50;
}

/* Individual Order Card */
.order-card {
    background: #fff;
    padding: 20px;
    margin-bottom: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.05);
}

.order-card h3 {
    font-size: 20px;
    margin-bottom: 8px;
    color: #34495e;
}

.order-card p {
    margin: 5px 0;
    color: #555;
}

/* Table Styling */
.order-card table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    border-radius: 8px;
    overflow: hidden;
    background: #fff;
}

.order-card table th,
.order-card table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.order-card table th {
    background-color: #2c3e50;
    color: #fff;
}

.order-card table tr:hover {
    background-color: #ecf0f1;
}

/* Action Buttons */
.order-card button {
    padding: 6px 12px;
    margin: 0 3px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: 500;
    transition: background 0.3s ease, transform 0.2s ease;
}

.order-card button[name="action"][value="approve"] {
    background-color: #2ecc71;
    color: #fff;
}

.order-card button[name="action"][value="approve"]:hover {
    background-color: #27ae60;
    transform: translateY(-2px);
}

.order-card button[name="action"][value="reject"] {
    background-color: #e74c3c;
    color: #fff;
}

.order-card button[name="action"][value="reject"]:hover {
    background-color: #c0392b;
    transform: translateY(-2px);
}

/* Status Display */
.order-card td:last-child {
    text-align: center;
}

/* Responsive Table */
@media (max-width: 768px) {
    .order-card table, 
    .order-card table th, 
    .order-card table td {
        display: block;
        width: 100%;
    }
    .order-card table tr {
        margin-bottom: 15px;
        border-bottom: 2px solid #ddd;
    }
    .order-card table td {
        text-align: right;
        padding-left: 50%;
        position: relative;
    }
    .order-card table td::before {
        content: attr(data-label);
        position: absolute;
        left: 15px;
        width: 45%;
        font-weight: 600;
        text-align: left;
    }
}

</style>
<body>
<?php include '../includes/header.php'; ?>

<div class="vendor-orders-container">
    <h2>Orders for Your Products</h2>

    <?php if (empty($order_items)): ?>
        <p>No orders found for your products.</p>
    <?php else: ?>
        <?php
        // Group items by order
        $orders_grouped = [];
        foreach ($order_items as $item) {
            $orders_grouped[$item['order_id']]['info'] = [
                'customer_name' => $item['customer_name'],
                'created_at' => $item['created_at'],
                'order_id' => $item['order_id'],
            ];
            $orders_grouped[$item['order_id']]['items'][] = $item;
        }

        foreach ($orders_grouped as $order):
            $info = $order['info'];
            $items = $order['items'];
        ?>
        <div class="order-card">
            <h3>Order #<?= $info['order_id'] ?></h3>
            <p>Customer: <?= htmlspecialchars($info['customer_name']) ?></p>
            <p>Placed on: <?= $info['created_at'] ?></p>

            <table>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['title']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td>₹<?= number_format($item['price'], 2) ?></td>
                    <td><?= ucfirst($item['status']) ?></td>
                    <td>
                        <?php if($item['status'] === 'pending'): ?>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="item_id" value="<?= $item['item_id'] ?>">
                            <button type="submit" name="action" value="approve">Accept</button>
                            <button type="submit" name="action" value="reject">Reject</button>
                        </form>
                        <?php else: ?>
                            <?= ucfirst($item['status']) ?>
                        <?php endif; ?>
                    </td>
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
