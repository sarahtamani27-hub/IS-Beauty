<?php
require_once 'auth.php';
require_once 'db.php';

// Compter les produits par catégorie
$stmtCount = $pdo->query("SELECT categorie, COUNT(*) as total FROM produits GROUP BY categorie");
$countByCat = [];
foreach ($stmtCount->fetchAll() as $row) {
    $countByCat[$row['categorie']] = $row['total'];
}

// Récupérer les bestsellers (badge = 'bestseller') toutes catégories
$stmtBest = $pdo->prepare("SELECT * FROM produits WHERE badge = 'bestseller' ORDER BY RAND() LIMIT 6");
$stmtBest->execute();
$bestsellers = $stmtBest->fetchAll();

// Emoji par catégorie
$emojiMap = ['Maquillage' => '💄', 'Soins Cheveux' => '💇', 'Parfums' => '🌸', 'Soins Visage' => '✨'];
$bgMap = [
    'Maquillage'    => 'linear-gradient(135deg,#e8b4c8,#d4a5b0)',
    'Soins Cheveux' => 'linear-gradient(135deg,#d9bcc9,#c8a7b6)',
    'Parfums'       => 'linear-gradient(135deg,#a89099,#b8a0a8)',
    'Soins Visage'  => 'linear-gradient(135deg,#f0d8e0,#e8c8d4)',
];
$hrefMap = ['Maquillage' => 'maquillage.php', 'Soins Cheveux' => 'hair_care.php', 'Parfums' => 'parfums.php', 'Soins Visage' => '#'];
$descMap = [
    'Maquillage'    => 'Teint, yeux, lèvres',
    'Soins Cheveux' => 'Shampooings, masques, huiles',
    'Parfums'       => 'Florale, orientale, boisée',
    'Soins Visage'  => 'Sérums, crèmes, gommages',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits - IS Beauty</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500;1,600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --rose:#b08991; --rose-dark:#8a6270; --rose-light:#f0dde1;
            --rose-pale:#fdf7f8; --cream:#f7f4f0; --brown:#3d3135;
            --brown-mid:#6b545a; --gold:#c9a96e; --white:#ffffff;
            --shadow:0 8px 32px rgba(61,49,53,.10); --shadow-sm:0 2px 12px rgba(61,49,53,.08);
            --tr:.3s cubic-bezier(.4,0,.2,1); --radius:12px; --header-height:72px;
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
        html{scroll-behavior:smooth;}
        body{font-family:'Jost',sans-serif;background:var(--cream);color:var(--brown);-webkit-font-smoothing:antialiased;}
        a{text-decoration:none;color:inherit;transition:var(--tr);}
        ul{list-style:none;}
        .container{max-width:1200px;margin:0 auto;padding:0 48px;}

        header{position:fixed;inset:0 0 auto 0;z-index:1000;background:rgba(247,244,240,.96);backdrop-filter:blur(12px);border-bottom:1px solid rgba(176,137,145,.15);box-shadow:var(--shadow-sm);}
        .header-inner{max-width:1200px;margin:0 auto;padding:0 48px;height:var(--header-height);display:flex;align-items:center;justify-content:space-between;}
        .logo{font-family:'Cormorant Garamond',serif;font-size:1.9rem;font-weight:400;font-style:italic;color:var(--rose);}
        nav ul{display:flex;align-items:center;gap:8px;}
        nav ul li a{display:flex;align-items:center;gap:5px;padding:8px 16px;font-size:.82rem;font-weight:500;letter-spacing:.06em;text-transform:uppercase;color:var(--brown-mid);border-radius:50px;transition:var(--tr);}
        nav ul li a:hover,nav ul li a.active{color:var(--rose);background:var(--rose-pale);}
        .nav-right{display:flex;align-items:center;gap:12px;}
        .nav-icon-btn{width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1rem;cursor:pointer;color:var(--brown-mid);background:none;border:none;transition:var(--tr);position:relative;}
        .nav-icon-btn:hover{background:var(--rose-pale);color:var(--rose);}
        .cart-badge{position:absolute;top:0;right:0;width:16px;height:16px;border-radius:50%;background:var(--rose);color:white;font-size:.58rem;font-weight:700;display:none;align-items:center;justify-content:center;}

        .page-hero{margin-top:var(--header-height);padding:80px 0 64px;background:linear-gradient(135deg,#e8c4cc 0%,#d4a5b0 50%,#c8a0b0 100%);text-align:center;position:relative;overflow:hidden;}
        .page-hero::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 50% 0%,rgba(255,255,255,.2) 0%,transparent 70%);}
        .page-hero-content{position:relative;z-index:1;}
        .page-hero h1{font-family:'Cormorant Garamond',serif;font-size:clamp(2.5rem,5vw,4rem);font-weight:300;color:var(--brown);margin-bottom:12px;}
        .page-hero h1 em{font-style:italic;color:white;}
        .page-hero p{font-family:'Cormorant Garamond',serif;font-size:1.15rem;color:var(--brown);opacity:.85;font-style:italic;}

        .categories-section{padding:80px 0;background:var(--white);}
        .section-title{font-family:'Cormorant Garamond',serif;font-size:clamp(1.8rem,3vw,2.5rem);font-weight:300;color:var(--brown);margin-bottom:48px;text-align:center;}
        .section-title em{font-style:italic;color:var(--rose);}
        .categories-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:28px;}

        .category-card{border-radius:var(--radius);overflow:hidden;transition:var(--tr);cursor:pointer;position:relative;height:320px;display:flex;align-items:flex-end;}
        .category-card:hover{transform:translateY(-6px);box-shadow:var(--shadow);}
        .cat-bg{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:6rem;transition:transform .5s ease;}
        .category-card:hover .cat-bg{transform:scale(1.05);}
        .cat-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(61,49,53,.75) 0%,transparent 60%);}
        .cat-info{position:relative;z-index:1;padding:28px;color:white;}
        .cat-label{font-size:.68rem;font-weight:600;letter-spacing:.14em;text-transform:uppercase;opacity:.8;margin-bottom:6px;}
        .cat-name{font-family:'Cormorant Garamond',serif;font-size:1.8rem;font-weight:400;font-style:italic;margin-bottom:8px;}
        .cat-count{font-size:.8rem;opacity:.75;}
        .cat-btn{display:inline-block;margin-top:14px;padding:8px 20px;background:var(--rose);color:white;border-radius:50px;font-size:.78rem;font-weight:500;transition:var(--tr);}
        .cat-btn:hover{background:var(--rose-dark);}

        .bestsellers-section{padding:80px 0;background:var(--cream);}
        .products-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:24px;}
        .product-card{background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;transition:var(--tr);}
        .product-card:hover{transform:translateY(-6px);box-shadow:var(--shadow);}
        .product-img{height:220px;display:flex;align-items:center;justify-content:center;font-size:4rem;position:relative;overflow:hidden;background:linear-gradient(135deg,var(--rose-pale),var(--rose-light));}
        .product-img img{width:100%;height:100%;object-fit:cover;position:absolute;inset:0;}
        .product-badge-tag{position:absolute;top:12px;left:12px;padding:4px 12px;border-radius:50px;font-size:.62rem;font-weight:700;text-transform:uppercase;background:var(--brown);color:white;z-index:1;}
        .product-info{padding:18px 20px;}
        .product-cat{font-size:.66rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:var(--rose);margin-bottom:4px;}
        .product-name{font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:600;font-style:italic;color:var(--brown);margin-bottom:6px;}
        .product-desc{font-size:.75rem;color:var(--brown-mid);margin-bottom:10px;}
        .product-footer{display:flex;align-items:center;justify-content:space-between;}
        .product-price{font-family:'Cormorant Garamond',serif;font-size:1.15rem;font-weight:600;}
        .add-btn{padding:8px 18px;background:var(--rose);color:white;border:none;border-radius:50px;font-family:'Jost',sans-serif;font-size:.78rem;font-weight:500;cursor:pointer;transition:var(--tr);}
        .add-btn:hover{background:var(--rose-dark);}

        .toast-box{position:fixed;bottom:28px;right:28px;z-index:9999;display:flex;flex-direction:column;gap:10px;}
        .toast{background:var(--brown);color:white;padding:13px 20px;border-radius:10px;font-size:.85rem;display:flex;align-items:center;gap:10px;box-shadow:var(--shadow);animation:toastIn .3s ease;border-left:4px solid var(--rose);min-width:250px;}
        @keyframes toastIn{from{transform:translateX(120%);opacity:0}to{transform:none;opacity:1}}

        footer{background:var(--brown);color:rgba(255,255,255,.7);padding:48px 0 0;}
        .footer-bottom{border-top:1px solid rgba(255,255,255,.08);padding:22px 0;display:flex;align-items:center;justify-content:space-between;font-size:.75rem;color:rgba(255,255,255,.3);}
        .footer-logo{font-family:'Cormorant Garamond',serif;font-size:1.5rem;font-style:italic;color:var(--rose-light);}

        @media(max-width:768px){nav{display:none;}.header-inner,.container{padding:0 24px;}.categories-grid{grid-template-columns:1fr;}.footer-bottom{flex-direction:column;gap:8px;text-align:center;}}
    </style>
