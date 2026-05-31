<?php
session_start();
include "connect.php";

// Check if admin is logged in
$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

$message_alert = "";

// Handle Form Submission to save a product (only if logged in)
if ($is_logged_in && isset($_POST['add'])) {
    $product_name = mysqli_real_escape_string($conn, trim($_POST['product_name']));
    $product_price = mysqli_real_escape_string($conn, trim($_POST['product_price']));
    $product_description = mysqli_real_escape_string($conn, trim($_POST['product_description']));
    $product_image = 'download (1).jpg';

    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if (!empty($_FILES['product_image']['name']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $imageName = basename($_FILES['product_image']['name']);
        $imageExt = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png'];
        $allowedTypes = ['image/jpeg', 'image/png'];

        $fileType = mime_content_type($_FILES['product_image']['tmp_name']);
        if (in_array($imageExt, $allowedExt, true) && in_array($fileType, $allowedTypes, true)) {
            $imageName = preg_replace('/[^A-Za-z0-9_\.-]/', '_', $imageName);
            $targetFile = $uploadDir . time() . '_' . $imageName;

            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $targetFile)) {
                $product_image = $targetFile;
            } else {
                $message_alert = "<p style='color:red; text-align:center;'>Image upload failed. Using default image.</p>";
            }
        } else {
            $message_alert = "<p style='color:red; text-align:center;'>Only JPG and PNG images are allowed. Using default image.</p>";
        }
    }

    $created_at = date("Y-m-d H:i:s");

    $sql = "INSERT INTO product (product_name, product_price, product_image, product_description, created_at) VALUES 
            ('$product_name', '$product_price', '$product_image', '$product_description', '$created_at')";

    if (mysqli_query($conn, $sql)) {
        $message_alert = "<p style='color:green; text-align:center;'>Product added successfully to database.</p>";
    } else {
        $message_alert = "<p style='color:red; text-align:center;'>Database error: " . mysqli_error($conn) . "</p>";
    }
}

// Handle deletion from database (only if logged in)
if ($is_logged_in && isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    $delete_sql = "DELETE FROM product WHERE id = $delete_id";
    mysqli_query($conn, $delete_sql);
    header("Location: admin.php");
    exit();
}

// Pull fresh database products to display down below
$sql_select = "SELECT * FROM product ORDER BY created_at DESC";
$result_select = mysqli_query($conn, $sql_select);
$db_products = [];
if ($result_select) {
    while ($row = mysqli_fetch_assoc($result_select)) {
        $db_products[] = $row;
    }
}

// Fetch incoming customer orders directly out of your tracking engine
$sql_orders = "SELECT * FROM customer_orders ORDER BY created_at DESC";
$result_orders = mysqli_query($conn, $sql_orders);
$db_orders = [];
if ($result_orders) {
    while ($row = mysqli_fetch_assoc($result_orders)) {
        $db_orders[] = $row;
    }
}

// Fetch incoming contact messages directly out of the database
$sql_msg = "SELECT * FROM contact_messages ORDER BY created_at DESC";
$result_msg = mysqli_query($conn, $sql_msg);
$db_messages = [];
if ($result_msg) {
    while ($row = mysqli_fetch_assoc($result_msg)) {
        $db_messages[] = $row;
    }
}

// Get login error message if any
$login_error = isset($_SESSION['admin_login_error']) ? $_SESSION['admin_login_error'] : '';
unset($_SESSION['admin_login_error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Admin - Mama Bebe Shop</title>
    <link rel="stylesheet" href="style.css"/>
    <link rel="icon" type="image/jpg" href="download.jpg"/>
    <style>
        .admin-login-card {
            max-width: 400px;
            margin: 50px auto;
        }
        .admin-login-card input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
        }
        .admin-login-card input:focus {
            outline: none;
            border-color: #3498db;
        }
        .login-error {
            background: #fee;
            color: #c33;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid #c33;
        }
        .register-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }
        .admin-info {
            background: #f8f9fa;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 14px;
        }
        .admin-info strong {
            color: #3498db;
        }
    </style>
