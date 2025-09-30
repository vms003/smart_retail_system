<?php
require_once '../includes/config.php';

// Restrict to vendors only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'vendor') {
    header('Location: ../auth/login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: products_list.php');
    exit;
}

$product_id = $_GET['id'];
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? AND vendor_id = ?');
$stmt->execute([$product_id, $_SESSION['vendor']['id']]);
$product = $stmt->fetch();

if (!$product) {
    exit('Product not found or you do not have permission to edit it.');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    if (empty($title) || empty($price) || empty($stock)) {
        $error = 'Please fill in all required fields.';
    } else {
        $image = $product['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], '../assets/uploads/' . $image);
        }

        $stmt_update = $pdo->prepare('UPDATE products SET title = ?, description = ?, price = ?, stock = ?, image = ? WHERE id = ? AND vendor_id = ?');
        $stmt_update->execute([$title, $description, $price, $stock, $image, $product_id, $_SESSION['vendor']['id']]);

        $success = 'Product updated successfully!';
        $stmt->execute([$product_id, $_SESSION['vendor']['id']]);
        $product = $stmt->fetch();
    }
}
?>

<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Vendor Dashboard</title>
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

        /* Vendor Edit Product Container */
.vendor-edit-product-container {
    max-width: 700px;
    margin: 40px auto;
    padding: 30px;
    background: #f8f9fa;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

/* Heading */
.vendor-edit-product-container h2 {
    font-size: 26px;
    margin-bottom: 20px;
    color: #2c3e50;
    text-align: center;
}

/* Error and Success Messages */
.vendor-edit-product-container .error {
    background-color: #f8d7da;
    color: #842029;
    padding: 12px 15px;
    border-radius: 5px;
    margin-bottom: 15px;
    text-align: center;
    border: 1px solid #f5c2c7;
}

.vendor-edit-product-container .success {
    background-color: #d1e7dd;
    color: #0f5132;
    padding: 12px 15px;
    border-radius: 5px;
    margin-bottom: 15px;
    text-align: center;
    border: 1px solid #badbcc;
}

/* Form Styling */
.vendor-edit-product-container form {
    display: flex;
    flex-direction: column;
}

.vendor-edit-product-container label {
    margin: 12px 0 5px;
    font-weight: 600;
    color: #34495e;
}

.vendor-edit-product-container input[type="text"],
.vendor-edit-product-container input[type="number"],
.vendor-edit-product-container input[type="file"],
.vendor-edit-product-container textarea,
.vendor-edit-product-container select {
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 16px;
    width: 100%;
    box-sizing: border-box;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.vendor-edit-product-container input:focus,
.vendor-edit-product-container textarea:focus,
.vendor-edit-product-container select:focus {
    border-color: #2c3e50;
    box-shadow: 0 0 5px rgba(44,62,80,0.2);
    outline: none;
}

.vendor-edit-product-container textarea {
    resize: vertical;
    min-height: 100px;
}

/* Product Image Preview */
.vendor-edit-product-container img {
    border: 1px solid #ccc;
    border-radius: 5px;
    margin-bottom: 10px;
}

/* Submit Button */
.vendor-edit-product-container button {
    margin-top: 20px;
    padding: 12px;
    background-color: #3498db;
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
}

.vendor-edit-product-container button:hover {
    background-color: #2980b9;
    transform: translateY(-2px);
}

/* Responsive Design */
@media (max-width: 768px) {
    .vendor-edit-product-container {
        padding: 20px;
        margin: 20px;
    }
    .vendor-edit-product-container h2 {
        font-size: 22px;
    }
    .vendor-edit-product-container button {
        font-size: 15px;
        padding: 10px;
    }
}

    </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="vendor-edit-product-container">
    <h2>Edit Product</h2>
    <?php if($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <?php if($success): ?><p class="success"><?= htmlspecialchars($success) ?></p><?php endif; ?>

```
<form method="POST" action="" enctype="multipart/form-data">
    <label for="title">Product Title:</label>
    <input type="text" name="title" id="title" value="<?= htmlspecialchars($product['title']) ?>" required>

    <label for="description">Description:</label>
    <textarea name="description" id="description"><?= htmlspecialchars($product['description']) ?></textarea>

    <label for="price">Price:</label>
    <input type="number" step="0.01" name="price" id="price" value="<?= $product['price'] ?>" required>

    <label for="stock">Stock:</label>
    <input type="number" name="stock" id="stock" value="<?= $product['stock'] ?>" required>

    <label for="image">Product Image:</label>
    <?php if($product['image']): ?><img src="../assets/uploads/<?= $product['image'] ?>" alt="Product Image" style="width:100px;display:block;margin-bottom:5px;"><?php endif; ?>
    <input type="file" name="image" id="image" accept="image/*">

    <button type="submit">Update Product</button>
</form>
```

</div>

<?php include '../includes/footer.php'; ?>

</body>
</html>
