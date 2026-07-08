<?php
require_once 'config/database.php';
require_once 'config/session.php';
require_once 'classes/Rating.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$product_id = $_POST['product_id'] ?? 0;
$rating = $_POST['rating'] ?? 0;

if (!$product_id || !$rating || $rating < 1 || $rating > 5) {
    header("Location: product_detail.php?id=" . $product_id);
    exit();
}

$rating_obj = new Rating($conn);
$result = $rating_obj->rateProduct($_SESSION['user_id'], $product_id, $rating);

if ($result['success']) {
    $_SESSION['message'] = $result['message'];
    $_SESSION['message_type'] = 'success';
} else {
    $_SESSION['message'] = $result['message'];
    $_SESSION['message_type'] = 'danger';
}

header("Location: product_detail.php?id=" . $product_id);
?>
