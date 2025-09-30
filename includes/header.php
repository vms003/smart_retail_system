<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Smart Retail System</title>
    <link rel="stylesheet" href="/smart_retail_system/assets/css/styles.css">
    <style>
/* Header Container */
header {
    background-color: #2c3e50;
    color: #fff;
    padding: 20px 15px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

/* Site Title */
header h1 {
    margin: 0 0 10px 0;
    font-size: 28px;
    font-weight: 700;
    color: #ecf0f1;
    letter-spacing: 1px;
}

/* Navigation Bar */
header nav {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 15px;
}

/* Navigation Links */
header nav a {
    color: #ecf0f1;
    text-decoration: none;
    font-weight: 500;
    padding: 8px 12px;
    border-radius: 4px;
    transition: all 0.3s ease;
}

/* Hover Effect for Links */
header nav a:hover {
    background-color: #3498db;
    color: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    text-decoration: none;
}

/* Responsive for smaller screens */
@media (max-width: 600px) {
    header h1 {
        font-size: 22px;
    }
    header nav {
        flex-direction: column;
        gap: 10px;
    }
}

    </style>
</head>
<body>
<header>
    <h1>Smart Retail System</h1>
    <nav>
        <a href="/smart_retail_system/index.php">Home</a>

        <?php if(isset($_SESSION['user'])): ?>
            <?php if($_SESSION['user']['role'] === 'customer'): ?>
                <a href="/smart_retail_system/customer/cart.php">Cart</a>
                <!-- <a href="/smart_retail_system/customer/checkout.php">Checkout</a> -->
                <a href="/smart_retail_system/customer/orders.php">My Orders</a>
            <?php elseif($_SESSION['user']['role'] === 'vendor'): ?>
                <a href="/smart_retail_system/vendor/dashboard.php">Dashboard</a>
                <a href="/smart_retail_system/vendor/orders.php">Orders Request</a>
                <a href="/smart_retail_system/vendor/products_add.php">Add Product</a>
                <a href="/smart_retail_system/vendor/products_list.php">My Products</a>
            <?php endif; ?>
            <a href="/smart_retail_system/auth/logout.php">Logout</a>
        <?php else: ?>
            <a href="/smart_retail_system/auth/login.php">Login</a>
            <a href="/smart_retail_system/auth/register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>