</head>
<body class="wowe">
    <header class="mujyosi">
        <div class="mama">
            <img src="download.jpg" alt="mama bebe shop" class="oshakur"/>
            <h1><a href="index.php">Mama Bebe Shop</a></h1>
        </div>
        <nav>
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="cart.php">Cart (<span id="cart-count">0</span>)</a>
            <a href="contact.php">Contact</a>
        </nav>
    </header>

    <div class="admin-section">
        <div class="admin-container">
            <?php echo $message_alert; ?>

            <!-- Login Screen -->
            <div id="login-screen" class="admin-card admin-login-card" style="<?php echo $is_logged_in ? 'display:none;' : 'display:block;'; ?>">
                <h2 style="text-align: center;">Admin Login</h2>
                
                <?php if ($login_error): ?>
                    <div class="login-error"><?php echo htmlspecialchars($login_error); ?></div>
                <?php endif; ?>
                
                <form action="admin_login_handler.php" method="POST">
                    <input type="email" name="email" placeholder="Email Address" required autocomplete="email" />
                    <input type="password" name="password" placeholder="Password" required autocomplete="current-password" />
                    <button type="submit" class="cta-button" style="width: 100%;">Login</button>
                </form>
                
                <div class="register-link">
                    Don't have an admin account? <a href="admin_registration.php">Register here</a>
                </div>
                
                <p style="font-size:0.85rem; text-align:center; margin-top:15px; color:#999;">
                    <i>Contact super admin if you forgot your password</i>
                </p>
            </div>

            <!-- Admin Dashboard -->
            <div id="admin-dashboard" class="admin-card" style="<?php echo $is_logged_in ? 'display:block;' : 'display:none;'; ?>">
                <div class="admin-header">
                    <h2>Admin Panel</h2>
                    <div style="display: flex; gap: 15px; align-items: center;">
                        <div class="admin-info">
                            👋 Welcome, <strong><?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></strong><br>
                            📧 <?php echo htmlspecialchars($_SESSION['admin_email'] ?? ''); ?>
                        </div>
                        <a href="admin_logout.php" class="logout-btn" style="background: #e74c3c; color: white; padding: 8px 16px; text-decoration: none; border-radius: 6px;">Logout</a>
                    </div>
                </div>

                <div class="admin-form-container">
                    <div class="admin-card admin-mini-card">
                        <h3>Add New Product</h3>
                        <form action="admin.php" method="post" enctype="multipart/form-data">
                            <input id="product-name" name="product_name" placeholder="Product Name" required>
                            <input id="product-price" name="product_price" type="number" placeholder="Price (FRW)" required>
                            <input id="product-image-file" name="product_image" type="file" accept="image/png, image/jpeg">
                            <div id="preview" class="image-preview">
                                <img id="preview-img" alt="Preview">
                                <small id="preview-text">No image selected</small>
                            </div>
                            <textarea id="product-desc" name="product_description" placeholder="Description (optional)" rows="3"></textarea>
                            <button name="add" type="submit" class="cta-button">Add Product</button>
                        </form>
                    </div>

                    <div class="admin-card admin-mini-card">
                        <h3>Current Products (<span><?php echo count($db_products); ?></span>)</h3>
                        <div id="admin-product-list">
                            <?php if (count($db_products) === 0): ?>
                                <p>No products yet.</p>
                            <?php else: ?>
                                <?php foreach ($db_products as $p): ?>
                                    <div class="admin-product-item">
                                        <div class="product-summary">
                                            <img src="<?php echo htmlspecialchars($p['product_image']); ?>" alt="Product">
                                            <div>
                                                <strong><?php echo htmlspecialchars($p['product_name']); ?></strong>
                                                <p><?php echo number_format($p['product_price']); ?> FRW</p>
                                            </div>
                                        </div>
                                        <a href="admin.php?delete_id=<?php echo $p['id']; ?>" onclick="return confirm('Are you sure you want to delete this product?')" class="delete-btn">Delete</a>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="admin-card admin-panel-section">
                    <h3>Incoming Customer Orders (<span id="order-count"><?php echo count($db_orders); ?></span>)</h3>
                    <div id="admin-orders-list" class="admin-list-section">
                        <?php if (count($db_orders) === 0): ?>
                            <p>No customer orders placed yet.</p>
                        <?php else: ?>
                            <?php foreach ($db_orders as $ord): ?>
                                <div class="admin-order-item">
                                    <div class="order-meta">
                                        <strong>Order ID: #<?php echo htmlspecialchars($ord['order_id']); ?></strong>
                                        <span>Customer: <?php echo htmlspecialchars($ord['buyer_name']); ?></span>
                                    </div>
                                    <div class="order-date"><?php echo htmlspecialchars($ord['created_at']); ?></div>
                                    <div class="order-details">
                                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($ord['buyer_phone']); ?></p>
                                        <p><strong>Payment:</strong> <?php echo strtoupper(str_replace('_', ' ', htmlspecialchars($ord['payment_method']))); ?></p>
                                        <p><strong>Total:</strong> <?php echo number_format($ord['total_amount']); ?> FRW</p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="admin-card admin-panel-section">
                    <h3>Inbox Messages (<span id="message-count"><?php echo count($db_messages); ?></span>)</h3>
                    <div id="admin-messages-list" class="admin-list-section">
                        <?php if (count($db_messages) === 0): ?>
                            <p>No messages yet.</p>
                        <?php else: ?>
                            <?php foreach ($db_messages as $msg): ?>
                                <div class="admin-message-item">
                                    <div class="message-header">
                                        <strong><?php echo htmlspecialchars($msg['name']); ?></strong>
                                        <span><?php echo htmlspecialchars($msg['email']); ?></span>
                                        <span><?php echo htmlspecialchars($msg['created_at']); ?></span>
                                    </div>
                                    <p><?php echo nl2br(htmlspecialchars($msg['message'])); ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    const imageInput = document.getElementById('product-image-file');
    if (imageInput) {
        imageInput.onchange = e => {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = ev => {
                const img = document.getElementById('preview-img');
                img.src = ev.target.result;
                img.style.display = 'block';
                document.getElementById('preview-text').style.display = 'none';
            };
            reader.readAsDataURL(file);
        };
    }
    </script>
    
    <footer class="footer" style="border-radius: 2.2em;">
        <p>© 2026 Mama Bebe Shop • Kigali, Rwanda</p>
        <p>Contact: +250 79 33 555 19 • geofreyimanirambona@gmail.com</p>
        <marquee behavior="" direction="">mama bebe shop we are happy for you enjoy your day's with us!!</marquee>
    </footer>
</body>
</html>