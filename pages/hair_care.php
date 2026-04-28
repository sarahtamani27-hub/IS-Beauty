<?php
require_once 'auth.php';
require_once 'connexion.php';

$sql = "SELECT * FROM produits WHERE categorie = 'Soins Cheveux' ORDER BY id";
$result = mysqli_query($conn, $sql);
if (!$result) { die("Erreur SQL : " . mysqli_error($conn)); }
$hairProducts = [];
while ($row = mysqli_fetch_assoc($result)) { $hairProducts[] = $row; }

$bgColors = [
  'Shampoings'       => 'linear-gradient(145deg,#e0eff5,#bcd8e8)',
  'Après-shampoings' => 'linear-gradient(145deg,#dff0ea,#b8ddd0)',
  'Masques'          => 'linear-gradient(145deg,#f0e8f5,#d8bcec)',
  'Huiles'           => 'linear-gradient(145deg,#f5f0e0,#e8dbb8)',
  'Sérums'           => 'linear-gradient(145deg,#e8f5f0,#b8e0d4)',
  'Traitements'      => 'linear-gradient(145deg,#f5e8e0,#e8c8b0)',
];
$emojis = [
  'Shampoings'       => '🧴',
  'Après-shampoings' => '💧',
  'Masques'          => '✨',
  'Huiles'           => '🌿',
  'Sérums'           => '💎',
  'Traitements'      => '🔬',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Soins Cheveux — IS Beauty</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg:#f5f0eb; --bg2:#ede8e1; --white:#fff;
      --dark:#1a1a18; --mid:#5c5a56; --light:#9a9690;
      --accent:#8a7c6e; --green:#4a5a48; --rose:#c4a882;
      --tr:.35s cubic-bezier(.4,0,.2,1);
    }
    *{box-sizing:border-box;margin:0;padding:0;}
    html{scroll-behavior:smooth;}
    body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--dark);overflow-x:hidden;}
    a{text-decoration:none;color:inherit;}
    ul{list-style:none;}
    ::-webkit-scrollbar{width:4px;}
    ::-webkit-scrollbar-thumb{background:var(--accent);border-radius:99px;}

    /* HEADER */
    header{position:fixed;top:0;left:0;right:0;z-index:1000;height:64px;padding:0 40px;display:flex;align-items:center;justify-content:space-between;background:rgba(245,240,235,.95);backdrop-filter:blur(20px);border-bottom:1px solid rgba(154,150,144,.15);transition:box-shadow var(--tr);}
    header.scrolled{box-shadow:0 2px 20px rgba(0,0,0,.06);}
    .logo{font-family:'Playfair Display',serif;font-size:1.5rem;font-style:italic;font-weight:700;color:var(--dark);}
    nav{display:flex;align-items:center;}
    .nav-dd{position:relative;}
    nav a,.nav-dd>a{padding:8px 14px;font-size:.78rem;font-weight:400;letter-spacing:.08em;text-transform:uppercase;color:var(--mid);transition:color var(--tr);}
    nav a:hover,.nav-dd>a:hover{color:var(--dark);}
    .arr{font-size:.55rem;transition:transform var(--tr);}
    .nav-dd:hover .arr{transform:rotate(180deg);}
    .dd-menu{position:absolute;top:calc(100% + 8px);left:50%;transform:translateX(-50%) translateY(-6px);background:var(--white);border-radius:12px;box-shadow:0 12px 40px rgba(0,0,0,.1);border:1px solid rgba(0,0,0,.06);min-width:220px;padding:8px;opacity:0;visibility:hidden;transition:all var(--tr);pointer-events:none;}
    .nav-dd:hover .dd-menu{opacity:1;visibility:visible;transform:translateX(-50%) translateY(0);pointer-events:auto;}
    .dd-menu a{display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:8px;font-size:.82rem;letter-spacing:0;text-transform:none;color:var(--mid);transition:var(--tr);}
    .dd-menu a:hover{background:var(--bg);color:var(--dark);}
    .dd-div{height:1px;background:rgba(0,0,0,.06);margin:4px 10px;}
    .header-right{display:flex;align-items:center;gap:8px;}
    .btn-sm{padding:8px 18px;border-radius:50px;font-family:'Inter',sans-serif;font-size:.75rem;font-weight:500;letter-spacing:.06em;text-transform:uppercase;cursor:pointer;border:none;transition:var(--tr);}
    .btn-dark{background:var(--dark);color:white;}
    .btn-dark:hover{background:#333;}
    .btn-outline-dark{background:transparent;color:var(--dark);border:1px solid var(--dark);}
    .btn-outline-dark:hover{background:var(--dark);color:white;}
    .cart-btn{width:36px;height:36px;border-radius:50%;background:none;border:none;cursor:pointer;font-size:.95rem;display:flex;align-items:center;justify-content:center;color:var(--mid);transition:var(--tr);position:relative;}
    .cart-btn:hover{background:var(--bg2);color:var(--dark);}
    .cart-badge{position:absolute;top:-1px;right:-1px;width:15px;height:15px;border-radius:50%;background:var(--dark);color:white;font-size:.52rem;font-weight:600;display:none;align-items:center;justify-content:center;}
    .user-menu{position:relative;}
    .user-btn{display:flex;align-items:center;gap:6px;padding:7px 14px;border-radius:50px;background:var(--bg2);color:var(--dark);border:none;cursor:pointer;font-family:'Inter',sans-serif;font-size:.78rem;font-weight:500;transition:var(--tr);}
    .user-btn:hover{background:#e0dbd4;}
    .user-dd{position:absolute;top:calc(100% + 8px);right:0;background:var(--white);border-radius:12px;box-shadow:0 12px 40px rgba(0,0,0,.1);border:1px solid rgba(0,0,0,.06);min-width:160px;padding:6px;opacity:0;visibility:hidden;transition:all var(--tr);}
    .user-menu:hover .user-dd{opacity:1;visibility:visible;}
    .user-dd a{display:flex;align-items:center;gap:8px;padding:9px 12px;border-radius:8px;font-size:.82rem;color:#c0392b;transition:var(--tr);}
    .user-dd a:hover{background:#fff5f5;}

    /* WELCOME */
    .welcome-bar{background:var(--dark);color:rgba(255,255,255,.8);text-align:center;padding:9px;font-size:.78rem;letter-spacing:.04em;margin-top:64px;}
    .welcome-bar strong{color:var(--rose);}

    /* PAGE HERO */
    .page-hero{
      margin-top:64px;
      background-image:url('https://media.istockphoto.com/id/1365604058/fr/photo/plan-recadr%C3%A9-dune-jeune-femme-m%C3%A9connaissable-utilisant-de-la-laque-en-studio-sur-fond-gris.jpg?s=612x612&w=0&k=20&c=0MLOW1ftvf-8dCN8pY7ZbpiOP03E6IZTW_GYJ8gWqZM=');
      background-size:cover;
      background-position:center center;
      background-repeat:no-repeat;
      background-color:#d8e8e0;
      padding:100px 0 80px;
      text-align:center;
      position:relative;
      overflow:hidden;
    }
    .page-hero::after{
      content:'';position:absolute;inset:0;
      background:linear-gradient(0deg,rgba(10,8,5,.65) 0%,rgba(10,8,5,.35) 60%,rgba(10,8,5,.2) 100%);
    }
    .page-hero-inner{position:relative;z-index:1;}
    .page-eyebrow{font-size:.7rem;font-weight:600;letter-spacing:.18em;text-transform:uppercase;color:rgba(255,255,255,.8);display:inline-flex;align-items:center;gap:12px;margin-bottom:16px;}
    .page-eyebrow::before,.page-eyebrow::after{content:'';width:24px;height:1px;background:rgba(255,255,255,.6);}
    .page-hero h1{font-family:'Playfair Display',serif;font-size:clamp(2.8rem,6vw,4.5rem);font-weight:700;color:white;margin-bottom:12px;letter-spacing:-.02em;line-height:1.1;}
    .page-hero h1 em{font-style:italic;font-weight:400;color:#c8e8d8;}
    .page-hero p{font-size:.95rem;font-weight:300;color:rgba(255,255,255,.8);font-style:italic;margin-bottom:28px;}
    .hero-stats{display:inline-flex;gap:40px;background:white;border-radius:50px;padding:14px 32px;box-shadow:0 4px 20px rgba(0,0,0,.06);border:1px solid rgba(0,0,0,.05);}
    .stat-item{text-align:center;}
    .stat-num{font-family:'Playfair Display',serif;font-size:1.4rem;font-weight:700;color:var(--dark);line-height:1;}
    .stat-label{font-size:.65rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;color:var(--light);margin-top:3px;}

    /* FILTRES */
    .filters-bar{background:var(--white);position:sticky;top:64px;z-index:100;border-bottom:1px solid rgba(0,0,0,.06);box-shadow:0 2px 12px rgba(0,0,0,.04);}
    .filters-inner{max-width:1180px;margin:0 auto;padding:16px 48px;display:flex;gap:8px;justify-content:center;flex-wrap:wrap;}
    .filter-pill{padding:9px 22px;border-radius:50px;font-family:'Inter',sans-serif;font-size:.78rem;font-weight:500;letter-spacing:.04em;color:var(--mid);background:var(--bg);border:1px solid transparent;cursor:pointer;transition:all var(--tr);}
    .filter-pill:hover{color:var(--dark);background:var(--bg2);}
    .filter-pill.active{background:var(--dark);color:white;border-color:var(--dark);}

    /* PRODUITS */
    .products-section{padding:64px 0 90px;background:var(--white);}
    .container{max-width:1180px;margin:0 auto;padding:0 48px;}
    .products-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:40px;}
    .products-header h2{font-family:'Playfair Display',serif;font-size:1.9rem;font-weight:700;color:var(--dark);}
    .products-count{display:inline-flex;align-items:center;gap:6px;font-size:.78rem;color:var(--light);font-weight:300;background:var(--bg);padding:6px 14px;border-radius:50px;}
    .products-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:22px;}

    .product-card{border-radius:20px;overflow:hidden;background:var(--white);transition:var(--tr);cursor:pointer;border:1px solid rgba(0,0,0,.06);box-shadow:0 2px 8px rgba(0,0,0,.04);}
    .product-card:hover{transform:translateY(-6px);box-shadow:0 20px 48px rgba(0,0,0,.1);border-color:rgba(196,168,130,.3);}
    .product-image-wrapper{height:240px;display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden;transition:var(--tr);}
    .product-card:hover .product-image-wrapper{transform:scale(1.02);}
    .product-img-real{width:100%;height:100%;object-fit:cover;position:absolute;inset:0;}
    .product-emoji{font-size:5rem;position:relative;z-index:1;transition:transform var(--tr);}
    .product-card:hover .product-emoji{transform:scale(1.1) rotate(-5deg);}
    .product-badge{position:absolute;top:14px;left:14px;z-index:2;padding:5px 12px;border-radius:50px;font-size:.6rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;}
    .bestseller{background:var(--dark);color:white;}
    .new{background:var(--green);color:white;}
    .sale{background:#e07060;color:white;}
    .product-wl{position:absolute;top:12px;right:12px;z-index:2;width:32px;height:32px;border-radius:50%;background:white;border:none;cursor:pointer;font-size:.85rem;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 10px rgba(0,0,0,.12);transition:var(--tr);}
    .product-wl:hover{background:var(--dark);color:white;transform:scale(1.1);}
    .product-info{padding:18px 18px 20px;}
    .product-category{font-size:.62rem;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:var(--rose);margin-bottom:6px;}
    .product-name{font-family:'Playfair Display',serif;font-size:1.05rem;font-weight:600;color:var(--dark);margin-bottom:5px;line-height:1.3;}
    .product-description{font-size:.76rem;color:var(--mid);margin-bottom:10px;line-height:1.55;}
    .product-rating{display:flex;align-items:center;gap:6px;margin-bottom:14px;}
    .stars{color:#e8c060;font-size:.8rem;letter-spacing:1px;}
    .rating-count{font-size:.7rem;color:var(--light);}
    .product-footer{display:flex;align-items:center;justify-content:space-between;padding-top:14px;border-top:1px solid rgba(0,0,0,.06);}
    .product-price{font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;color:var(--dark);}
    .add-to-cart-btn{display:flex;align-items:center;gap:6px;padding:8px 16px;border-radius:50px;background:var(--dark);color:white;border:none;cursor:pointer;font-family:'Inter',sans-serif;font-size:.72rem;font-weight:600;letter-spacing:.04em;text-transform:uppercase;transition:var(--tr);}
    .add-to-cart-btn:hover{background:var(--green);transform:translateY(-1px);}
    .empty-msg{grid-column:1/-1;text-align:center;padding:80px 0;color:var(--light);font-size:.95rem;font-style:italic;}

    /* FOOTER */
    footer{background:#111110;color:rgba(255,255,255,.5);padding:60px 0 0;}
    .footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:48px;margin-bottom:48px;}
    .footer-logo{font-family:'Playfair Display',serif;font-size:1.7rem;font-style:italic;font-weight:700;color:white;display:block;margin-bottom:12px;}
    .footer-brand p{font-size:.8rem;line-height:1.8;color:rgba(255,255,255,.35);max-width:220px;margin-bottom:18px;}
    .footer-social{display:flex;gap:8px;}
    .f-soc{width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.08);color:white;display:flex;align-items:center;justify-content:center;font-size:.82rem;cursor:pointer;transition:var(--tr);border:none;}
    .f-soc:hover{background:var(--accent);}
    footer h4{font-size:.68rem;font-weight:500;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.5);margin-bottom:16px;}
    footer ul li{margin-bottom:10px;}
    footer ul li a{font-size:.8rem;color:rgba(255,255,255,.35);transition:color var(--tr);}
    footer ul li a:hover{color:white;}
    .footer-bottom{border-top:1px solid rgba(255,255,255,.06);padding:20px 0;display:flex;align-items:center;justify-content:space-between;font-size:.72rem;}

    /* TOAST */
    .toast-box{position:fixed;bottom:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:8px;}
    .toast{background:var(--dark);color:white;padding:12px 18px;border-radius:10px;font-size:.82rem;display:flex;align-items:center;gap:10px;box-shadow:0 8px 24px rgba(0,0,0,.2);animation:tIn .3s ease;border-left:3px solid var(--rose);min-width:240px;}
    @keyframes tIn{from{transform:translateX(110%);opacity:0}to{transform:none;opacity:1}}

    @media(max-width:1024px){.products-grid{grid-template-columns:repeat(3,1fr);}.footer-grid{grid-template-columns:1fr 1fr;}}
    @media(max-width:768px){header{padding:0 20px;}nav{display:none;}.container{padding:0 20px;}.filters-inner{padding:12px 20px;}.products-grid{grid-template-columns:repeat(2,1fr);gap:14px;}.hero-stats{gap:20px;padding:12px 20px;}.footer-grid{grid-template-columns:1fr;}}
    @media(max-width:480px){.products-grid{grid-template-columns:1fr;}}
  </style>
</head>
<body>

<?php if($is_logged_in): ?>
<div class="welcome-bar">
  Bienvenue, <strong><?= htmlspecialchars($user_prenom) ?></strong> — Profitez de vos offres exclusives 🌿
</div>
<?php endif; ?>

<!-- HEADER -->
<header id="site-header">
  <a href="../index.php" class="logo">IS Beauty</a>
  <nav>
    <a href="../index.php">Accueil</a>
    <div class="nav-dd">
      <a href="javascript:void(0)">Produits <span class="arr">▾</span></a>
      <div class="dd-menu">
        <a href="maquillage.php"><span>💄</span><span><strong style="display:block;font-size:.82rem;color:var(--dark)">Maquillage</strong><small style="color:var(--light);font-size:.72rem">Teint, yeux, lèvres</small></span></a>
        <div class="dd-div"></div>
        <a href="hair_care.php"><span>💇</span><span><strong style="display:block;font-size:.82rem;color:var(--dark)">Soins Cheveux</strong><small style="color:var(--light);font-size:.72rem">Shampoings, masques</small></span></a>
        <div class="dd-div"></div>
        <a href="parfums.php"><span>🌸</span><span><strong style="display:block;font-size:.82rem;color:var(--dark)">Parfums</strong><small style="color:var(--light);font-size:.72rem">EDP, EDT, signature</small></span></a>
        <div class="dd-div"></div>
        <a href="skincare.php"><span>✨</span><span><strong style="display:block;font-size:.82rem;color:var(--dark)">Soins Visage</strong><small style="color:var(--light);font-size:.72rem">Sérums, crèmes, masques</small></span></a>
      </div>
    </div>
    <a href="contact.php">Contact</a>
  </nav>
  <div class="header-right">
    <?php if($is_logged_in): ?>
      <div class="user-menu">
        <button class="user-btn">👤 <?= htmlspecialchars($user_prenom) ?> ▾</button>
        <div class="user-dd"><a href="logout.php">🚪 Déconnexion</a></div>
      </div>
    <?php else: ?>
      <a href="login.php" class="btn-sm btn-outline-dark">Connexion</a>
      <a href="register.php" class="btn-sm btn-dark">S'inscrire</a>
    <?php endif; ?>
    <button class="cart-btn" onclick="location.href='panier.php'">
      🛒 <span class="cart-badge" id="cart-badge">0</span>
    </button>
  </div>
</header>

<!-- HERO PAGE -->
<section class="page-hero" <?php if(!$is_logged_in):?>style="margin-top:64px"<?php endif;?>>
  <div class="page-hero-inner">
    <div class="page-eyebrow">Collection 2026</div>
    <h1><em>Soins Cheveux</em></h1>
    <p>Des formules luxueuses pour des cheveux sublimes et éclatants</p>
    <div class="hero-stats">
      <div class="stat-item">
        <div class="stat-num"><?= count($hairProducts) ?>+</div>
        <div class="stat-label">Produits</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">6</div>
        <div class="stat-label">Catégories</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">100%</div>
        <div class="stat-label">Clean beauty</div>
      </div>
    </div>
  </div>
</section>

<!-- FILTRES -->
<div class="filters-bar">
  <div class="filters-inner">
    <button class="filter-pill active" data-filter="all">✦ Tous</button>
    <button class="filter-pill" data-filter="Shampoings">Shampoings</button>
    <button class="filter-pill" data-filter="Après-shampoings"> Après-shampoings</button>
    <button class="filter-pill" data-filter="Masques"> Masques</button>
    <button class="filter-pill" data-filter="Huiles"> Huiles</button>
    <button class="filter-pill" data-filter="Sérums"> Sérums</button>
    <button class="filter-pill" data-filter="Traitements">Traitements</button>
  </div>
</div>

<!-- PRODUITS -->
<section class="products-section">
  <div class="container">
    <div class="products-header">
      <h2>Notre sélection</h2>
      <span class="products-count"><?= count($hairProducts) ?> produit<?= count($hairProducts) > 1 ? 's' : '' ?></span>
    </div>
    <div class="products-grid" id="products-grid">
      <?php foreach ($hairProducts as $product):
        $sc  = $product['sous_categorie'] ?? '';
        $bdg = $product['badge'] ?? '';
        $bdgClass = $bdg === 'bestseller' ? 'bestseller' : ($bdg === 'new' ? 'new' : ($bdg === 'sale' ? 'sale' : ''));
        $bdgTxt   = $bdg === 'bestseller' ? 'Best Seller' : ($bdg === 'new' ? 'Nouveau' : ($bdg === 'sale' ? 'Promo' : ''));
        $gr  = $bgColors[$sc] ?? 'linear-gradient(145deg,#dff0ea,#b8ddd0)';
        $em  = $emojis[$sc] ?? '💇';
      ?>
      <div class="product-card" data-category="<?= htmlspecialchars($sc) ?>">
        <div class="product-image-wrapper" style="background:<?= $gr ?>">
          <?php if($bdgClass): ?><span class="product-badge <?= $bdgClass ?>"><?= $bdgTxt ?></span><?php endif; ?>
          <button class="product-wl" onclick="toggleWL(<?= (int)$product['id'] ?>, this)">♡</button>
          <?php if(!empty($product['image'])): ?>
            <img src="<?= htmlspecialchars($product['image']) ?>" alt="" class="product-img-real">
          <?php else: ?>
            <span class="product-emoji"><?= $em ?></span>
          <?php endif; ?>
        </div>
        <div class="product-info">
          <div class="product-category"><?= htmlspecialchars($sc) ?></div>
          <div class="product-name"><?= htmlspecialchars($product['nom']) ?></div>
          <div class="product-description"><?= htmlspecialchars(mb_substr($product['description'],0,65)) ?>...</div>
          <div class="product-rating">
            <span class="stars">★★★★★</span>
            <span class="rating-count">(<?= rand(12,128) ?>)</span>
          </div>
          <div class="product-footer">
            <span class="product-price"><?= number_format($product['prix'],2,',',' ') ?> €</span>
            <button class="add-to-cart-btn" onclick="addToCart(<?= (int)$product['id'] ?>,'<?= addslashes($product['nom']) ?>',<?= (float)$product['prix'] ?>,'<?= $em ?>','<?= addslashes($sc) ?>','<?= addslashes($gr) ?>')">
              + Ajouter
            </button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if(empty($hairProducts)): ?>
        <p class="empty-msg">Aucun produit disponible pour le moment.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <span class="footer-logo">IS Beauty</span>
        <p>Cosmétiques premium clean beauty pour sublimer chaque femme au quotidien.</p>
      </div>
      <div><h4>Boutique</h4><ul>
        <li><a href="maquillage.php">Maquillage</a></li>
        <li><a href="hair_care.php">Soins Cheveux</a></li>
        <li><a href="parfums.php">Parfums</a></li>
        <li><a href="skincare.php">Soins Visage</a></li>
      </ul></div>
      <div><h4>Aide</h4><ul>
        <li><a href="#">FAQ</a></li>
        <li><a href="#">Livraison</a></li>
        <li><a href="#">Retours</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul></div>
      <div><h4>Mon compte</h4><ul>
        <?php if($is_logged_in): ?>
          <li><a href="panier.php">🛒 Mon panier</a></li>
          <li><a href="logout.php">🚪 Déconnexion</a></li>
        <?php else: ?>
          <li><a href="login.php">Connexion</a></li>
          <li><a href="register.php">Créer un compte</a></li>
          <li><a href="panier.php">Mon panier</a></li>
        <?php endif; ?>
      </ul></div>
    </div>
    <div class="footer-bottom">
      <span>© 2026 IS Beauty — Tous droits réservés</span>
      <span>CGV · Confidentialité · Cookies</span>
    </div>
  </div>
</footer>

<div class="toast-box" id="toast-box"></div>

<script>
(function(){
  var K='isb_cart_<?php echo($is_logged_in&&$user_id)?(int)$user_id:"guest";?>';
  function getCart(){try{return JSON.parse(localStorage.getItem(K))||[];}catch{return[];}}
  function saveCart(c){localStorage.setItem(K,JSON.stringify(c));}
  function addToCart(id,name,price,emoji,cat,bg){
    var items=getCart(),ex=items.find(function(i){return i.id===id;});
    if(ex)ex.qty++;else items.push({id:id,qty:1,name:name,price:price,emoji:emoji||'🧴',cat:cat||'',bg:bg||''});
    saveCart(items);updateBadge();showToast(name+' ajouté ✓');
  }
  function updateBadge(){
    var c=getCart().reduce(function(s,i){return s+i.qty;},0);
    var b=document.getElementById('cart-badge');
    if(b){b.textContent=c;b.style.display=c>0?'flex':'none';}
  }
  function showToast(msg){
    var box=document.getElementById('toast-box');
    var t=document.createElement('div');t.className='toast';
    t.innerHTML='<span>✦</span><span>'+msg+'</span>';
    box.appendChild(t);
    setTimeout(function(){t.style.animation='tIn .3s ease reverse';setTimeout(function(){t.remove();},300);},2800);
  }
  function toggleWL(id,btn){
    var wl=JSON.parse(localStorage.getItem('isb_wl')||'[]');
    var i=wl.indexOf(id);i>-1?wl.splice(i,1):wl.push(id);
    localStorage.setItem('isb_wl',JSON.stringify(wl));
    btn.textContent=i===-1?'♥':'♡';
  }
  window.addToCart=addToCart;
  document.addEventListener('DOMContentLoaded',updateBadge);
  window.addEventListener('storage',updateBadge);
})();

window.addEventListener('scroll',function(){
  document.getElementById('site-header').classList.toggle('scrolled',window.scrollY>10);
});

document.querySelectorAll('.filter-pill').forEach(function(pill){
  pill.addEventListener('click',function(){
    document.querySelectorAll('.filter-pill').forEach(function(p){p.classList.remove('active');});
    this.classList.add('active');
    var sel=this.getAttribute('data-filter');
    document.querySelectorAll('#products-grid .product-card').forEach(function(card){
      card.style.display=(sel==='all'||card.getAttribute('data-category')===sel)?'':'none';
    });
  });
});

var obs=new IntersectionObserver(function(entries){
  entries.forEach(function(e){
    if(e.isIntersecting){e.target.style.opacity='1';e.target.style.transform='translateY(0)';}
  });
},{threshold:0.08});
document.querySelectorAll('.product-card').forEach(function(el){
  el.style.opacity='0';el.style.transform='translateY(20px)';
  el.style.transition='opacity .5s ease,transform .5s ease';
  obs.observe(el);
});
</script>
</body>
</html>