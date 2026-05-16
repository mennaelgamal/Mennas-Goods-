// Cart management
let cart = JSON.parse(localStorage.getItem('cart')) || [];
let total = 0;

// Function to update the cart UI
function updateCartUI() {
    const cartItemsContainer = document.getElementById('cart-items');
    const totalPriceContainer = document.getElementById('total-price');

    if (cartItemsContainer) {
        cartItemsContainer.innerHTML = '';
        cart.forEach((item, index) => {
            const li = document.createElement('li');
            li.innerHTML = `
                ${item.name} - EGP ${item.amount} x ${item.quantity}
                <button class="remove-from-cart" data-index="${index}">Remove</button>
            `;
            cartItemsContainer.appendChild(li);
        });

        total = cart.reduce((sum, item) => sum + (item.amount * item.quantity), 0);
        if (totalPriceContainer) {
            totalPriceContainer.textContent = `Total: EGP ${total.toFixed(2)}`;
        }

        document.querySelectorAll('.remove-from-cart').forEach(button => {
            button.addEventListener('click', () => {
                const index = parseInt(button.getAttribute('data-index'), 10);
                removeFromCart(index);
            });
        });
    }
}

// Function to remove an item from the cart
function removeFromCart(index) {
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartUI();
    alert('Item has been removed from your cart.');
}

// Checkout button functionality
const checkoutBtn = document.getElementById('checkout');
if (checkoutBtn) {
    checkoutBtn.addEventListener('click', () => {
        if (cart.length === 0) {
            alert('Your cart is empty!');
        } else {
            updateCartUI();
        }
    });
}

// Initialize cart display on page load
updateCartUI();
