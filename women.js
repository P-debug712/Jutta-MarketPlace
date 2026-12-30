/* 
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 11/22/2025
    Last Modified: 12/03/2025
    Filename: women.js
    Purpose: Loads women's shoes from database (window.womenProducts),
             supports filtering (type, size, color, price, search),
             and allows adding items to the cart.
*/

document.addEventListener("DOMContentLoaded", () => {

    // main elements
    const grid        = document.getElementById("women-grid");
    const search      = document.getElementById("women-search");
    const typeButtons = document.querySelectorAll("#women-type-filter .side-nav-btn");

    // filter controls
    const sizeSelect    = document.getElementById("filter-size-women");
    const colorSelect   = document.getElementById("filter-color-women");
    const minPriceInput = document.getElementById("filter-price-min-women");
    const maxPriceInput = document.getElementById("filter-price-max-women");

    // products loaded from backend (set in women.php)
    const allWomenProducts = (window.womenProducts || []).filter(
        p => p.category === "women"
    );

    let selectedType = "";

    // render all filtered women products
    function renderWomenProducts() {

        if (!grid) return;
        grid.innerHTML = "";

        const term = (search?.value || "").toLowerCase();

        const selectedSize  = sizeSelect?.value || "";
        const selectedColor = colorSelect?.value || "";
        const minPrice      = minPriceInput?.value ? Number(minPriceInput.value) : 0;
        const maxPrice      = maxPriceInput?.value ? Number(maxPriceInput.value) : Number.POSITIVE_INFINITY;

        const womenProducts = allWomenProducts.filter(p => {

            // type filter
            if (selectedType && p.type !== selectedType) return false;

            // size filter (supports sizes array or comma separated string)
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

            // color filter (expects p.color from DB)
            if (selectedColor && p.color !== selectedColor) return false;

            // price filter
            const priceNum = Number(p.price);
            if (!Number.isNaN(priceNum)) {
                if (priceNum < minPrice || priceNum > maxPrice) return false;
            }

            // search filter
            if (term) {
                const nameMatch = (p.name || "").toLowerCase().includes(term);
                const descMatch = (p.description || "").toLowerCase().includes(term);
                if (!nameMatch && !descMatch) return false;
            }

            return true;
        });

        if (!womenProducts.length) {
            grid.textContent = "No women's shoes found.";
            return;
        }

        womenProducts.forEach(p => {
            const avg = productAvgRating(p); // from common.js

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

    // sidebar type buttons
    typeButtons.forEach(btn => {
        btn.addEventListener("click", () => {

            typeButtons.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");

            selectedType = btn.getAttribute("data-type") || "";

            renderWomenProducts();
        });
    });

    // search box
    if (search) {
        search.addEventListener("input", renderWomenProducts);
    }

    // size, color, price filters
    [sizeSelect, colorSelect, minPriceInput, maxPriceInput].forEach(el => {
        if (el) el.addEventListener("input", renderWomenProducts);
    });

    // add-to-cart from product grid
    if (grid) {
        grid.addEventListener("click", e => {
            if (e.target.matches("button[data-id]")) {
                const id = Number(e.target.dataset.id);
                addToCart(id);
                alert("Added to cart");
            }
        });
    }

    // first load
    renderWomenProducts();
});
