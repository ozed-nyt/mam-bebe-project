<?php
include 'connect.php';

$sql = "SELECT * FROM product ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Query error: " . mysqli_error($conn));
}

$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="img/jpg" href="download (1).jpg">
    <title>All Products</title>
</head>
<body>
    <header class="header">
        <div class="logo-container">
         <img src="download.jpg" alt="mama bebe shop" class="logo"/>
         <h1><a href="index.php">Mama Bebe Shop</a></h1>
        </div>
        <!-- FIXED: Removed the extra duplicate nav tag here -->
        <nav>
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="cart.php">Cart (<span id="cart-count">0</span>)</a>
            <a href="contact.php">Contact</a>
        </nav>
    </header>
    
    <section class="hero small-hero">
        <h2>All Products you never seen you can found it here!!</h2>
    </section>
    
    <div class="search-container">
        <input type="search" id="search" placeholder=" 🔍  Search products..." oninput="filterProducts()"/>
    </div>
    
    <div class="products-grid" id="products-grid">
        <?php if (count($products) === 0): ?>
            <p>No products available.</p>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="<?php echo htmlspecialchars($product['product_image'] ?: 'download (1).jpg'); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>" loading="lazy"/>
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
                        <p class="price"><?php echo number_format($product['product_price']); ?> FRW</p>
                        <button class="add-to-cart" onclick="addToCart('<?php echo str_replace("'", "\\'", htmlspecialchars($product['product_name'])); ?>', <?php echo (int)$product['product_price']; ?>, '<?php echo str_replace("'", "\\'", htmlspecialchars($product['product_image'] ?: 'download (1).jpg')); ?>')">
                            Add to Cart
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <footer class="footer">
        <p>© 2026 Mama Bebe Shop • Kigali, Rwanda</p>
        <p>Contact: +250 79 33 555 19 • geofreyimanirambona@gmail.com</p>
        <marquee behavior="" direction="">mama bebe shop we are happy for you enjoy your day's with us!!</marquee>
    </footer>

    <!-- FIXED: Script tag moved to the very bottom of the body -->
    <script src="script.js"></script>
</body>
</html>