</head>
<body>

<header>
    <div class="header-inner">
        <a href="../index.php" class="logo">IS Beauty</a>
        <nav>
            <ul>
                <li><a href="../index.php">Accueil</a></li>
                <li><a href="products.php" class="active">Produits</a></li>
                <li><a href="maquillage.php">Maquillage</a></li>
                <li><a href="hair_care.php">Cheveux</a></li>
                <li><a href="parfums.php">Parfums</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
                <div class="nav-right">
            <?php echo navUserBlock('logout.php'); ?>
            <button class="nav-icon-btn" onclick="location.href='panier.php'" title="Panier" style="position:relative">
                🛒 <span class="cart-badge" id="cart-badge" style="position:absolute;top:0;right:0;width:16px;height:16px;border-radius:50%;background:var(--rose);color:white;font-size:.58rem;font-weight:700;display:none;align-items:center;justify-content:center">0</span>
            </button>
        </div>
    </div>
</header>

<section class="page-hero">
    <div class="page-hero-content">
        <h1>Tous nos <em>Produits</em></h1>
        <p>Explorez l'univers IS Beauty — maquillage, soins cheveux & parfums</p>
    </div>
</section>

<!-- CATÉGORIES -->
<section class="categories-section">
    <div class="container">
        <h2 class="section-title">Nos <em>Univers</em></h2>
        <div class="categories-grid">
            <?php foreach ($countByCat as $cat => $total):
                $href    = $hrefMap[$cat]  ?? '#';
                $bg      = $bgMap[$cat]    ?? 'linear-gradient(135deg,var(--rose-pale),var(--rose-light))';
                $emoji   = $emojiMap[$cat] ?? '✨';
                $desc    = $descMap[$cat]  ?? '';
            ?>
            <a href="<?= $href ?>" class="category-card">
                <div class="cat-bg" style="background:<?= $bg ?>"><?= $emoji ?></div>
                <div class="cat-overlay"></div>
                <div class="cat-info">
                    <div class="cat-label">Collection</div>
                    <div class="cat-name"><?= htmlspecialchars($cat) ?></div>
                    <div class="cat-count"><?= $total ?> produit<?= $total > 1 ? 's' : '' ?> · <?= htmlspecialchars($desc) ?></div>
                    <span class="cat-btn">Découvrir →</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- BESTSELLERS -->
