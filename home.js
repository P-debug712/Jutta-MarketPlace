/* 
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 11/22/2025
    Last Modified: UPDATED WITH GLOBAL SEARCH (DB version)
    Filename: home.js
    Purpose: Handles the homepage hero section by showing one featured
             product from men, women, and kids categories (DB-backed).
             Also controls slider navigation, Buy Now / Shop More buttons,
             and a global search that filters all products across the site.
*/

document.addEventListener("DOMContentLoaded", () => {

    // show current login status in header if element exists
    renderAuthStatus("auth-banner");

    // hero section elements
    const heroImage    = document.getElementById("hero-image");
    const heroCategory = document.getElementById("hero-category");
    const heroTitle    = document.getElementById("hero-title");
    const heroPrice    = document.getElementById("hero-price");
    const heroType     = document.getElementById("hero-type");
    const heroRating   = document.getElementById("hero-rating");

    // featured shoes come from backend (index.php puts JSON into window.featuredShoes)
    const featuredShoes = (window.featuredShoes || []).filter(Boolean);

    if (featuredShoes.length === 0) {
        console.warn("No featured shoes loaded from backend.");
    }

    // keep track of which featured product we are showing
    let heroIndex = 0;

    // render one hero product on the homepage
    function renderHero() {
        const item = featuredShoes[heroIndex];
        if (!item) return;

        heroImage.src = item.image;
        heroImage.alt = item.name;

        heroCategory.textContent = (item.category || "").toUpperCase() + " SHOES";
        heroTitle.textContent    = item.name;
        heroPrice.textContent    = "$" + item.price;
        heroType.textContent     = item.type || "";

        // show rating text based on DB summary
        heroRating.textContent = productAvgRating(item);
    }

    // slider: previous featured product
    document.getElementById("hero-prev").addEventListener("click", () => {
        if (!featuredShoes.length) return;
        heroIndex = (heroIndex - 1 + featuredShoes.length) % featuredShoes.length;
        renderHero();
    });

    // slider: next featured product
    document.getElementById("hero-next").addEventListener("click", () => {
        if (!featuredShoes.length) return;
        heroIndex = (heroIndex + 1) % featuredShoes.length;
        renderHero();
    });

    // Shop More button goes to matching category page (men.php, women.php, kids.php)
    document.getElementById("home-shop-more").addEventListener("click", () => {
        const item = featuredShoes[heroIndex];
        if (!item) return;
        window.location.href = item.category + ".php";
    });

    // Buy Now button adds item to cart and moves user to cart page
    document.getElementById("home-buy-now").addEventListener("click", () => {
        const item = featuredShoes[heroIndex];
        if (!item) return;

        addToCart(item.id);
        window.location.href = "cart.php";
    });

    // show first featured product on initial load
    if (featuredShoes.length) {
        renderHero();
    }

    // ================================
    // GLOBAL SEARCH ACROSS ALL SHOES
    // ================================

    // all products for global search (index.php sets window.allProducts)
    const allProducts     = (window.allProducts || []).filter(Boolean);
    const homeSearchInput = document.querySelector(".search-input");
    const resultsSection  = document.getElementById("home-search-results");
    const resultsGrid     = document.getElementById("home-results-grid");

    // wrapper section that holds the hero slider so we can hide it during search
    const featuredSection = document.querySelector(".hero-slider")
        ? document.querySelector(".hero-slider").closest("section")
        : null;

    // render search results into the grid on the home page
    function renderHomeSearchResults(products) {
        if (!resultsGrid) return;
        resultsGrid.innerHTML = "";

        if (!products.length) {
            resultsGrid.innerHTML = "<p>No matching shoes found.</p>";
            return;
        }

        products.forEach(p => {
            const ratingText = productAvgRating(p);

            const card = document.createElement("article");
            card.className = "product-card";

            card.innerHTML = `
                <a href="product.php?id=${p.id}">
                    <img src="${p.image}" alt="${p.name}">
                </a>

                <div class="product-name">${p.name}</div>
                <div class="product-price">$${p.price}</div>
                <div class="rating">${ratingText}</div>

                <button class="btn-primary" data-id="${p.id}">Add to Cart</button>
            `;

            resultsGrid.appendChild(card);
        });
    }

    if (homeSearchInput && resultsSection && resultsGrid) {

        // when user types into the top search bar
        homeSearchInput.addEventListener("input", () => {
            const term = homeSearchInput.value.toLowerCase().trim();

            if (!term) {
                // show featured hero again when search box is cleared
                if (featuredSection) featuredSection.style.display = "block";

                // hide result section if there is no search text
                resultsSection.style.display = "none";
                resultsGrid.innerHTML = "";
                return;
            }

            // hide featured hero section, show search results instead
            if (featuredSection) featuredSection.style.display = "none";

            // filter across all products from database (men + women + kids)
            const filtered = allProducts.filter(p => {
                const name = (p.name || "").toLowerCase();
                const desc = (p.description || "").toLowerCase();
                return name.includes(term) || desc.includes(term);
            });

            resultsSection.display = "block";
            resultsSection.style.display = "block";
            renderHomeSearchResults(filtered);
        });

        // handle add-to-cart from search results
        resultsGrid.addEventListener("click", e => {
            if (e.target.matches("button[data-id]")) {
                const id = Number(e.target.dataset.id);
                addToCart(id);
                alert("Added to cart");
            }
        });
    }

});
