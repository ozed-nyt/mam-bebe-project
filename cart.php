<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - Mama Bebe Shop</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/jpg" href="download.jpg">
</head>
<body>
     <header class="header">
        <div class="logo-container">
         <img src="download.jpg" alt="mama bebe shop" class="logo"/>
         <h1><a href="index.php">Mama Bebe Shop</a></h1>
        </div>
        <nav>
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="cart.php">Cart (<span id="cart-count">0</span>)</a>
            <a href="contact.php">Contact</a>
        </nav>
    </header>

    <section class="cart-section">
        <h2>Your Cart</h2>
        <div id="cart-items" class="cart-items-container"></div>

        <div class="cart-total">
            <h3>Total: <span id="cart-total">0 FRW</span></h3>
            <button class="clear-cart" onclick="clearCart()">Clear Cart</button>
        </div>

        <div class="cart-actions" id="cart-actions" style="display:none; margin-top: 1rem;">
            <button class="checkout-btn" onclick="openCheckoutForm()">Proceed to Checkout</button>
        </div>

        <div class="cart-checkout" id="checkout-form" style="display:none; margin-top:2.5rem; padding:2.5rem; background:#ffffff; border-radius:20px; box-shadow:0 10px 30px rgba(0,0,0,0.06); border: 1px solid #f1f5f9; text-align: left;">
            <h3 style="font-size: 1.6rem; font-weight: 800; color: #0f172a; margin-bottom: 1.5rem; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px;">Complete Your Order</h3>
            
            <form id="payment-form" style="display: flex; flex-direction: column; gap: 1.2rem;">
                
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label style="font-weight: 700; color: #334155; font-size: 0.95rem;">Full Name <span style="color: red;">*</span></label>
                    <input type="text" id="buyer-name" placeholder="Your name" required style="width:100%; padding: 1rem; border: 2px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: 1rem; transition: all 0.25s;">
                </div>
                
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label style="font-weight: 700; color: #334155; font-size: 0.95rem;">Phone Number <span style="color: red;">*</span></label>
                    <input type="tel" id="buyer-phone" placeholder="07X XXX XXX" required style="width:100%; padding: 1rem; border: 2px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: 1rem; transition: all 0.25s;">
                </div>
                
                <!-- NEW: Email Field Added Here -->
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label style="font-weight: 700; color: #334155; font-size: 0.95rem;">Email Address <span style="color: red;">*</span></label>
                    <input type="email" id="buyer-email" placeholder="your@email.com" required style="width:100%; padding: 1rem; border: 2px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: 1rem; transition: all 0.25s;">
                    <small style="color: #666; font-size: 0.8rem;">We'll send your order confirmation to this email</small>
                </div>
                
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <label style="font-weight: 700; color: #334155; font-size: 0.95rem;">Payment Method <span style="color: red;">*</span></label>
                    <select id="payment-method" required style="width:100%; padding: 1rem; border: 2px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: 1rem; transition: all 0.25s;">
                        <option value="">Choose method</option>
                        <option value="mtn_momo">MTN MoMo</option>
                        <option value="airtel_money">Airtel Money</option>
                        <option value="cod">Cash on Delivery</option>
                    </select>
                </div>
                
                <div id="momo-fields" style="display:none; padding: 12px; background: #f0fdf4; border-left: 4px solid #16a34a; border-radius: 6px; color: #16a34a; font-size: 0.9rem;">
                    <strong>Momo Alert:</strong> We'll send a payment approval prompt to your phone!
                </div>
                
                <button type="submit" class="pay-now-btn" style="width:100%; margin-top: 1rem; padding: 1rem; background: #2563eb; color: white; border: none; border-radius: 12px; font-size: 1.1rem; font-weight: 700; cursor: pointer; box-shadow: 0 4px 0 #1d4ed8; transition: all 0.1s ease;">
                    Pay Now – Confirm Order
                </button>
            </form>
            
            <div id="payment-result" style="margin-top:1.5rem; font-weight:700; text-align:center; font-size: 1.1rem;"></div>
        </div>
    </section>

<footer class="footer">
    <p>© 2026 Mama Bebe Shop • Kigali, Rwanda</p>
    <p>Contact: +250 79 33 555 19 • geofreyimanirambona@gmail.com</p>
    <marquee behavior="" direction="">mama bebe shop we are happy for you enjoy your day's with us!!</marquee>
</footer>

<script src="script.js"></script>

<script>
// Open the checkout form when clicked
function openCheckoutForm() {
    if (cart.length > 0) {
        document.getElementById('checkout-form').style.display = 'block';
        document.getElementById('checkout-form').scrollIntoView({ behavior: 'smooth' });
    } else {
        alert("Your cart is empty!");
    }
}

// Show MoMo info if chosen
document.getElementById('payment-method').addEventListener('change', function() {
    const momoFields = document.getElementById('momo-fields');
    if (this.value === 'mtn_momo' || this.value === 'airtel_money') {
        momoFields.style.display = 'block';
    } else {
        momoFields.style.display = 'none';
    }
});

// Securely submit order array to your live backend processing file
document.getElementById('payment-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const name = document.getElementById('buyer-name').value.trim();
    const phone = document.getElementById('buyer-phone').value.trim();
    const email = document.getElementById('buyer-email').value.trim();  // NEW: Get email
    const method = document.getElementById('payment-method').value;
    const resultDiv = document.getElementById('payment-result');
    
    // Validation
    if (!name || !phone || !email || !method) {
        resultDiv.style.color = '#ef4444';
        resultDiv.innerHTML = '⚠️ Please fill in all fields including email address!';
        return;
    }
    
    // Validate email format
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        resultDiv.style.color = '#ef4444';
        resultDiv.innerHTML = '⚠️ Please enter a valid email address!';
        return;
    }
    
    const totalAmount = cart.reduce((sum, item) => sum + (item.price * (item.quantity || 1)), 0);
    
    // Show loading state
    const submitBtn = document.querySelector('.pay-now-btn');
    const originalBtnText = submitBtn.innerHTML;
    submitBtn.innerHTML = '⏳ Processing...';
    submitBtn.disabled = true;

    const payload = {
        name: name,
        phone: phone,
        email: email,  // NEW: Include email in payload
        method: method,
        total: totalAmount,
        cart: cart
    };

    fetch('place_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
    .then(response => response.json())
    .then(data => {
        submitBtn.innerHTML = originalBtnText;
        submitBtn.disabled = false;
        
        if (data.status === 'success') {
            resultDiv.style.color = '#10b981';
            resultDiv.innerHTML = `🎉 Thank you, ${name}! Your order #${data.order_id || 'saved'} has been placed. ${data.message || 'Check your email for confirmation!'}`;
            
            localStorage.removeItem('cart');
            cart = [];
            updateCartCount();
            
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 5000);
        } else {
            resultDiv.style.color = '#ef4444';
            resultDiv.innerHTML = `⚠️ Checkout Error: ${data.message}`;
        }
    })
    .catch(err => {
        submitBtn.innerHTML = originalBtnText;
        submitBtn.disabled = false;
        resultDiv.style.color = '#ef4444';
        resultDiv.innerHTML = '⚠️ System Error: Unable to save order. Please try again.';
        console.error(err);
    });
});
</script>
</body>
</html>