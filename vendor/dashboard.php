<?php
require_once '../includes/config.php';

// Restrict to vendors only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'vendor') {
    header('Location: ../auth/login.php');
    exit;
}

$vendor_id = $_SESSION['vendor']['id'] ?? 0;

// Fetch vendor products
$stmt = $pdo->prepare('SELECT * FROM products WHERE vendor_id = ? ORDER BY created_at DESC');
$stmt->execute([$vendor_id]);
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Dashboard - Smart Retail</title>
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

    /* Vendor Dashboard Container */
.vendor-dashboard-container {
    max-width: 1100px;
    margin: 30px auto;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

/* Heading */
.vendor-dashboard-container h2 {
    font-size: 26px;
    margin-bottom: 20px;
    color: #2c3e50;
}

/* Add Product Button */
.vendor-dashboard-container .btn {
    display: inline-block;
    margin-bottom: 20px;
    padding: 10px 20px;
    background-color: #3498db;
    color: #fff;
    font-weight: 500;
    text-decoration: none;
    border-radius: 5px;
    transition: background 0.3s ease, transform 0.2s ease;
}

.vendor-dashboard-container .btn:hover {
    background-color: #2980b9;
    transform: translateY(-2px);
}

/* Table Styling */
.vendor-dashboard-container table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
}

.vendor-dashboard-container table th,
.vendor-dashboard-container table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.vendor-dashboard-container table th {
    background-color: #2c3e50;
    color: #fff;
}

.vendor-dashboard-container table tr:hover {
    background-color: #ecf0f1;
}

/* Action Links */
.vendor-dashboard-container table a {
    color: #3498db;
    text-decoration: none;
    margin: 0 5px;
    font-weight: 500;
}

.vendor-dashboard-container table a:hover {
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 768px) {
    .vendor-dashboard-container table, 
    .vendor-dashboard-container table th, 
    .vendor-dashboard-container table td {
        display: block;
        width: 100%;
    }
    .vendor-dashboard-container table tr {
        margin-bottom: 15px;
        border-bottom: 2px solid #ddd;
    }
    .vendor-dashboard-container table td {
        text-align: right;
        padding-left: 50%;
        position: relative;
    }
    .vendor-dashboard-container table td::before {
        content: attr(data-label);
        position: absolute;
        left: 15px;
        width: 45%;
        padding-left: 15px;
        font-weight: 600;
        text-align: left;
    }
}

</style>
<body>
<?php include '../includes/header.php'; ?>

<div class="vendor-dashboard-container">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?></h2>
    <a href="products_add.php" class="btn">Add New Product</a>

```
<h3>Your Products</h3>
<?php if(empty($products)): ?>
    <p>You have no products yet. <a href="products_add.php">Add one now</a></p>
<?php else: ?>
    <table>
        <tr>
            <th>Title</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
        <?php foreach($products as $product): ?>
        <tr>
            <td><?= htmlspecialchars($product['title']) ?></td>
            <td>₹<?= number_format($product['price'],2) ?></td>
            <td><?= $product['stock'] ?></td>
            <td>
                <a href="products_edit.php?id=<?= $product['id'] ?>">Edit</a> |
                <a href="products_list.php?delete=<?= $product['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
```

</div>

<?php include '../includes/footer.php'; ?>

</body>
</html>
