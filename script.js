// ============ CART MANAGEMENT ============

let cart = JSON.parse(localStorage.getItem('cart')) || [];

// Update cart count in header
function updateCartCount() {
    const countElement = document.getElementById('cart-count');
    if (countElement) {
        const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 1), 0);
        countElement.textContent = totalItems;
    }
}

// Add product to cart
function addToCart(name, price, image) {
    const existingItem = cart.find(item => item.name === name);
    
    if (existingItem) {
        existingItem.quantity = (existingItem.quantity || 1) + 1;
    } else {
        cart.push({ name, price, image, quantity: 1 });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
    alert(`${name} added to cart!`);
}

// Display cart items
function displayCart() {
    const container = document.getElementById('cart-items');
    const totalElement = document.getElementById('cart-total');
    const actions = document.getElementById('cart-actions');
    
    if (!container) return;
    
    container.innerHTML = '';
    let total = 0;
    
    cart.forEach((item, index) => {
        const itemTotal = item.price * (item.quantity || 1);
        total += itemTotal;
        
        container.innerHTML += `
            <div class="cart-item">
                <div class="item-info">
                    ${item.image ? `<img src="${item.image}" alt="${item.name}" width="60"/>` : ''}
                    <div>
                        <strong>${item.name}</strong><br>
                        ${item.price.toLocaleString()} FRW × ${item.quantity || 1}
                    </div>
                </div>
                <div>
                    <strong>${itemTotal.toLocaleString()} FRW</strong>
                    <button onclick="removeFromCart(${index})" class="remove-btn">Remove</button>
                </div>
            </div>
        `;
    });
    
    if (totalElement) {
        totalElement.textContent = total.toLocaleString() + ' FRW';
    }
    
    if (cart.length > 0) {
        if (actions) actions.style.display = 'block';
    } else {
        container.innerHTML = '<p class="empty-cart">Your cart is empty</p>';
        if (actions) actions.style.display = 'none';
    }
}

// Remove item from cart
function removeFromCart(index) {
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    displayCart();
    updateCartCount();
}

// Clear entire cart
function clearCart() {
    if (confirm('Are you sure you want to clear your cart?')) {
        cart = [];
        localStorage.setItem('cart', JSON.stringify(cart));
        displayCart();
        updateCartCount();
    }
}

// Update quantity in cart
function updateQuantity(index, quantity) {
    const newQty = parseInt(quantity);
    if (newQty > 0) {
        cart[index].quantity = newQty;
        localStorage.setItem('cart', JSON.stringify(cart));
        displayCart();
        updateCartCount();
    }
}

// ============ PRODUCT SEARCH & FILTER ============

function filterProducts() {
    const input = document.getElementById('search');
    if (!input) return;
    
    const filter = input.value.toLowerCase();
    const cards = document.querySelectorAll('.product-card');
    
    cards.forEach(card => {
        const title = card.querySelector('h3')?.textContent.toLowerCase() || '';
        card.style.display = title.includes(filter) ? '' : 'none';
    });
}

// ============ ADMIN PRODUCT MANAGEMENT ============

// Load all products from localStorage
function loadAllProducts() {
    const saved = localStorage.getItem('allProducts');
    return saved ? JSON.parse(saved) : [
        { name: "Smartphone X", price: 1000, image: "download (1).jpg", desc: "Great phone with long battery" },
        { name: "Laptop Pro", price: 8000, image: "download (2).jpg", desc: "Fast laptop for work & gaming" },
        { name: "Wireless Headphones", price: 4000, image: "download (3).jpg", desc: "Premium sound quality" }
    ];
}

// Save products to localStorage
function saveAllProducts(products) {
    localStorage.setItem('allProducts', JSON.stringify(products));
}

// Add new product (called from admin.html)
function addProduct() {
    const name = document.getElementById('product-name')?.value.trim() || '';
    const priceInput = document.getElementById('product-price')?.value || '';
    const image = document.getElementById('product-image')?.value.trim() || "download (1).jpg";
    const desc = document.getElementById('product-desc')?.value.trim() || '';

    if (!name || !priceInput) {
        alert("Please fill in name and price!");
        return;
    }

    const price = parseInt(priceInput);
    if (isNaN(price) || price <= 0) {
        alert("Please enter a valid price!");
        return;
    }

    const products = loadAllProducts();
    products.push({ name, price, image, desc });
    saveAllProducts(products);

    alert(`${name} added successfully!`);
    
    // Clear form
    if (document.getElementById('product-name')) document.getElementById('product-name').value = '';
    if (document.getElementById('product-price')) document.getElementById('product-price').value = '';
    if (document.getElementById('product-desc')) document.getElementById('product-desc').value = '';

    loadAdminProducts();
    generateProducts();
}

// Delete product
function deleteProduct(index) {
    if (confirm("Are you sure you want to delete this product?")) {
        const products = loadAllProducts();
        products.splice(index, 1);
        saveAllProducts(products);
        loadAdminProducts();
        generateProducts();
    }
}

// Edit product
function editProduct(index) {
    const products = loadAllProducts();
    const product = products[index];
    
    const name = prompt("Product name:", product.name);
    if (name === null) return;
    
    const price = prompt("Product price:", product.price);
    if (price === null) return;
    
    const desc = prompt("Product description:", product.desc || '');
    if (desc === null) return;
    
    products[index] = { ...product, name, price: parseInt(price), desc };
    saveAllProducts(products);
    loadAdminProducts();
    generateProducts();
}

// Load and display products in admin panel
function loadAdminProducts() {
    const container = document.getElementById('products-list');
    if (!container) return;
    
    const products = loadAllProducts();
    container.innerHTML = '';
    
    if (products.length === 0) {
        container.innerHTML = '<p>No products added yet.</p>';
        return;
    }
    
    products.forEach((product, index) => {
        container.innerHTML += `
            <div class="product-item">
                <div class="product-details">
                    <strong>${product.name}</strong><br>
                    Price: ${product.price.toLocaleString()} FRW<br>
                    <small>${product.desc}</small>
                </div>
                <div class="product-actions">
                    <button onclick="editProduct(${index})" class="edit-btn">Edit</button>
                    <button onclick="deleteProduct(${index})" class="delete-btn">Delete</button>
                </div>
            </div>
        `;
    });
}

// Generate products dynamically on shop pages
function generateProducts() {
    const grid = document.getElementById('products-grid');
    if (!grid) return;

    const products = loadAllProducts();
    
    if (products.length === 0) {
        grid.innerHTML = '<p>No products available.</p>';
        return;
    }
    
    grid.innerHTML = products.map((p, index) => `
        <div class="product-card">
            <div class="product-image-wrapper">
                <img src="${p.image}" alt="${p.name}" loading="lazy" onerror="this.src='https://via.placeholder.com/200?text=No+Image'"/>
            </div>
            <div class="product-info">
                <h3>${p.name}</h3>
                ${p.desc ? `<p class="desc">${p.desc}</p>` : ''}
                <p class="price">${p.price.toLocaleString()} FRW</p>
                <button class="add-to-cart" onclick="addToCart('${p.name.replace(/'/g, "\\'")}', ${p.price}, '${p.image.replace(/'/g, "\\'")}')">
                    Add to Cart
                </button>
            </div>
        </div>
    `).join('');
}

// ============ CHECKOUT & PAYMENT ============

function proceedToCheckout() {
    if (cart.length === 0) {
        alert('Your cart is empty!');
        return;
    }
    
    const total = cart.reduce((sum, item) => sum + (item.price * (item.quantity || 1)), 0);
    const message = `Total: ${total.toLocaleString()} FRW. Processing payment...`;
    alert(message);
    
    // Here you can integrate payment gateway
    // For now, just clear cart after "payment"
    cart = [];
    localStorage.setItem('cart', JSON.stringify(cart));
    displayCart();
    updateCartCount();
    alert('Order placed successfully!');
}

// ============ PAGE INITIALIZATION ============

document.addEventListener('DOMContentLoaded', () => {
    updateCartCount();
    generateProducts();
    
    if (document.getElementById('cart-items')) {
        displayCart();
    }
    
    if (document.getElementById('products-list')) {
        loadAdminProducts();
    }
    
    // Add search listener if search box exists
    const searchInput = document.getElementById('search');
    if (searchInput) {
        searchInput.addEventListener('keyup', filterProducts);
    }
});
// Fake payment simulation
function simulatePayment(method, phone, total) {
    return new Promise(resolve => {
        setTimeout(() => {
            // 90% success rate for demo (real life = API call)
            const success = Math.random() < 0.9;
            
            if (success) {
                resolve({
                    success: true,
                    orderId: 'ORD-' + Date.now().toString().slice(-6),
                    message: method === 'cod' 
                        ? "Order placed! Pay cash when delivered." 
                        : `Payment successful! Prompt sent to ${phone}.`
                });
            } else {
                resolve({
                    success: false,
                    message: "Payment failed. Please try again or choose another method."
                });
            }
        }, 1800); // fake 1.8 sec delay (real prompt time)
    });
}

// Handle form submit
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('payment-form');
    if (!form) return;

    form.addEventListener('submit', async e => {
        e.preventDefault();
        
        const name   = document.getElementById('buyer-name').value.trim();
        const phone  = document.getElementById('buyer-phone').value.trim();
        const method = document.getElementById('payment-method').value;
        
        if (!name || !phone || !method) {
            alert("Please fill all fields");
            return;
        }
        
        const resultDiv = document.getElementById('payment-result');
        resultDiv.innerHTML = "Processing... Please wait...";
        
        const total = cart.reduce((sum, item) => sum + item.price * (item.quantity || 1), 0);
        
        const response = await simulatePayment(method, phone, total);
        
        resultDiv.className = response.success ? 'success' : 'fail';
        resultDiv.innerHTML = response.message + (response.orderId ? `<br><strong>Order #${response.orderId}</strong>` : '');
        
        if (response.success) {
            // Clear cart on success
            cart = [];
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
            displayCart();
            
            // Optional: save fake order history
            let orders = JSON.parse(localStorage.getItem('orders') || '[]');
            orders.push({
                id: response.orderId,
                date: new Date().toLocaleString(),
                total: total,
                items: cart.map(i => i.name).join(', ')
            });
            localStorage.setItem('orders', JSON.stringify(orders));
        }
    });

    // Show/hide MoMo hint
    document.getElementById('payment-method').addEventListener('change', e => {
        document.getElementById('momo-fields').style.display = 
            (e.target.value === 'mtn_momo' || e.target.value === 'airtel_money') ? 'block' : 'none';
    });
});
