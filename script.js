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
    
    // Optional: Show a nicer notification
    const notification = document.createElement('div');
    notification.textContent = `✓ ${name} added to cart!`;
    notification.style.cssText = 'position:fixed; bottom:20px; right:20px; background:#10b981; color:white; padding:12px 20px; border-radius:8px; z-index:9999; animation:fadeOut 2s ease-out;';
    document.body.appendChild(notification);
    setTimeout(() => notification.remove(), 2000);
}

// Display cart items
function displayCart() {
    const container = document.getElementById('cart-items');
    const totalElement = document.getElementById('cart-total');
    const actions = document.getElementById('cart-actions');
    
    if (!container) return;
    
    if (cart.length === 0) {
        container.innerHTML = '<p class="empty-cart" style="text-align:center; padding:40px;">🛒 Your cart is empty. <a href="products.php">Continue Shopping →</a></p>';
        if (actions) actions.style.display = 'none';
        if (totalElement) totalElement.textContent = '0 FRW';
        return;
    }
    
    container.innerHTML = '';
    let total = 0;
    
    cart.forEach((item, index) => {
        const qty = item.quantity || 1;
        const itemTotal = item.price * qty;
        total += itemTotal;
        
        container.innerHTML += `
            <div class="cart-item" style="display: flex; justify-content: space-between; align-items: center; padding: 15px; border-bottom: 1px solid #e2e8f0;">
                <div class="item-info" style="display: flex; gap: 15px; align-items: center;">
                    ${item.image ? `<img src="${item.image}" alt="${item.name}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;"/>` : ''}
                    <div>
                        <strong style="font-size: 1rem;">${item.name}</strong><br>
                        <span style="color: #666;">${item.price.toLocaleString()} FRW × </span>
                        <input type="number" value="${qty}" min="1" onchange="updateQuantity(${index}, this.value)" style="width: 60px; padding: 5px; border: 1px solid #e2e8f0; border-radius: 6px;">
                    </div>
                </div>
                <div style="text-align: right;">
                    <strong style="color: #2563eb;">${itemTotal.toLocaleString()} FRW</strong><br>
                    <button onclick="removeFromCart(${index})" style="background: #ef4444; color: white; border: none; padding: 5px 12px; border-radius: 6px; cursor: pointer; margin-top: 5px;">Remove</button>
                </div>
            </div>
        `;
    });
    
    if (totalElement) {
        totalElement.innerHTML = `<strong style="font-size: 1.5rem;">${total.toLocaleString()} FRW</strong>`;
    }
    
    if (actions) actions.style.display = 'block';
}

// Remove item from cart
function removeFromCart(index) {
    if (confirm('Remove this item from cart?')) {
        cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        displayCart();
        updateCartCount();
    }
}

// Update quantity in cart
function updateQuantity(index, quantity) {
    const newQty = parseInt(quantity);
    if (newQty > 0 && newQty <= 99) {
        cart[index].quantity = newQty;
        localStorage.setItem('cart', JSON.stringify(cart));
        displayCart();
        updateCartCount();
    } else if (newQty <= 0) {
        removeFromCart(index);
    } else {
        alert('Maximum 99 items per product');
    }
}

// Clear entire cart
function clearCart() {
    if (confirm('Are you sure you want to clear your entire cart?')) {
        cart = [];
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
    let visibleCount = 0;
    
    cards.forEach(card => {
        const title = card.querySelector('h3')?.textContent.toLowerCase() || '';
        const isVisible = title.includes(filter);
        card.style.display = isVisible ? '' : 'none';
        if (isVisible) visibleCount++;
    });
    
    // Show message if no products found
    const grid = document.getElementById('products-grid');
    const existingMsg = document.getElementById('no-results-msg');
    if (visibleCount === 0 && cards.length > 0) {
        if (!existingMsg) {
            const msg = document.createElement('p');
            msg.id = 'no-results-msg';
            msg.textContent = '🔍 No products match your search.';
            msg.style.textAlign = 'center';
            msg.style.padding = '40px';
            msg.style.color = '#666';
            grid?.appendChild(msg);
        }
    } else if (existingMsg) {
        existingMsg.remove();
    }
}

// ============ CSS Animation ============
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeOut {
        0% { opacity: 1; transform: translateY(0); }
        70% { opacity: 1; }
        100% { opacity: 0; transform: translateY(-20px); visibility: hidden; }
    }
`;
document.head.appendChild(style);

// ============ INITIALIZE PAGE ============

document.addEventListener('DOMContentLoaded', () => {
    updateCartCount();
    
    if (document.getElementById('cart-items')) {
        displayCart();
    }
});