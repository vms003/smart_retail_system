<footer>
    <div class="footer-content">
        <p>&copy; 2025 Smart Retail System. All rights reserved.</p>
        <nav>
            <a href="/smart_retail_system/index.php">Home</a>
            <?php if(isset($_SESSION['user'])): ?>
                <?php if($_SESSION['user']['role'] === 'customer'): ?>
                    <a href="/smart_retail_system/customer/cart.php">Cart</a>
                    <a href="/smart_retail_system/customer/orders.php">My Orders</a>
                <?php elseif($_SESSION['user']['role'] === 'vendor'): ?>
                    <a href="/smart_retail_system/vendor/dashboard.php">Dashboard</a>
                    <a href="/smart_retail_system/vendor/products_list.php">My Products</a>
                <?php endif; ?>
                <a href="/smart_retail_system/auth/logout.php">Logout</a>
            <?php else: ?>
                <a href="/smart_retail_system/auth/login.php">Login</a>
                <a href="/smart_retail_system/auth/register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</footer>

<style>
footer {
    background-color: #2c3e50;
    color: #fff;
    padding: 25px 20px;
    text-align: center;
    font-size: 14px;
    border-top: 3px solid #3498db;
}

footer .footer-content {
    max-width: 1000px;
    margin: 0 auto;
}

footer p {
    margin: 5px 0 15px 0;
    color: #ecf0f1;
}

footer nav {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
}

footer nav a {
    color: #ecf0f1;
    text-decoration: none;
    font-weight: 500;
    padding: 5px 10px;
    transition: all 0.3s ease;
    border-radius: 4px;
}

footer nav a:hover {
    background-color: #3498db;
    color: #fff;
    text-decoration: none;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

/* Responsive */
@media (max-width: 600px) {
    footer nav {
        flex-direction: column;
        gap: 10px;
    }
    footer {
        padding: 20px 10px;
    }
}

</style>