<section class="bestsellers-section">
    <div class="container">
        <h2 class="section-title">Nos <em>Bestsellers</em></h2>
        <div class="products-grid">
            <?php foreach ($bestsellers as $p):
                $emoji = $emojiMap[$p['categorie']] ?? '✨';
            ?>
            <div class="product-card">
                <div class="product-img">
                    <span class="product-badge-tag">Best seller</span>
                    <?php if ($p['image']): ?>
                        <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>" loading="lazy">
                    <?php else: ?>
                        <?= $emoji ?>
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <div class="product-cat"><?= htmlspecialchars($p['categorie']) ?></div>
                    <div class="product-name"><?= htmlspecialchars($p['nom']) ?></div>
                    <div class="product-desc"><?= htmlspecialchars($p['description']) ?></div>
                    <div class="product-footer">
                        <div class="product-price"><?= number_format($p['prix'], 2, ',', ' ') ?> €</div>
                        <button class="add-btn"
                            onclick="addToCart(<?= $p['id'] ?>, <?= json_encode($p['nom']) ?>, <?= $p['prix'] ?>, <?= json_encode($emoji) ?>, <?= json_encode($p['categorie']) ?>)">
                            + Panier
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <div class="footer-bottom">
            <span class="footer-logo">IS Beauty</span>
            <span>© 2026 IS Beauty — Tous droits réservés</span>
            <span>CGV · Confidentialité · Cookies</span>
        </div>
    </div>
</footer>

<div class="toast-box" id="toast-box"></div>

<script>
    <?php echo cartJS(); ?>
        showToast(name + ' ajouté au panier 🛒');
    

    function updateCartBadge() {
        const b = document.getElementById('cart-badge');
        const c = getCart().reduce((s, i) => s + i.qty, 0);
        b.textContent = c; b.style.display = c > 0 ? 'flex' : 'none';
    }

    function showToast(msg) {
        const box = document.getElementById('toast-box');
        const t = document.createElement('div');
        t.className = 'toast';
        t.innerHTML = '<span>✨</span><span>' + msg + '</span>';
        box.appendChild(t);
        setTimeout(() => { t.style.animation = 'toastIn .3s ease reverse'; setTimeout(() => t.remove(), 300); }, 2800);
    }

    updateCartBadge();
</script>
</body>
</html>