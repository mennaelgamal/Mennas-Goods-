document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('product-list');
    const category = window.location.pathname.split('/').pop().split('.')[0]; // Get the page's name (e.g., 'christmas-items')

    const fetchUrl = `get_products.php?category=${category}`;

    fetch(fetchUrl)
        .then(res => res.json())
        .then(data => {
            if (!Array.isArray(data) || data.length === 0) {
                container.innerHTML = "<p>No products found in this category.</p>";
                return;
            }

            container.innerHTML = '';

            data.forEach(product => {
                const div = document.createElement('div');
                div.className = 'menu-item'; // Add class for styling
                div.innerHTML = `
                    <img src="${product.image_url}" alt="${product.name}" class="product-image">
                    <h3>${product.name}</h3>
                    <p>${product.description}</p>
                    <span>${product.price} EGP</span>
                    <button class="add-to-cart" data-id="${product.id}">Add to Cart</button>
                `;
                container.appendChild(div);

                const button = div.querySelector('.add-to-cart');
                button.addEventListener('click', () => {
                    addToCart(product.id, 1); // Add the product with quantity 1
                });
            });
        })
        .catch(err => {
            console.error('Error loading products:', err);
            container.innerHTML = "<p>Failed to load products.</p>";
        });
});

function addToCart(productId, quantity = 1) {
    fetch('add_to_cart.php', {
        method: 'POST',
        credentials: 'include',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: new URLSearchParams({
            product_id: productId,
            quantity: quantity
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('Item added to cart!');
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(err => {
        console.error('Error:', err);
    });
}
