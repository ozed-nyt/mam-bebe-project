<?php
session_start();
include "connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $_SESSION['admin_login_error'] = "Please enter both email and password.";
        header("Location: admin.php");
        exit();
    }
    
    // Check if admin exists with this email
    $sql = "SELECT id, full_name, email, phone, password, role, is_active FROM admin_users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        
        // Check if account is active
        if ($admin['is_active'] == 0) {
            $_SESSION['admin_login_error'] = "Your account has been deactivated. Contact super admin.";
            header("Location: admin.php");
            exit();
        }
        
        // Verify password
        if (password_verify($password, $admin['password'])) {
            // Login successful
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_role'] = $admin['role'];
            $_SESSION['admin_phone'] = $admin['phone'];
            
            // Update last login time
            $update_sql = "UPDATE admin_users SET last_login = NOW() WHERE id = " . $admin['id'];
            mysqli_query($conn, $update_sql);
            
            // Clear any error messages
            unset($_SESSION['admin_login_error']);
            
            // Redirect to admin panel
            header("Location: admin.php");
            exit();
        } else {
            $_SESSION['admin_login_error'] = "Invalid password. Please try again.";
            header("Location: admin.php");
            exit();
        }
    } else {
        $_SESSION['admin_login_error'] = "No admin account found with this email. Please register first.";
        header("Location: admin.php");
        exit();
    }
} else {
    // If someone tries to access this file directly
    header("Location: admin.php");
    exit();
}
?>