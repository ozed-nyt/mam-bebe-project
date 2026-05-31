<?php
// email_config.php - SMTP Configuration
// This file contains all your SMTP settings

// ============================================
// SMTP SERVER SETTINGS
// ============================================

// For Gmail (recommended for testing)
define('SMTP_HOST', 'smtp.gmail.com');      // Gmail SMTP server
define('SMTP_PORT', 587);                    // 587 for TLS, 465 for SSL
define('SMTP_USER', 'imanirambonageofrey@gmail.com'); // YOUR Gmail address
define('SMTP_PASS', 'ahzi jsmr kdwe paro');    // Gmail App Password (16 chars)
define('SMTP_ENCRYPTION', 'tls');            // 'tls' or 'ssl'

// ============================================
// STORE SETTINGS
// ============================================

define('STORE_NAME', 'Mama Bebe Shop');
define('STORE_PHONE', '+250 79 33 555 19');
define('STORE_EMAIL', 'imanirambonageofrey@gmail.com');
define('STORE_ADDRESS', 'Kigali, Rwanda');

// Sender email address (this appears as "from" in emails)
// IMPORTANT: This must be a valid email address with @ symbol
define('FROM_EMAIL', 'imanirambonageofrey@gmail.com');  // FIXED: Added @gmail.com
define('FROM_NAME', 'Mama Bebe Shop');

// Default admin email (used as fallback if session doesn't have email)
define('DEFAULT_ADMIN_EMAIL', 'imanirambonageofrey@gmail.com');  // FIXED: Correct email

// ============================================
// EMAIL TEMPLATE SETTINGS
// ============================================

// Enable/disable email sending (useful for testing)
define('ENABLE_EMAILS', true);  // Set to false to disable all emails

// Log emails to file instead of sending (for debugging)
define('DEBUG_EMAIL_LOG', false);  // If true, saves emails to file instead of sending

// Where to save debug emails
define('DEBUG_EMAIL_PATH', __DIR__ . '/email_debug_logs/');

// ============================================
// FUNCTION TO GET ADMIN EMAIL FROM SESSION
// ============================================

function getAdminEmail() {
    // Start session if not already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Return the logged-in admin's email from session
    if (isset($_SESSION['admin_email']) && !empty($_SESSION['admin_email'])) {
        return $_SESSION['admin_email'];
    }
    
    // Fallback to default admin email
    return DEFAULT_ADMIN_EMAIL;
}

function getAdminName() {
    // Start session if not already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Return the logged-in admin's name from session
    if (isset($_SESSION['admin_name']) && !empty($_SESSION['admin_name'])) {
        return $_SESSION['admin_name'];
    }
    
    // Fallback to store name
    return STORE_NAME;
}
?>