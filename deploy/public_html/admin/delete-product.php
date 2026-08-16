<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
require_once 'includes/permissions.php';
require_role(3, 'products.php'); // Admin+
if (!csrf_verify($_GET['token'] ?? null)) {
    $_SESSION['error_message'] = 'Invalid security token. Please try again.';
    header('Location: products.php');
    exit;
}
$id = $_GET['id'] ?? 0;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
}
header('Location: products.php');
exit;
?>