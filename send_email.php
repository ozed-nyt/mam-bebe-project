<?php
// send_email.php - Complete Email Sender Class with error checking

// Check if PHPMailer files exist
$phpmailer_path = __DIR__ . '/PHPMailer.php';
$smtp_path = __DIR__ . '/SMTP.php';
$exception_path = __DIR__ . '/Exception.php';

if (!file_exists($phpmailer_path)) {
    die("ERROR: PHPMailer.php not found in " . __DIR__ . "<br>
         Please download PHPMailer from https://github.com/PHPMailer/PHPMailer/archive/refs/heads/master.zip<br>
         Extract and copy PHPMailer.php, SMTP.php, and Exception.php to your project folder.");
}

if (!file_exists($smtp_path)) {
    die("ERROR: SMTP.php not found in " . __DIR__);
}

if (!file_exists($exception_path)) {
    die("ERROR: Exception.php not found in " . __DIR__);
}

require_once $phpmailer_path;
require_once $smtp_path;
require_once $exception_path;
require_once 'email_config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class OrderEmailSender {
    private $mail;
    private $admin_email;
    private $admin_name;
    
    public function __construct() {
        $this->admin_email = getAdminEmail();
        $this->admin_name = getAdminName();
        $this->mail = new PHPMailer(true);
        $this->setupSMTP();
    }
    
    private function setupSMTP() {
        try {
            // Enable verbose debug output (set to 0 for production, 2 for testing)
            $this->mail->SMTPDebug = 0;  // 0 = off, 1 = client messages, 2 = client and server
            
            // SMTP configuration
            $this->mail->isSMTP();
            $this->mail->Host       = SMTP_HOST;
            $this->mail->SMTPAuth   = true;
            $this->mail->Username   = SMTP_USER;
            $this->mail->Password   = SMTP_PASS;
            $this->mail->SMTPSecure = SMTP_ENCRYPTION;
            $this->mail->Port       = SMTP_PORT;
            
            // Sender information
            $this->mail->setFrom(FROM_EMAIL, FROM_NAME);
            
            // Email settings
            $this->mail->isHTML(true);
            $this->mail->CharSet = 'UTF-8';
            
            // Optional: Add reply-to address
            $this->mail->addReplyTo(STORE_EMAIL, STORE_NAME);
            
        } catch (Exception $e) {
            error_log("SMTP Setup Error: " . $this->mail->ErrorInfo);
            if (DEBUG_EMAIL_LOG) {
                $this->writeDebugLog("SMTP Setup Failed: " . $this->mail->ErrorInfo);
            }
        }
    }
    
    // Main function to send all order notifications
    public function sendOrderNotifications($order_id, $customer_name, $customer_phone, $customer_email, $total_amount, $payment_method, $cart_items) {
        if (!ENABLE_EMAILS) {
            $this->writeDebugLog("Emails are disabled. Order #{$order_id} - No emails sent.");
            return ['customer' => false, 'admin' => false, 'message' => 'Emails disabled'];
        }
        
        $results = [];
        
        // 1. Send email to customer (if email provided)
        if (!empty($customer_email) && filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
            $results['customer'] = $this->sendToCustomer($order_id, $customer_name, $customer_phone, $customer_email, $total_amount, $payment_method, $cart_items);
        } else {
            $results['customer'] = false;
            $this->writeDebugLog("Order #{$order_id} - No valid customer email provided.");
        }
        
        // 2. Send email to admin (using logged-in admin's email)
        $results['admin'] = $this->sendToAdmin($order_id, $customer_name, $customer_phone, $customer_email, $total_amount, $payment_method, $cart_items);
        
        return $results;
    }
    
    // Send email to customer
    private function sendToCustomer($order_id, $name, $phone, $email, $total, $method, $items) {
        try {
            if (DEBUG_EMAIL_LOG) {
                $this->writeDebugLog("Preparing customer email for: {$email} (Order #{$order_id})");
                return true; // Simulate success for debugging
            }
            
            $this->mail->clearAddresses();
            $this->mail->addAddress($email, $name);
            $this->mail->Subject = "✅ Order Confirmation #{$order_id} - Thank you from " . STORE_NAME;
            
            $items_html = $this->formatOrderItems($items);
            $total_formatted = number_format($total);
            
            $this->mail->Body = $this->getCustomerEmailTemplate($order_id, $name, $phone, $total_formatted, $method, $items_html);
            $this->mail->AltBody = $this->getCustomerPlainTextTemplate($order_id, $name, $phone, $total_formatted, $method, $items);
            
            $sent = $this->mail->send();
            
            if ($sent) {
                $this->logToDatabase($order_id, $email, 'customer', $this->mail->Subject, $this->mail->Body, 'sent');
                $this->writeDebugLog("Customer email sent successfully to {$email} for Order #{$order_id}");
            }
            
            return $sent;
            
        } catch (Exception $e) {
            $error_msg = "Customer email failed: " . $this->mail->ErrorInfo;
            error_log($error_msg);
            $this->logToDatabase($order_id, $email, 'customer', $this->mail->Subject ?? '', $error_msg, 'failed');
            $this->writeDebugLog($error_msg);
            return false;
        }
    }
    
    // Send email to admin
    private function sendToAdmin($order_id, $customer_name, $customer_phone, $customer_email, $total, $method, $items) {
        try {
            $admin_email = $this->admin_email;
            
            if (DEBUG_EMAIL_LOG) {
                $this->writeDebugLog("Preparing admin email to: {$admin_email} (Order #{$order_id})");
                return true; // Simulate success for debugging
            }
            
            $this->mail->clearAddresses();
            $this->mail->addAddress($admin_email, $this->admin_name);
            
            // Also send to backup admin email if different
            if (DEFAULT_ADMIN_EMAIL != $admin_email) {
                $this->mail->addBCC(DEFAULT_ADMIN_EMAIL, 'Backup Admin');
            }
            
            $this->mail->Subject = "🔔 NEW ORDER #{$order_id} - Action Required - " . STORE_NAME;
            
            $items_html = $this->formatOrderItems($items);
            $total_formatted = number_format($total);
            
            $this->mail->Body = $this->getAdminEmailTemplate($order_id, $customer_name, $customer_phone, $customer_email, $total_formatted, $method, $items_html);
            $this->mail->AltBody = $this->getAdminPlainTextTemplate($order_id, $customer_name, $customer_phone, $customer_email, $total_formatted, $method, $items);
            
            $sent = $this->mail->send();
            
            if ($sent) {
                $this->logToDatabase($order_id, $admin_email, 'admin', $this->mail->Subject, $this->mail->Body, 'sent');
                $this->writeDebugLog("Admin email sent successfully to {$admin_email} for Order #{$order_id}");
            }
            
            return $sent;
            
        } catch (Exception $e) {
            $error_msg = "Admin email failed: " . $this->mail->ErrorInfo;
            error_log($error_msg);
            $this->logToDatabase($order_id, $admin_email, 'admin', $this->mail->Subject ?? '', $error_msg, 'failed');
            $this->writeDebugLog($error_msg);
            return false;
        }
    }
    
    // HTML template for customer
    private function getCustomerEmailTemplate($order_id, $name, $phone, $total, $method, $items_html) {
        $method_display = strtoupper(str_replace('_', ' ', $method));
        $date = date('F j, Y, g:i a');
        
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; margin: 0; padding: 0; background-color: #f9fafb; }
        .container { max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%); color: white; padding: 30px 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 30px; }
        .order-box { background: #f0fdf4; border-left: 4px solid #22c55e; padding: 15px; margin: 20px 0; border-radius: 8px; }
        .items-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .items-table th { background: #f3f4f6; padding: 12px; text-align: left; }
        .items-table td { padding: 12px; border-bottom: 1px solid #e5e7eb; }
        .total { font-size: 20px; font-weight: bold; color: #22c55e; text-align: right; margin-top: 20px; padding-top: 15px; border-top: 2px solid #e5e7eb; }
        .footer { background: #f3f4f6; padding: 20px; text-align: center; font-size: 12px; color: #6b7280; }
        .button { display: inline-block; background: #3498db; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✨ Thank You for Your Order!</h1>
            <p>" . STORE_NAME . "</p>
        </div>
        <div class="content">
            <p>Dear <strong>{$name}</strong>,</p>
            <p>We're excited to confirm that we've received your order and it's being processed.</p>
            
            <div class="order-box">
                <p><strong>📋 Order Number:</strong> #{$order_id}</p>
                <p><strong>📅 Order Date:</strong> {$date}</p>
                <p><strong>💳 Payment Method:</strong> {$method_display}</p>
                <p><strong>📞 Contact Number:</strong> {$phone}</p>
            </div>
            
            <h3>🛍️ Order Summary</h3>
            {$items_html}
            
            <div class="total">
                Total Amount: <span style="font-size: 24px;">{$total} FRW</span>
            </div>
            
            <p>If you have any questions, please don't hesitate to contact us.</p>
            
            <div style="text-align: center;">
                <a href="tel:+250793355519" class="button">📞 Contact Support</a>
            </div>
        </div>
        <div class="footer">
            <p><strong>" . STORE_NAME . "</strong><br>" . STORE_ADDRESS . "<br>Phone: " . STORE_PHONE . "</p>
            <p>© " . date('Y') . " " . STORE_NAME . ". All rights reserved.</p>
        </div>
    </div>
</body>
</html>
HTML;
    }
    
    // HTML template for admin
    private function getAdminEmailTemplate($order_id, $customer_name, $customer_phone, $customer_email, $total, $method, $items_html) {
        $method_display = strtoupper(str_replace('_', ' ', $method));
        $date = date('F j, Y, g:i a');
        
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Order Notification</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; background: #f9fafb; margin: 0; padding: 20px; }
        .container { max-width: 700px; margin: 0 auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%); color: white; padding: 25px; text-align: center; }
        .header h1 { margin: 0; font-size: 28px; }
        .alert-badge { background: #fef3c7; color: #d97706; padding: 8px 16px; border-radius: 20px; display: inline-block; margin-top: 10px; font-weight: bold; }
        .content { padding: 30px; }
        .info-grid { background: #fef3c7; border-left: 4px solid #f59e0b; padding: 15px; margin: 20px 0; border-radius: 8px; }
        .items-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .items-table th { background: #f3f4f6; padding: 12px; text-align: left; }
        .items-table td { padding: 12px; border-bottom: 1px solid #e5e7eb; }
        .total-box { background: #dc2626; color: white; padding: 15px; text-align: center; border-radius: 8px; font-size: 24px; font-weight: bold; margin: 20px 0; }
        .btn { display: inline-block; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: bold; margin: 5px; }
        .btn-primary { background: #3498db; color: white; }
        .footer { background: #f3f4f6; padding: 20px; text-align: center; font-size: 12px; color: #6b7280; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚨 NEW ORDER RECEIVED!</h1>
            <div class="alert-badge">⚠️ ACTION REQUIRED</div>
        </div>
        <div class="content">
            <div class="info-grid">
                <p><strong>🆔 Order Number:</strong> #{$order_id}</p>
                <p><strong>📅 Time:</strong> {$date}</p>
                <p><strong>👤 Customer:</strong> {$customer_name}</p>
                <p><strong>📞 Phone:</strong> {$customer_phone}</p>
                <p><strong>💳 Payment:</strong> {$method_display}</p>
            </div>
            
            <h3>🛍️ Order Items</h3>
            {$items_html}
            
            <div class="total-box">
                TOTAL: {$total} FRW
            </div>
            
            <div style="text-align: center;">
                <a href="admin.php#orders" class="btn btn-primary">📋 View in Admin Panel</a>
            </div>
        </div>
        <div class="footer">
            <p>This is an automated notification from " . STORE_NAME . "</p>
        </div>
    </div>
</body>
</html>
HTML;
    }
    
    // Plain text version for customer
    private function getCustomerPlainTextTemplate($order_id, $name, $phone, $total, $method, $items) {
        $text = "THANK YOU FOR YOUR ORDER!\n\n";
        $text .= "Dear {$name},\n\n";
        $text .= "Order #{$order_id}\n";
        $text .= "Total: {$total} FRW\n\n";
        $text .= "Items:\n";
        
        foreach ($items as $item) {
            $qty = $item['quantity'] ?? 1;
            $text .= "- {$item['name']} x{$qty} = " . number_format($item['price'] * $qty) . " FRW\n";
        }
        
        $text .= "\nThank you for shopping with " . STORE_NAME . "!\n";
        return $text;
    }
    
    // Plain text version for admin
    private function getAdminPlainTextTemplate($order_id, $customer_name, $customer_phone, $customer_email, $total, $method, $items) {
        $text = "🚨 NEW ORDER #{$order_id}\n\n";
        $text .= "Customer: {$customer_name}\n";
        $text .= "Phone: {$customer_phone}\n";
        $text .= "Total: {$total} FRW\n\n";
        $text .= "Items:\n";
        
        foreach ($items as $item) {
            $qty = $item['quantity'] ?? 1;
            $text .= "- {$item['name']} x{$qty} = " . number_format($item['price'] * $qty) . " FRW\n";
        }
        
        $text .= "\nACTION REQUIRED: Process this order immediately!\n";
        return $text;
    }
    
    // Format order items as HTML table
    private function formatOrderItems($items) {
        if (empty($items)) {
            return "<p>No items in order.</p>";
        }
        
        $html = "<table class='items-table' border='0' cellpadding='10' cellspacing='0'>
                    <thead>
                        <tr><th>Product</th><th>Qty</th><th>Unit Price</th><th>Total</th></tr>
                    </thead>
                    <tbody>";
        
        foreach ($items as $item) {
            $qty = isset($item['quantity']) ? (int)$item['quantity'] : 1;
            $price = (int)$item['price'];
            $total = $price * $qty;
            
            $html .= "<tr>
                        <td><strong>" . htmlspecialchars($item['name']) . "</strong></td>
                        <td style='text-align:center'>{$qty}</td>
                        <td style='text-align:right'>" . number_format($price) . " FRW</td>
                        <td style='text-align:right'>" . number_format($total) . " FRW</td>
                      </tr>";
        }
        
        $html .= "    </tbody>
                  </table>";
        
        return $html;
    }
    
    // Log email to database
    private function logToDatabase($order_id, $recipient_email, $recipient_type, $subject, $message, $status) {
        global $conn;
        
        if (!isset($conn) || !$conn) {
            include_once 'connect.php';
            global $conn;
        }
        
        if (!$conn) return;
        
        $create_table = "CREATE TABLE IF NOT EXISTS email_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_id INT NOT NULL,
            recipient_email VARCHAR(255),
            recipient_type VARCHAR(20),
            email_subject TEXT,
            email_content LONGTEXT,
            status VARCHAR(20),
            sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        mysqli_query($conn, $create_table);
        
        $escaped_email = mysqli_real_escape_string($conn, $recipient_email);
        $escaped_subject = mysqli_real_escape_string($conn, $subject);
        $escaped_message = mysqli_real_escape_string($conn, $message);
        
        $sql = "INSERT INTO email_logs (order_id, recipient_email, recipient_type, email_subject, email_content, status) 
                VALUES ($order_id, '$escaped_email', '$recipient_type', '$escaped_subject', '$escaped_message', '$status')";
        
        mysqli_query($conn, $sql);
    }
    
    // Write debug information to log file
    private function writeDebugLog($message) {
        if (!DEBUG_EMAIL_LOG) return;
        
        if (!is_dir(DEBUG_EMAIL_PATH)) {
            mkdir(DEBUG_EMAIL_PATH, 0755, true);
        }
        
        $log_file = DEBUG_EMAIL_PATH . 'email_debug_' . date('Y-m-d') . '.log';
        $timestamp = date('Y-m-d H:i:s');
        file_put_contents($log_file, "[{$timestamp}] {$message}\n", FILE_APPEND);
    }
    
    // Test SMTP connection
    public function testConnection() {
        try {
            $this->mail->smtpConnect();
            $this->mail->smtpClose();
            return ['success' => true, 'message' => 'SMTP connection successful!'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $this->mail->ErrorInfo];
        }
    }
}

// If this file is accessed directly, run a test
if (basename($_SERVER['PHP_SELF']) == 'send_email.php') {
    session_start();
    echo "<h2>📧 Email System Test</h2>";
    echo "<p>Project folder: " . __DIR__ . "</p>";
    
    // Check if PHPMailer files exist
    echo "<h3>File Check:</h3>";
    $files = ['PHPMailer.php', 'SMTP.php', 'Exception.php'];
    foreach ($files as $file) {
        if (file_exists(__DIR__ . '/' . $file)) {
            echo "<p style='color:green'>✅ $file found</p>";
        } else {
            echo "<p style='color:red'>❌ $file missing - Please download PHPMailer</p>";
        }
    }
    
    echo "<h3>SMTP Test:</h3>";
    $tester = new OrderEmailSender();
    $test = $tester->testConnection();
    
    if ($test['success']) {
        echo "<p style='color:green'>✅ " . $test['message'] . "</p>";
        echo "<p>Admin email: " . getAdminEmail() . "</p>";
    } else {
        echo "<p style='color:red'>❌ " . $test['message'] . "</p>";
        echo "<p>Please check your SMTP settings in email_config.php</p>";
    }
}
?>