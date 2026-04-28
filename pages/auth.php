<?php
/**
 * auth.php — IS Beauty
 * À inclure en HAUT de chaque page PHP (après session_start())
 * Normalise les variables de session quelle que soit leur origine.
 */

// Initialisation des variables globales pour éviter les warnings
$is_logged_in = false;
$user_prenom = '';
$user_nom = '';
$user_email = '';
$user_id = 0;
$user_role = 'client';

// Gestion de session compatible avec toutes les versions PHP
if (version_compare(PHP_VERSION, '5.4.0', '<')) {
    if (session_id() == '') {
        session_start();
    }
} else {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Compatibilité : login.php écrit $_SESSION['user'][...] 
// Toutes les pages lisent $_SESSION['user_id'] et $_SESSION['user_prenom']
// Ce fichier fait le pont entre les deux.
if (!isset($_SESSION['user_id']) && isset($_SESSION['user']['id'])) {
    $_SESSION['user_id']     = (int)$_SESSION['user']['id'];
    $_SESSION['user_prenom'] = (string)($_SESSION['user']['prenom'] ?? '');
    $_SESSION['user_nom']    = (string)($_SESSION['user']['nom'] ?? '');
    $_SESSION['user_email']  = (string)($_SESSION['user']['email'] ?? '');
    if (isset($_SESSION['user']['role'])) {
        $_SESSION['user_role'] = (string)$_SESSION['user']['role'];
    }
}

// Mise à jour des variables globales
$is_logged_in = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
$user_prenom  = $is_logged_in ? htmlspecialchars((string)($_SESSION['user_prenom'] ?? ''), ENT_QUOTES, 'UTF-8') : '';
$user_nom     = $is_logged_in ? htmlspecialchars((string)($_SESSION['user_nom'] ?? ''), ENT_QUOTES, 'UTF-8') : '';
$user_email   = $is_logged_in ? htmlspecialchars((string)($_SESSION['user_email'] ?? ''), ENT_QUOTES, 'UTF-8') : '';
$user_id      = $is_logged_in ? (int)$_SESSION['user_id'] : 0;
$user_role    = $is_logged_in ? (string)($_SESSION['user_role'] ?? 'client') : 'client';

/**
 * Bloc nav connecté/déconnecté — réutilisable dans le HTML de chaque page
 * Usage : <?php echo navUserBlock('logout.php'); ?>
 * 
 * @param string $logout_path Chemin vers la page de déconnexion
 * @param string $login_path Chemin vers la page de connexion
 * @param string $register_path Chemin vers la page d'inscription
 * @return string
 */
function navUserBlock($logout_path = 'logout.php', $login_path = 'login.php', $register_path = 'register.php') {
    global $is_logged_in, $user_prenom;
    
    if ($is_logged_in) {
        $prenom = htmlspecialchars($user_prenom, ENT_QUOTES, 'UTF-8');
        return '
        <div class="user-menu" style="position:relative">
          <button class="user-btn" onclick="var d=this.nextElementSibling;var v=d.style.visibility===\'visible\';d.style.opacity=v?\'0\':\'1\';d.style.visibility=v?\'hidden\':\'visible\'" style="display:flex;align-items:center;gap:8px;padding:8px 16px;border-radius:50px;background:var(--rose-pale);color:var(--rose);border:none;cursor:pointer;font-family:inherit;font-size:.82rem;font-weight:500;transition:.3s ease">
            👤 ' . $prenom . ' ▾
          </button>
          <div style="position:absolute;top:calc(100% + 8px);right:0;background:#fff;border-radius:12px;box-shadow:0 16px 48px rgba(61,49,53,.14);border:1px solid rgba(176,137,145,.12);min-width:180px;padding:8px;opacity:0;visibility:hidden;transition:all .3s ease;z-index:300">
            <a href="' . htmlspecialchars($logout_path, ENT_QUOTES, 'UTF-8') . '" style="display:flex;align-items:center;gap:10px;padding:10px 16px;border-radius:8px;font-size:.84rem;color:#c0392b;text-decoration:none;transition:.3s ease" onmouseover="this.style.background=\'#fff5f5\'" onmouseout="this.style.background=\'transparent\'">🚪 Se déconnecter</a>
          </div>
        </div>';
    } else {
        return '
        <a href="' . htmlspecialchars($login_path, ENT_QUOTES, 'UTF-8') . '" style="font-size:.82rem;font-weight:500;color:var(--brown-mid);text-transform:uppercase;text-decoration:none;padding:8px 14px;border-radius:50px;transition:.3s ease" onmouseover="this.style.background=\'var(--rose-pale)\';this.style.color=\'var(--rose)\'" onmouseout="this.style.background=\'transparent\';this.style.color=\'var(--brown-mid)\'">Connexion</a>
        <a href="' . htmlspecialchars($register_path, ENT_QUOTES, 'UTF-8') . '" style="font-size:.75rem;font-weight:500;padding:8px 18px;border-radius:50px;background:var(--rose);color:white;text-decoration:none;transition:.3s ease" onmouseover="this.style.background=\'var(--rose-dark)\'" onmouseout="this.style.background=\'var(--rose)\'">S\'inscrire</a>';
    }
}

/**
 * Bloc JS panier — réutilisable dans le <script> de chaque page
 * Usage : <?php echo cartJS(); ?>
 * 
 * @return string
 */
function cartJS() {
    global $is_logged_in, $user_id;
    $cart_key = $is_logged_in ? 'isb_cart_' . (int)$user_id : 'isb_cart_guest';
    
    return '<script>
    const CART_KEY = \"' . $cart_key . '\";

    function getCart() {
        try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; } catch { return []; }
    }
    function saveCart(items) {
        localStorage.setItem(CART_KEY, JSON.stringify(items));
    }
    function addToCart(id, name, price, emoji, cat, bg) {
        var items = getCart();
        var ex = items.find(function(i) { return i.id === id; });
        if (ex) { ex.qty++; } else { items.push({id:id, qty:1, name:name, price:price, emoji:emoji||"🛍️", cat:cat||"", bg:bg||"#fdf7f8"}); }
        saveCart(items);
        updateCartBadge();
        showToast((name || "Produit") + " ajouté au panier 🛒");
    }
    function updateCartBadge() {
        var c = getCart().reduce(function(s, i) { return s + i.qty; }, 0);
        document.querySelectorAll(".cart-badge, #cart-badge").forEach(function(b) {
            b.textContent = c;
            b.style.display = c > 0 ? "flex" : "none";
        });
    }
    function showToast(msg) {
        var box = document.getElementById("toast-box");
        if (!box) {
            box = document.createElement("div");
            box.id = "toast-box";
            box.style.cssText = "position:fixed;bottom:28px;right:28px;z-index:9999;display:flex;flex-direction:column;gap:10px";
            document.body.appendChild(box);
        }
        var t = document.createElement("div");
        t.style.cssText = "background:#3d3135;color:white;padding:13px 20px;border-radius:10px;font-size:.85rem;display:flex;align-items:center;gap:10px;box-shadow:0 8px 32px rgba(61,49,53,.2);animation:toastIn .3s ease;border-left:4px solid #b08991;min-width:250px";
        t.innerHTML = "<span>✨</span><span>" + msg + "</span>";
        box.appendChild(t);
        setTimeout(function() { t.style.animation = "toastIn .3s ease reverse"; setTimeout(function() { t.remove(); }, 300); }, 2800);
    }
    if (!document.getElementById("toast-anim")) {
        var s = document.createElement("style");
        s.id = "toast-anim";
        s.textContent = "@keyframes toastIn{from{transform:translateX(120%);opacity:0}to{transform:none;opacity:1}}";
        document.head.appendChild(s);
    }
    document.addEventListener("DOMContentLoaded", updateCartBadge);
    </script>';
}