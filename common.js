/* 
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 11/22/2025
    Last Modified: 12/11/2025
    Filename: common.js
    Purpose: Here we keep small shared logic for the Jutta site.
             Right now it handles:
             - cart state in localStorage
             - simple text cleaning
             - showing rating text for products
*/

const JUTTA_STORAGE_KEY = "jutta_state_v1";

/* default shape for our state */
const defaultState = {
    cart: []   // each item looks like { productId, qty }
};

/* here we load state from localStorage or start with empty cart */
function loadState() {
    const raw = localStorage.getItem(JUTTA_STORAGE_KEY);
    if (!raw) {
        return structuredClone(defaultState);
    }
    try {
        return JSON.parse(raw);
    } catch {
        // if something goes wrong reading JSON we now just reset cart
        return structuredClone(defaultState);
    }
}

/* Saves the  whole state object back to browser storage */
function saveState(state) {
    localStorage.setItem(JUTTA_STORAGE_KEY, JSON.stringify(state));
}

/* this holds our in-memory state while user is browsing */
let state = loadState();

/* small helper to clean user input text a bit */
function clean(str) {
    if (str == null) return "";
    const trimmed = str.trim();
    // extra safety so nobody sneaks script tags
    if (/<\s*script/gi.test(trimmed)) return "";
    return trimmed;
}

/* 
   This helper builds rating text for a product.
   It  tries DB fields (avg_rating, review_count),
*/
function productAvgRating(product) {
    // We only use database values now (review_count + avg_rating)
    const dbCount = product.review_count ?? product.reviewCount;
    const dbAvg   = product.avg_rating   ?? product.avgRating;

    // If DB provided review summary and count is > 0
    if (typeof dbCount !== "undefined" && dbCount !== null && Number(dbCount) > 0) {
        const count = Number(dbCount);
        const avg   = Number(dbAvg || 0).toFixed(1);
        return `${avg} (${count} review${count === 1 ? "" : "s"})`;
    }

    // If no reviews in DB
    return "No reviews";
}


/* These are important CART FUNCTIONS */

/* add one of this product into cart, or increase quantity if already there */
function addToCart(productId) {
    const item = state.cart.find(c => c.productId === productId);
    if (item) {
        item.qty += 1;
    } else {
        state.cart.push({ productId, qty: 1 });
    }
    saveState(state);
}

/* change quantity by +1 or -1 and remove if it hits zero or less */
function updateCartQty(productId, delta) {
    const item = state.cart.find(c => c.productId === productId);
    if (!item) return;

    item.qty += delta;

    if (item.qty <= 0) {
        state.cart = state.cart.filter(c => c.productId !== productId);
    }
    saveState(state);
}

/* remove a product fully from cart */
function removeFromCart(productId) {
    state.cart = state.cart.filter(c => c.productId !== productId);
    saveState(state);
}

/* 
   this small helper is still called in home.js.
*/
function renderAuthStatus(elementId) {
    const el = document.getElementById(elementId);
    if (!el) return;
    // for now we do not show login name from JS, so just keep it empty text
    el.textContent = "";
}
