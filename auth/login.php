<?php
require_once '../includes/config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Please fill in both fields.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            $_SESSION['user'] = $user;

            // Role-based redirection
            if ($user['role'] === 'vendor') {
                $vd = $pdo->prepare('SELECT * FROM vendors WHERE user_id = ? LIMIT 1');
                $vd->execute([$user['id']]);
                $_SESSION['vendor'] = $vd->fetch();
                header('Location: ../vendor/dashboard.php');
                exit;
            } else {
                header('Location: ../index.php');
                exit;
            }
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Smart Retail</title>
<link rel="stylesheet" href="../assets/css/styles.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>

body {
    font-family: 'Arial', sans-serif;
    background-color: #f5f5f5;
    margin: 0;
    padding: 0;
    color: #333;
}

header, footer {
    background-color: #2c3e50;
    color: white;
    padding: 15px 20px;
    text-align: center;
}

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

.auth-container form {
    display: flex;
    flex-direction: column;
}

.auth-container label {
    margin-bottom: 5px;
    font-weight: bold;
    color: #555;
}

.auth-container input {
    padding: 10px 12px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 16px;
    transition: 0.3s;
}

.auth-container input:focus {
    border-color: #3498db;
    outline: none;
}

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
    .auth-container button {
        font-size: 14px;
    }
}

</style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="auth-container">
    <h2><i class="fa-solid fa-lock"></i> Login</h2>

    <?php if($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="input-icon">
            <i class="fa-solid fa-envelope"></i>
            <input type="email" name="email" id="email" placeholder="Email" required>
        </div>

        <div class="input-icon">
            <i class="fa-solid fa-key"></i>
            <input type="password" name="password" id="password" placeholder="Password" required>
        </div>

        <button type="submit"><i class="fa-solid fa-right-to-bracket"></i> Login</button>
    </form>

    <p>Don't have an account? <a href="register.php">Register here</a></p>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
