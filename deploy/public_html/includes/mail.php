<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/PHPMailer.php';
require_once __DIR__ . '/SMTP.php';
require_once __DIR__ . '/Exception.php';

function send_order_confirmation($order, $items, $from_name = 'PVA Fast', $from_email = 'pvafast947@gmail.com', $smtp_password = '') {
    $mail = new PHPMailer(true);

    try {
        if (empty($smtp_password)) {
            $smtp_password = defined('GMAIL_APP_PASSWORD') ? GMAIL_APP_PASSWORD : '';
        }

        // Server settings
        $mail->SMTPDebug = defined('SMTP_DEBUG') && SMTP_DEBUG ? SMTP::DEBUG_SERVER : SMTP::DEBUG_OFF;
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $from_email;
        $mail->Password   = $smtp_password;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom($from_email, $from_name);
        $mail->addAddress($order['email'], $order['customer_name']);
        $mail->addReplyTo($from_email, $from_name);

        // Content
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Subject = "Order Confirmed - {$order['order_id']}";

        $customer = htmlspecialchars($order['customer_name']);
        $order_id = htmlspecialchars($order['order_id']);

        $items_html = '';
        $total = 0;
        foreach ($items as $item) {
            $name = htmlspecialchars($item['product_name']);
            $price = number_format($item['product_price'], 2);
            $qty = (int)$item['quantity'];
            $sub = number_format($item['subtotal'], 2);
            $items_html .= "<tr><td style='padding:8px 12px;border-bottom:1px solid #eee;'>$name</td><td style='padding:8px 12px;border-bottom:1px solid #eee;text-align:center;'>$$price</td><td style='padding:8px 12px;border-bottom:1px solid #eee;text-align:center;'>$qty</td><td style='padding:8px 12px;border-bottom:1px solid #eee;text-align:right;'>$$sub</td></tr>";
            $total += $item['subtotal'];
        }

        $mail->Body = "
        <!DOCTYPE html>
        <html>
        <head><meta charset='UTF-8'></head>
        <body style='margin:0;padding:0;background:#f4f2ef;font-family:Arial,sans-serif;'>
            <table width='100%' style='max-width:600px;margin:20px auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.08);'>
                <tr><td style='background:#023b45;padding:24px 30px;text-align:center;'>
                    <h1 style='color:#fff;margin:0;font-size:22px;'>Order Confirmed &#10003;</h1>
                    <p style='color:rgba(255,255,255,0.8);margin:8px 0 0;font-size:14px;'>#$order_id</p>
                </td></tr>
                <tr><td style='padding:30px;'>
                    <p style='font-size:16px;color:#333;'>Dear <strong>$customer</strong>,</p>
                    <p style='font-size:14px;color:#555;line-height:1.6;'>Your order has been confirmed and is being processed. Here are your order details:</p>
                    <table width='100%' style='border-collapse:collapse;margin:16px 0;'>
                        <tr style='background:#f8f6f4;'><td style='padding:10px 12px;font-weight:600;color:#023b45;'>Product</td><td style='padding:10px 12px;font-weight:600;color:#023b45;text-align:center;'>Price</td><td style='padding:10px 12px;font-weight:600;color:#023b45;text-align:center;'>Qty</td><td style='padding:10px 12px;font-weight:600;color:#023b45;text-align:right;'>Subtotal</td></tr>
                        $items_html
                    </table>
                    <hr style='border:none;border-top:2px solid #eee;margin:16px 0;'>
                    <p style='font-size:18px;font-weight:700;color:#023b45;text-align:right;margin:0;'>Total: \$" . number_format($total, 2) . "</p>
                    <hr style='border:none;border-top:1px solid #eee;margin:20px 0;'>
                    <p style='font-size:14px;color:#555;line-height:1.6;'><strong style='color:#023b45;'>Shipping:</strong><br>" . htmlspecialchars($order['address']) . ", " . htmlspecialchars($order['city']) . ", " . htmlspecialchars($order['country'] ?? '') . "</p>
                    <p style='font-size:14px;color:#888;margin-top:20px;'>If you have any questions, reply to this email or contact our support team.</p>
                    <p style='font-size:14px;color:#888;'>Thank you for your order!</p>
                </td></tr>
                <tr><td style='background:#023b45;padding:16px 30px;text-align:center;'>
                    <p style='color:rgba(255,255,255,0.6);font-size:12px;margin:0;'>PVA Fast — Premium Account Services</p>
                </td></tr>
            </table>
        </body>
        </html>";

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("PHPMailer Error: " . $mail->ErrorInfo);
        return false;
    }
}
