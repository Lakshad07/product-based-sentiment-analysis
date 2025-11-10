// Fetch products from the API
fetch('https://fakestoreapi.com/products')
    .then(res => res.json())
    .then(products => {
        displayProducts(products);
    })
    .catch(err => console.error('Error fetching products:', err));

// Function to categorize and display products
function displayProducts(products) {
    const electronics = document.getElementById('electronics');
    const fashion = document.getElementById('fashion');
    const home = document.getElementById('home');

    products.forEach(product => {
        const card = `
            <div class="product-card">
                <img src="${product.image}" alt="${product.title}">
                <div>${product.title.substring(0, 20)}...</div>
                <div>₹${Math.round(product.price * 80)}</div> <!-- Assuming $1 = ₹80 -->
            </div>
        `;

        if (product.category.includes('electronics')) {
            electronics.innerHTML += card;
        } else if (product.category.includes('jewelery') || product.category.includes('clothing')) {
            fashion.innerHTML += card;
        } else {
            home.innerHTML += card;
        }
    });
}
