<?php
require_once '../includes/config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'] ?? 'customer';

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'All fields are required.';
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $email, $hash, $role]);
            $user_id = $pdo->lastInsertId();

            // If vendor, create vendor record
            if ($role === 'vendor') {
                $pdo->prepare('INSERT INTO vendors (user_id, shop_name) VALUES (?, ?)')->execute([$user_id, $name . "'s Shop"]);
            }

            header('Location: login.php?register=success');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Smart Retail</title>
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

/* Auth container */
.auth-container {
    max-width: 400px;
    margin: 50px auto;
    background-color: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.auth-container h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #2c3e50;
}

/* Form styles */
.auth-container form {
    display: flex;
    flex-direction: column;
}

.auth-container label {
    margin-bottom: 5px;
    font-weight: bold;
    color: #555;
}

.auth-container input,
.auth-container select {
    padding: 10px 12px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 16px;
    transition: 0.3s;
}

.auth-container input:focus,
.auth-container select:focus {
    border-color: #3498db;
    outline: none;
}

/* Button */
.auth-container button {
    padding: 12px;
    background-color: #3498db;
    color: white;
    font-size: 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}

.auth-container button:hover {
    background-color: #2980b9;
}

/* Links */
.auth-container p {
    text-align: center;
    margin-top: 15px;
}

.auth-container a {
    color: #3498db;
    text-decoration: none;
    font-weight: bold;
}

.auth-container a:hover {
    text-decoration: underline;
}

/* Success and error messages */
.success {
    background-color: #d4edda;
    color: #155724;
    border-left: 5px solid #28a745;
    padding: 10px;
    margin-bottom: 20px;
    border-radius: 5px;
}

.error {
    background-color: #f8d7da;
    color: #721c24;
    border-left: 5px solid #dc3545;
    padding: 10px;
    margin-bottom: 20px;
    border-radius: 5px;
}

/* Responsive */
@media (max-width: 480px) {
    .auth-container {
        margin: 20px;
        padding: 20px;
    }

    .auth-container input,
    .auth-container select,
    .auth-container button {
        font-size: 14px;
    }
}

</style>
<body>
<?php include '../includes/header.php'; ?>

<div class="auth-container">
    <h2>Create Your Account</h2>

    <?php if($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if(isset($_GET['register']) && $_GET['register'] === 'success'): ?>
        <p class="success">Registration successful! Please login.</p>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="name">Full Name:</label>
        <input type="text" name="name" id="name" placeholder="Enter your full name" required>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" placeholder="Enter your email" required>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" placeholder="Create a password" required>

        <label for="role">Register As:</label>
        <select name="role" id="role">
            <option value="customer">Customer</option>
            <option value="vendor">Vendor</option>
        </select>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
