/* 
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 11/22/2025
    Last Modified: 12/11/2025
    Filename: cart.js
    Purpose: This file shows items in the cart using database product data
             that comes from window.allProducts.
*/

// Here we find product info only using database data
function findProductById(id) {
    const dbProducts = window.allProducts || [];
    return dbProducts.find(p => Number(p.id) === Number(id)) || null;
}

// This draws the whole cart on the page
function renderCartPage() {
    const container = document.getElementById("cart-items");
    const totalEl = document.getElementById("cart-total");
    if (!container || !totalEl) return;

    container.innerHTML = "";
    let total = 0;

    // this cart comes from common.js (state.cart)
    const items = (typeof state !== "undefined" && Array.isArray(state.cart))
        ? state.cart
        : [];

    if (!items.length) {
        container.textContent = "Your cart is empty.";
        totalEl.textContent = "$0";
        return;
    }

    items.forEach(item => {
        const p = findProductById(item.productId);
        if (!p) return; // product deleted or not found

        const unitPrice = Number(p.price) || 0;
        const line = unitPrice * item.qty;
        total += line;

        const row = document.createElement("div");
        row.className = "cart-item";

        row.innerHTML = `
            <img src="${p.image}" alt="${p.name}">
            <div>
                <div class="cart-name">${p.name}</div>

                <div class="cart-controls">
                    <button type="button" data-action="dec" data-id="${p.id}">-</button>
                    <span>${item.qty}</span>
                    <button type="button" data-action="inc" data-id="${p.id}">+</button>
                </div>

                <button type="button" class="nav-btn" data-action="del" data-id="${p.id}"
                    style="margin-top:0.4rem;padding:0.2rem 0.8rem;">
                    Delete
                </button>
            </div>

            <div class="cart-price">$${line.toFixed(2)}</div>
        `;

        container.appendChild(row);
    });

    totalEl.textContent = `$${total.toFixed(2)}`;
}

// when page loads we show cart, and hook up buttons
document.addEventListener("DOMContentLoaded", () => {
    renderCartPage();

    const container = document.getElementById("cart-items");
    if (!container) return;

    container.addEventListener("click", e => {
        const btn = e.target.closest("button[data-action]");
        if (!btn) return;

        const id = Number(btn.dataset.id);
        const action = btn.dataset.action;

        if (action === "inc") {
            updateCartQty(id, +1);
        } else if (action === "dec") {
            updateCartQty(id, -1);
        } else if (action === "del") {
            removeFromCart(id);
        }

        // redraw cart with new qtys
        renderCartPage();
    });
});
