<?php
require_once '../includes/config.php';

// Restrict to vendors only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'vendor') {
    header('Location: ../auth/login.php');
    exit;
}

$vendor_id = $_SESSION['vendor']['id'];

// Handle product deletion
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $stmt_delete = $pdo->prepare('DELETE FROM products WHERE id = ? AND vendor_id = ?');
    $stmt_delete->execute([$delete_id, $vendor_id]);
    header('Location: products_list.php');
    exit;
}

// Fetch all vendor products
$stmt = $pdo->prepare('SELECT * FROM products WHERE vendor_id = ? ORDER BY created_at DESC');
$stmt->execute([$vendor_id]);
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Products - Vendor Dashboard</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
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

        /* Vendor Products List Container */
.vendor-products-list-container {
    max-width: 900px;
    margin: 40px auto;
    padding: 30px;
    background: #f8f9fa;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

/* Heading */
.vendor-products-list-container h2 {
    font-size: 26px;
    margin-bottom: 20px;
    color: #2c3e50;
    text-align: center;
}

/* Add New Product Button */
.vendor-products-list-container .btn {
    display: inline-block;
    margin-bottom: 20px;
    padding: 12px 18px;
    background-color: #3498db;
    color: #fff;
    font-weight: 600;
    border-radius: 6px;
    text-decoration: none;
    transition: background 0.3s ease, transform 0.2s ease;
}

.vendor-products-list-container .btn:hover {
    background-color: #2980b9;
    transform: translateY(-2px);
}

/* Table Styling */
.vendor-products-list-container table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.vendor-products-list-container table th,
.vendor-products-list-container table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.vendor-products-list-container table th {
    background-color: #3498db;
    color: #fff;
    font-weight: 600;
    border-radius: 6px 6px 0 0;
}

.vendor-products-list-container table tr:nth-child(even) {
    background-color: #f1f1f1;
}

.vendor-products-list-container table tr:hover {
    background-color: #e0e0e0;
}

/* Action Links */
.vendor-products-list-container table a {
    color: #3498db;
    text-decoration: none;
    font-weight: 500;
    margin-right: 8px;
}

.vendor-products-list-container table a:hover {
    text-decoration: underline;
}

/* Price formatting with ₹ */
.vendor-products-list-container table td:nth-child(2)::before {
    content: "₹";
}

/* Responsive Design */
@media (max-width: 768px) {
    .vendor-products-list-container {
        padding: 20px;
        margin: 20px;
    }
    .vendor-products-list-container h2 {
        font-size: 22px;
    }
    .vendor-products-list-container .btn {
        font-size: 14px;
        padding: 10px 14px;
    }
    .vendor-products-list-container table th,
    .vendor-products-list-container table td {
        padding: 10px 8px;
    }
}

    </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="vendor-products-list-container">
    <h2>My Products</h2>
    <a href="products_add.php" class="btn">Add New Product</a>

```
<?php if(empty($products)): ?>
    <p>No products found. <a href="products_add.php">Add a new product</a></p>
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
            <td><?= number_format($product['price'],2) ?></td>
            <td><?= $product['stock'] ?></td>
            <td>
                <a href="products_edit.php?id=<?= $product['id'] ?>">Edit</a> |
                <a href="products_list.php?delete=<?= $product['id'] ?>" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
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
