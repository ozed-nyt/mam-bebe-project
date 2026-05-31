<?php
include "connect.php";
require_once "send_email.php";

// Accept incoming raw JSON data
$json_data = file_get_contents('php://input');
$order_data = json_decode($json_data, true);

if ($order_data) {
    $buyer_name = mysqli_real_escape_string($conn, trim($order_data['name']));
    $buyer_phone = mysqli_real_escape_string($conn, trim($order_data['phone']));
    $buyer_email = mysqli_real_escape_string($conn, trim($order_data['email'] ?? ''));
    $payment_method = mysqli_real_escape_string($conn, $order_data['method']);
    $total_amount = (int)$order_data['total'];
    $cart_items = $order_data['cart'];
    $created_at = date("Y-m-d H:i:s");

    // Validation
    if (empty($buyer_name) || empty($buyer_phone) || empty($cart_items)) {
        echo json_encode(["status" => "error", "message" => "Please fill all required fields."]);
        exit();
    }
    
    if (!empty($buyer_email) && !filter_var($buyer_email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "Please enter a valid email address."]);
        exit();
    }
    
    // Insert into customer_orders
    $order_sql = "INSERT INTO customer_orders (buyer_name, buyer_phone, payment_method, total_amount, created_at) 
                  VALUES ('$buyer_name', '$buyer_phone', '$payment_method', '$total_amount', '$created_at')";
    
    if (mysqli_query($conn, $order_sql)) {
        $new_order_id = mysqli_insert_id($conn);
        
        // Insert order items
        foreach ($cart_items as &$item) {
            $p_name = mysqli_real_escape_string($conn, $item['name']);
            $p_price = (int)$item['price'];
            $p_qty = (int)($item['quantity'] ?? 1);
            
            $item_sql = "INSERT INTO order_items (order_id, product_name, product_price, quantity) 
                         VALUES ($new_order_id, '$p_name', $p_price, $p_qty)";
            mysqli_query($conn, $item_sql);
        }
        
        // Send email notifications
        $email_status = "";
        $email_sent_admin = false;
        $email_sent_customer = false;
        
        try {
            $emailSender = new OrderEmailSender();
            $emailResult = $emailSender->sendOrderNotifications(
                $new_order_id,
                $buyer_name,
                $buyer_phone,
                $buyer_email,
                $total_amount,
                $payment_method,
                $cart_items
            );
            
            $email_sent_admin = $emailResult['admin'] ?? false;
            $email_sent_customer = $emailResult['customer'] ?? false;
            
            if ($email_sent_admin && $email_sent_customer) {
                $email_status = " Email confirmation sent to both you and the customer!";
            } elseif ($email_sent_admin) {
                $email_status = " Admin notified, but customer email failed.";
            } elseif ($email_sent_customer) {
                $email_status = " Customer notified, but admin email failed.";
            } else {
                $email_status = " Email notification had issues, but order is saved.";
            }
            
        } catch (Exception $e) {
            error_log("Email error for order #{$new_order_id}: " . $e->getMessage());
            $email_status = " Order saved, but email notification encountered an error.";
        }
        
        echo json_encode([
            "status" => "success", 
            "order_id" => $new_order_id,
            "message" => "Order #{$new_order_id} placed successfully!{$email_status}"
        ]);
        
    } else {
        echo json_encode(["status" => "error", "message" => "Database error: " . mysqli_error($conn)]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid order data received."]);
}
?>