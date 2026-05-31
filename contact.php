<?php
include "connect.php";

$alert_message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));
    $created_at = date("Y-m-d H:i:s");

    if (!empty($name) && !empty($email) && !empty($message)) {
        $sql = "INSERT INTO contact_messages (name, email, message, created_at) VALUES ('$name', '$email', '$message', '$created_at')";
        
        if (mysqli_query($conn, $sql)) {
            $alert_message = "<script>alert('Message sent successfully! Thank you.');</script>";
        } else {
            $alert_message = "<script>alert('Database error: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        $alert_message = "<script>alert('Please fill all fields');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Mama Bebe Shop</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/jpg" href="download.jpg">
</head>
<body class="mamawe">
<?php echo $alert_message; ?>

<header class="header">
    <div class="logo-container">
        <img src="download.jpg" alt="Mama Bebe Shop Logo" class="logo">
        <h1><a href="index.php">Mama Bebe Shop</a></h1>
    </div>
    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart (<span id="cart-count">0</span>)</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<section class="contact-section">
    <h2>Contact Us</h2>

    <div class="contact-container">
        <div class="contact-info">
            <h3>Get in Touch</h3>
            <p><strong>Phone:</strong> +250 79 33 555 19</p>
            <p><strong>Email:</strong> geofreyimanirambona@gmail.com</p>
            <p><strong>Location:</strong> Kigali, Rwanda</p>
        </div>

        <div class="contact-form">
            <h3>Send Message</h3>
            <!-- FIXED: Added standard form actions targeting database strings -->
            <form action="contact.php" method="POST">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <textarea name="message" placeholder="Your Message" rows="6" required></textarea>
                <button type="submit" name="send_message" class="submit-btn">Send Message</button>
            </form>
        </div>
    </div>
</section>

<footer class="footer">
    <p>© 2026 Mama Bebe Shop • Kigali, Rwanda</p>
    <p>Contact: +250 79 33 555 19 • geofreyimanirambona@gmail.com</p>
    <marquee behavior="" direction="">mama bebe shop we are happy for you enjoy your day's with us!!</marquee>
    <nav style="margin-top: 15px;">
        <a href="products.php" style="color: #38bdf8; text-decoration: none; font-weight: bold;">See our new products!</a>
    </nav>
</footer>

<script src="script.js"></script>
</body>
</html>
