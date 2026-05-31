<?php
session_start();
include "connect.php";

// Only allow logged-in admins
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin.php");
    exit();
}

$query = "SELECT * FROM email_logs ORDER BY sent_at DESC LIMIT 50";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Email Logs</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .logs-container { max-width: 1000px; margin: 50px auto; padding: 20px; }
        .log-card { background: white; border-radius: 12px; margin-bottom: 20px; padding: 20px; }
        .log-header { background: #f0fdf4; padding: 10px; margin: -20px -20px 15px -20px; border-radius: 12px 12px 0 0; }
        .status-sent { color: green; font-weight: bold; }
        .status-failed { color: red; }
        details summary { cursor: pointer; color: #2563eb; margin: 10px 0; }
        pre { background: #f1f5f9; padding: 10px; border-radius: 8px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="logs-container">
        <h1>📧 Email Notification Logs</h1>
        <a href="admin.php" style="display: inline-block; margin-bottom: 20px;">← Back to Admin</a>
        
        <?php if (mysqli_num_rows($result) == 0): ?>
            <p>No emails sent yet.</p>
        <?php else: ?>
            <?php while($log = mysqli_fetch_assoc($result)): ?>
                <div class="log-card">
                    <div class="log-header">
                        <strong>Order #<?php echo $log['order_id']; ?></strong> | 
                        To: <?php echo htmlspecialchars($log['recipient_email']); ?> | 
                        Type: <?php echo ucfirst($log['recipient_type']); ?> | 
                        Status: <span class="status-<?php echo $log['status']; ?>"><?php echo strtoupper($log['status']); ?></span>
                    </div>
                    <p><strong>Subject:</strong> <?php echo htmlspecialchars($log['email_subject']); ?></p>
                    <p><strong>Sent:</strong> <?php echo $log['sent_at']; ?></p>
                    
                    <details>
                        <summary>📄 View Full Email Content</summary>
                        <pre><?php echo htmlspecialchars(substr($log['email_content'], 0, 3000)); ?></pre>
                    </details>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</body>
</html>