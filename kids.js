/* 
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 11/22/2025
    Last Modified: 12/03/2025
    Filename: kids.js
    Purpose: Loads kids shoes from database (window.kidsProducts),
             supports filtering (type, size, color, price, search),
             and allows adding items to the cart.
*/

document.addEventListener("DOMContentLoaded", () => {

    // main elements
    const grid        = document.getElementById("kids-grid");
    const search      = document.getElementById("kids-search");
    const typeButtons = document.querySelectorAll("#kids-type-filter .side-nav-btn");

    // filter controls
    const sizeSelect    = document.getElementById("filter-size-kids");
    const colorSelect   = document.getElementById("filter-color-kids");
    const minPriceInput = document.getElementById("filter-price-min-kids");
    const maxPriceInput = document.getElementById("filter-price-max-kids");

    // kids products loaded from backend (kids.php)
    const allKidsProducts = (window.kidsProducts || []).filter(
        p => p.category === "kids"
    );

    let selectedType = "";

    // render all filtered kid products
    function renderKidsProducts() {

        // remove old cards
        document.querySelectorAll(".product-card").forEach(c => c.remove());
        if (!grid) return;
        grid.innerHTML = "";

        const term = (search?.value || "").toLowerCase();

        const selectedSize  = sizeSelect?.value || "";
        const selectedColor = colorSelect?.value || "";
        const minPrice      = minPriceInput?.value ? Number(minPriceInput.value) : 0;
        const maxPrice      = maxPriceInput?.value ? Number(maxPriceInput.value) : Number.POSITIVE_INFINITY;

        const kidsProducts = allKidsProducts.filter(p => {

            // type filter
            if (selectedType && p.type !== selectedType) return false;

            // size filter (supports 'sizes' array OR CSV string)
            if (selectedSize) {
                let sizes = [];

                if (Array.isArray(p.sizes)) {
                    sizes = p.sizes.map(String);
                } else if (p.size) {
                    sizes = String(p.size)
                        .split(",")
                        .map(s => s.trim())
                        .filter(Boolean);
                }

                if (!sizes.includes(selectedSize)) return false;
            }

            // color filter
            if (selectedColor && p.color !== selectedColor) return false;

            // price filter
            const price = Number(p.price);
            if (!Number.isNaN(price)) {
                if (price < minPrice || price > maxPrice) return false;
            }

            // search filter
            if (term) {
                const n = (p.name || "").toLowerCase().includes(term);
                const d = (p.description || "").toLowerCase().includes(term);
                if (!n && !d) return false;
            }

            return true;
        });

        if (!kidsProducts.length) {
            grid.textContent = "No kid's shoes found.";
            return;
        }

        kidsProducts.forEach(p => {

            const avg = productAvgRating(p);

            const card = document.createElement("article");
            card.className = "product-card";

            card.innerHTML = `
                <a href="product.php?id=${p.id}">
                    <img src="${p.image}" alt="${p.name}">
                </a>

                <div class="product-name">${p.name}</div>
                <div class="product-price">$${p.price}</div>
                <div class="product-type">Type: ${p.type || "N/A"}</div>

                <div class="rating">${avg}</div>
                <button class="btn-primary" data-id="${p.id}">Add to Cart</button>
            `;

            grid.appendChild(card);
        });
    }

    // category buttons
    typeButtons.forEach(btn => {
        btn.addEventListener("click", () => {

            typeButtons.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");

            selectedType = btn.getAttribute("data-type") || "";
            renderKidsProducts();
        });
    });

    if (search) {
        search.addEventListener("input", () => renderKidsProducts());
    }

    // size, color, price filters
    [sizeSelect, colorSelect, minPriceInput, maxPriceInput].forEach(el => {
        if (el) el.addEventListener("input", renderKidsProducts);
    });

    // add to cart from product grid
    grid.addEventListener("click", e => {
        if (e.target.matches("button[data-id]")) {
            addToCart(Number(e.target.dataset.id));
            alert("Added to cart");
        }
    });

    // first load
    renderKidsProducts();
});
