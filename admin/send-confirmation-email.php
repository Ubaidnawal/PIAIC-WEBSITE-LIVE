<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/mail.php';

$order_id = $_GET['order_id'] ?? '';
if (!$order_id) { die('Missing order ID'); }

$stmt = $pdo->prepare("SELECT * FROM orders WHERE order_id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();
if (!$order) { die('Order not found'); }

$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();

$sent = send_order_confirmation($order, $items);

if ($sent) {
    $_SESSION['success_message'] = "Confirmation email sent to " . htmlspecialchars($order['email']);
} else {
    $pass = defined('GMAIL_APP_PASSWORD') ? GMAIL_APP_PASSWORD : '';
    if (empty($pass)) {
        $_SESSION['error_message'] = "Gmail App Password not set. Open includes/config.php and paste your 16-character Gmail App Password. Get one at: https://myaccount.google.com/apppasswords";
    } else {
        $_SESSION['error_message'] = "Failed to send email. Gmail rejected the password — it may be incorrect or expired. Generate a new App Password at: https://myaccount.google.com/apppasswords";
    }
}

header("Location: order-details.php?order_id=" . urlencode($order_id));
exit;
