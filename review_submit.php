<?php
require_once '../includes/config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'customer') {
    header('Location: ../auth/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $rating = $_POST['rating'];
    $comment = trim($_POST['comment']);

    if ($rating < 1 || $rating > 5 || empty($comment)) {
        $_SESSION['review_error'] = 'Please provide a valid rating and comment.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)');
        $stmt->execute([$product_id, $_SESSION['user']['id'], $rating, $comment]);
        $_SESSION['review_success'] = 'Review submitted successfully!';
    }

    header('Location: ../product.php?id=' . $product_id);
    exit;
} else {
    header('Location: ../index.php');
    exit;
}
?>
