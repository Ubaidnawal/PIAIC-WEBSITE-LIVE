<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
require_once 'includes/permissions.php';
require_role(3, 'orders.php'); // Admin+

if (!csrf_verify($_GET['token'] ?? null)) {
    $_SESSION['error_message'] = 'Invalid security token. Please try again.';
    header('Location: orders.php');
    exit;
}

$order_id = $_GET['order_id'] ?? '';
if ($order_id) {
    // Delete order items first
    $stmt = $pdo->prepare("DELETE FROM order_items WHERE order_id = ?");
    $stmt->execute([$order_id]);
    $stmt = $pdo->prepare("DELETE FROM orders WHERE order_id = ?");
    $stmt->execute([$order_id]);
}
header('Location: orders.php');
exit;
?>