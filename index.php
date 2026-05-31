<?php
include ('connect.php');

// CHANGE: Added "LIMIT 5" to only pull the 5 newest items
$sql = "SELECT * FROM product ORDER BY created_at DESC LIMIT 5";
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
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="img/jpg" href="download (1).jpg">
</head>
<body>
    <header class="header">
        <div class="logo-container">
         <img src="download.jpg" alt="mama bebe shop" class="logo"/>
         <h1 class="ntwari"><a href="index.php">Mama Bebe Shop</a></h1>
        </div>
        <nav>
            <!-- CHANGE: Updated link to products.php -->
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="cart.php">Cart (<span id="cart-count">0</span>)</a>
            <a href="contact.php">Contact</a>
        </nav>
    </header>
    <section class="hero">
    <div class="hero-content">
        <h2>Quality Electronics at Unbeatable Prices</h2>
        <p>Phones • Laptops • Accessories • and more</p>
        <!-- CHANGE: Updated link to products.php -->
        <a href="products.php" class="cta-button">Shop Now →</a>
    </div>
</section>
<section class="featured-products">
    <h2>Featured Products</h2>
    <div class="search-container">
        <input type="search" id="search" placeholder=" 🔍  Search products..." oninput="filterProducts()"/>
    </div>
    <div class="products-grid" id="products-grid">
        <?php if (count($products) === 0): ?>
            <p>No products found.</p>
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

    <!-- CHANGE: Added the "View All Products" button here -->
    <div style="text-align: center; margin-top: 30px;">
        <a href="products.php" class="cta-button" style="display: inline-block; padding: 12px 24px; background-color: #000; color: #fff; text-decoration: none; border-radius: 5px; font-weight: bold;">View All Products</a>
    </div>
</section>

<footer class="footer">
    <p>© 2026 Mama Bebe Shop • Kigali, Rwanda</p>
    <p>Contact: +250 79 33 555 19 • geofreyimanirambona@gmail.com</p>
    <marquee behavior="" direction="">mama bebe shop we are happy for you enjoy your day's with us!!</marquee>
</footer>

<script src="script.js"></script>
</body>
</html>
