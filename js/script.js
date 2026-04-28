// ===================================
// IS BEAUTY — main.js
// ===================================

// ===================================
// HAMBURGER MENU TOGGLE
// ===================================
const hamburger = document.getElementById('hamburger');
const navMenu   = document.getElementById('navMenu');

if (hamburger && navMenu) {
    hamburger.addEventListener('click', () => {
        navMenu.classList.toggle('active');
        hamburger.classList.toggle('active');
    });

    // Fermer le menu en cliquant en dehors
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.nav-wrapper')) {
            navMenu.classList.remove('active');
            hamburger.classList.remove('active');
        }
    });
}

// ===================================
// SMOOTH SCROLLING
// ===================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            if (navMenu)   navMenu.classList.remove('active');
            if (hamburger) hamburger.classList.remove('active');
        }
    });
});

// ===================================
// HEADER SCROLL EFFECT
// ===================================
// Compatible avec <header> (balise) ET .header (classe)
const headerEl = document.querySelector('header') || document.querySelector('.header');

if (headerEl) {
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 10) {
            headerEl.classList.add('scrolled');
        } else {
            headerEl.classList.remove('scrolled');
        }
    });
}

// ===================================
// PANIER — localStorage (clé isb_cart)
// Compatible avec toutes les pages du site
// ===================================
const CART_KEY = 'isb_cart';

function getCart() {
    try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; }
    catch { return []; }
}

function saveCart(items) {
    localStorage.setItem(CART_KEY, JSON.stringify(items));
}

function addToCart(id, name, price) {
    const items = getCart();
    const existing = items.find(i => i.id === id);
    if (existing) {
        existing.qty++;
    } else {
        items.push({ id, name, price, qty: 1 });
    }
    saveCart(items);
    updateCartBadge();
    showToast(`${name} ajouté au panier 🛒`);
}

function updateCartBadge() {
    const badges = document.querySelectorAll('.cart-badge, .cart-count');
    const total  = getCart().reduce((s, i) => s + i.qty, 0);
    badges.forEach(b => {
        b.textContent = total;
        b.style.display = total > 0 ? 'flex' : 'none';
    });
}

// Boutons "Ajouter au panier" génériques (pages produits)
document.querySelectorAll('[data-add-to-cart]').forEach(btn => {
    btn.addEventListener('click', function () {
        const id    = parseInt(this.dataset.id);
        const name  = this.dataset.name  || 'Produit';
        const price = parseFloat(this.dataset.price) || 0;
        addToCart(id, name, price);

        // Feedback visuel
        const original = this.textContent;
        this.textContent = 'Ajouté ✓';
        this.style.background = '#6a9c7a';
        setTimeout(() => {
            this.textContent = original;
            this.style.background = '';
        }, 2000);
    });
});

// ===================================
// WISHLIST — localStorage (clé isb_wl)
// ===================================
const WL_KEY = 'isb_wl';

function getWishlist() {
    try { return JSON.parse(localStorage.getItem(WL_KEY)) || []; }
    catch { return []; }
}

function toggleWishlist(id, btn) {
    const wl = getWishlist();
    const idx = wl.indexOf(id);
    if (idx > -1) {
        wl.splice(idx, 1);
        if (btn) btn.textContent = '🤍';
        showToast('Retiré des favoris');
    } else {
        wl.push(id);
        if (btn) btn.textContent = '❤️';
        showToast('Ajouté aux favoris 💖');
    }
    localStorage.setItem(WL_KEY, JSON.stringify(wl));
}

// ===================================
// TOAST NOTIFICATIONS
// ===================================
function showToast(msg, type = '') {
    let box = document.getElementById('toast-box');
    if (!box) {
        box = document.createElement('div');
        box.id = 'toast-box';
        box.style.cssText = 'position:fixed;bottom:28px;right:28px;z-index:9999;display:flex;flex-direction:column;gap:10px;';
        document.body.appendChild(box);
    }

    const icons = { cart:'🛒', del:'🗑️', ok:'✅', '':'✨' };
    const t = document.createElement('div');
    t.style.cssText = `
        background:#3d3135;color:white;padding:13px 20px;border-radius:10px;
        font-size:.85rem;display:flex;align-items:center;gap:10px;
        box-shadow:0 8px 32px rgba(61,49,53,.10);
        border-left:4px solid #b08991;min-width:250px;
        animation:toastIn .3s ease;font-family:'Jost',sans-serif;
    `;

    // Injection du keyframe si pas déjà fait
    if (!document.getElementById('toast-style')) {
        const style = document.createElement('style');
        style.id = 'toast-style';
        style.textContent = '@keyframes toastIn{from{transform:translateX(120%);opacity:0}to{transform:none;opacity:1}}';
        document.head.appendChild(style);
    }

    t.innerHTML = `<span>${icons[type] || '✨'}</span><span>${msg}</span>`;
    box.appendChild(t);

    setTimeout(() => {
        t.style.animation = 'toastIn .3s ease reverse';
        setTimeout(() => t.remove(), 300);
    }, 2800);
}

// ===================================
// FORMULAIRE DE CONNEXION
// ===================================
const loginForm = document.getElementById('loginForm');
if (loginForm) {
    loginForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const email    = document.getElementById('email')?.value?.trim();
        const password = document.getElementById('password')?.value;

        if (!email || !password) {
            showToast('Veuillez remplir tous les champs');
            return;
        }

        // Simulation connexion (à remplacer par un appel backend)
        console.log('Connexion :', { email });
        showToast('Connexion réussie ! Bienvenue 💖', 'ok');
        setTimeout(() => { window.location.href = 'index.html'; }, 1200);
    });
}

// ===================================
// FORMULAIRE D'INSCRIPTION
// ===================================
const registerForm = document.getElementById('registerForm');
if (registerForm) {
    registerForm.addEventListener('submit', (e) => {
        e.preventDefault();

        const firstName       = document.getElementById('firstName')?.value?.trim();
        const lastName        = document.getElementById('lastName')?.value?.trim();
        const email           = document.getElementById('emailRegister')?.value?.trim();
        const password        = document.getElementById('passwordRegister')?.value;
        const confirmPassword = document.getElementById('confirmPassword')?.value;
        const terms           = document.querySelector('input[name="terms"]')?.checked;

        if (!firstName || !lastName || !email || !password || !confirmPassword) {
            showToast('Veuillez remplir tous les champs obligatoires');
            return;
        }
        if (password.length < 8) {
            showToast('Le mot de passe doit contenir au moins 8 caractères');
            return;
        }
        if (password !== confirmPassword) {
            showToast('Les mots de passe ne correspondent pas');
            return;
        }
        if (!terms) {
            showToast("Veuillez accepter les conditions d'utilisation");
            return;
        }

        // Simulation inscription (à remplacer par un appel backend)
        console.log('Inscription :', { firstName, lastName, email });
        showToast('Inscription réussie ! Bienvenue sur IS Beauty 🌸', 'ok');
        setTimeout(() => { window.location.href = 'login.html'; }, 1200);
    });
}

// ===================================
// SCROLL ANIMATIONS (fade-in)
// Compatible avec la classe .fade-in utilisée dans les pages
// ===================================
const fadeObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            // Respecte les transition-delay déjà définis inline
            if (!entry.target.style.transitionDelay) {
                entry.target.style.transitionDelay = '0s';
            }
            entry.target.classList.add('visible');
            fadeObserver.unobserve(entry.target); // Performance
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.fade-in').forEach(el => fadeObserver.observe(el));

// ===================================
// INIT AU CHARGEMENT
// ===================================
document.addEventListener('DOMContentLoaded', () => {
    updateCartBadge();
});