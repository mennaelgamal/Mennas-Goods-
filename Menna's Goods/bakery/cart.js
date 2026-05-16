document.addEventListener('DOMContentLoaded', function() {
    const cartItemsContainer = document.getElementById('cart-items');
    const totalPriceContainer = document.getElementById('total-price');
    const checkoutButton = document.getElementById('checkout');

    // Fetch cart data from the server
    fetch('get_cart.php', {
        method: 'GET',
        credentials: 'include', // Ensure the session is sent with the request
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            // User is not logged in or session is invalid
            cartItemsContainer.innerHTML = '<tr><td colspan="4">Please <a href="login.html">log in</a> to view your cart.</td></tr>';
            totalPriceContainer.textContent = 'Total: $0.00';
            
            // Disable checkout button if not logged in
            if (checkoutButton) {
                checkoutButton.disabled = true;
                checkoutButton.classList.add('disabled');
            }
            return;
        }
        
        if (!Array.isArray(data.cart) || data.cart.length === 0) {
            cartItemsContainer.innerHTML = '<tr><td colspan="4">Your cart is empty.</td></tr>';
            totalPriceContainer.textContent = 'Total: $0.00';
            return;
        }

        // Clear existing content
        cartItemsContainer.innerHTML = '';

        let total = 0;

        // Loop through each item and add it to the cart table
        data.cart.forEach(item => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${item.name}</td>
                <td>
                    <button class="quantity-change" data-id="${item.id}" data-action="decrease">-</button>
                    <span class="quantity">${item.quantity}</span>
                    <button class="quantity-change" data-id="${item.id}" data-action="increase">+</button>
                </td>
                <td>$${(item.price * item.quantity).toFixed(2)}</td>
                <td><button class="remove-item" data-id="${item.id}">Remove</button></td>
            `;
            cartItemsContainer.appendChild(row);

            total += item.price * item.quantity;

            // Add event listeners for change in quantity
            row.querySelectorAll('.quantity-change').forEach(button => {
                button.addEventListener('click', function() {
                    const action = button.getAttribute('data-action');
                    if (action === 'decrease') {
                        if (item.quantity === 1) {
                            removeFromCart(item.id);
                        } else {
                            updateQuantity(item.id, 'decrease');
                        }
                    } else {
                        updateQuantity(item.id, 'increase');
                    }
                });
            });

            // Add event listener for remove button
            const removeButton = row.querySelector('.remove-item');
            removeButton.addEventListener('click', function() {
                removeFromCart(item.id);
            });
        });

        // Display total price
        totalPriceContainer.textContent = `Total: $${total.toFixed(2)}`;
    })
    .catch(err => {
        console.error('Error fetching cart data:', err);
        cartItemsContainer.innerHTML = '<tr><td colspan="4">Failed to load your cart. Please try again later.</td></tr>';
    });
});

// Update quantity in the cart
function updateQuantity(productId, action) {
    fetch('update_quantity.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            product_id: productId,
            action: action
        }),
        credentials: 'include',
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            location.reload(); // Refresh to update the cart
        } else if (data.message && data.message.includes('not logged in')) {
            // Redirect to login if session expired
            alert('Your session has expired. Please log in again.');
            window.location.href = 'login.html';
        }
    })
    .catch(err => {
        console.error('Error updating quantity:', err);
        alert('Failed to update cart. Please try again.');
    });
}

// Remove item from cart
function removeFromCart(productId) {
    fetch('remove_from_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({ product_id: productId }),
        credentials: 'include',
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            location.reload(); // Refresh to update the cart
        } else if (data.message && data.message.includes('not logged in')) {
            // Redirect to login if session expired
            alert('Your session has expired. Please log in again.');
            window.location.href = 'login.html';
        } else {
            console.error('Error removing item:', data.message);
            alert('Failed to remove item. Please try again.');
        }
    })
    .catch(err => {
        console.error('Error removing item:', err);
        alert('Failed to remove item. Please try again.');
    });
}