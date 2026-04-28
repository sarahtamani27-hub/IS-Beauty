<?php
require_once 'auth.php';

define('DB_HOST', 'localhost');
define('DB_NAME', 'isbeauty');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db_connected = true;
} catch (PDOException $e) { $db_connected = false; }

$suggestions = [];
if ($db_connected) {
    try {
        $stmt = $pdo->query("SELECT id, nom, prix, categorie, badge FROM produits ORDER BY RAND() LIMIT 4");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $emojiMap = ["Maquillage"=>"💄","Soins Cheveux"=>"💇","Parfums"=>"🌸","Soins Visage"=>"✨"];
            $bgMap = ["Maquillage"=>"linear-gradient(145deg,#f5dde0,#e8bfc4)","Soins Cheveux"=>"linear-gradient(145deg,#e8dcc8,#d4c0a0)","Parfums"=>"linear-gradient(145deg,#f5ecd8,#e8d5a0)","Soins Visage"=>"linear-gradient(145deg,#d8eed8,#b8d8c0)"];
            $suggestions[] = ["id"=>$row["id"],"name"=>$row["nom"],"price"=>floatval($row["prix"]),"cat"=>$row["categorie"],"emoji"=>$emojiMap[$row["categorie"]]??"✨","bg"=>$bgMap[$row["categorie"]]??"linear-gradient(145deg,#f0e8e0,#d4c0b0)"];
        }
    } catch (PDOException $e) {}
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'confirm_order') {
        if (!empty($_POST['cart']) && $is_logged_in) {
            $_SESSION['order_success'] = "Commande enregistrée avec succès !";
        }
        echo json_encode(['success' => true]);
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mon Panier — IS Beauty</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg:#f5f0eb; --bg2:#ede8e1; --white:#fff;
      --dark:#1a1a18; --mid:#5c5a56; --light:#9a9690;
      --accent:#8a7c6e; --green:#4a5a48; --rose:#c4a882;
      --red:#c0392b; --tr:.35s cubic-bezier(.4,0,.2,1);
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
    .user-dd a{display:flex;align-items:center;gap:8px;padding:9px 12px;border-radius:8px;font-size:.82rem;color:var(--red);transition:var(--tr);}
    .user-dd a:hover{background:#fff5f5;}

    /* WELCOME */
    .welcome-bar{background:var(--dark);color:rgba(255,255,255,.8);text-align:center;padding:9px;font-size:.78rem;letter-spacing:.04em;margin-top:64px;}
    .welcome-bar strong{color:var(--rose);}

    /* PAGE HERO */
    .page-hero{
      margin-top:64px;
      background:linear-gradient(135deg,#f5ece8 0%,#ede4db 40%,#e4d5c8 100%);
      padding:60px 0 48px;
      text-align:center;
      position:relative;
      overflow:hidden;
    }
    .page-hero::before{content:'🛒';position:absolute;right:-20px;top:50%;transform:translateY(-50%);font-size:16rem;opacity:.05;pointer-events:none;}
    .page-hero::after{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 50% 0%,rgba(196,168,130,.15) 0%,transparent 65%);}
    .page-hero-inner{position:relative;z-index:1;}
    .page-eyebrow{font-size:.7rem;font-weight:600;letter-spacing:.18em;text-transform:uppercase;color:var(--accent);display:inline-flex;align-items:center;gap:12px;margin-bottom:12px;}
    .page-eyebrow::before,.page-eyebrow::after{content:'';width:24px;height:1px;background:var(--accent);}
    .page-hero h1{font-family:'Playfair Display',serif;font-size:clamp(2.2rem,5vw,3.5rem);font-weight:700;color:var(--dark);margin-bottom:8px;letter-spacing:-.02em;line-height:1.1;}
    .page-hero h1 em{font-style:italic;font-weight:400;color:var(--accent);}
    .page-hero p{font-size:.88rem;font-weight:300;color:var(--mid);font-style:italic;}

    /* BREADCRUMB */
    .breadcrumb{display:flex;align-items:center;gap:8px;font-size:.75rem;color:var(--light);margin-bottom:6px;justify-content:center;}
    .breadcrumb a{color:var(--light);transition:color var(--tr);}
    .breadcrumb a:hover{color:var(--dark);}

    /* BARRE LIVRAISON GRATUITE */
    .shipping-bar{background:linear-gradient(135deg,#f9f5f0,#f3ece4);border-radius:16px;padding:18px 22px;margin-bottom:24px;border:1px solid rgba(196,168,130,.2);box-shadow:0 2px 8px rgba(0,0,0,.04);}
    .sb-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;font-size:.82rem;}
    .sb-top strong{color:var(--dark);}
    .sb-track{height:6px;background:var(--bg2);border-radius:99px;overflow:hidden;}
    .sb-fill{height:100%;background:linear-gradient(90deg,var(--green),#6aaa7a);border-radius:99px;transition:width .5s ease;}
    .sb-msg{font-size:.76rem;color:var(--mid);margin-top:8px;}
    .sb-msg.reached{color:var(--green);font-weight:500;}

    /* LAYOUT */
    .cart-page{padding:48px 0 80px;background:var(--bg);}
    .container{max-width:1180px;margin:0 auto;padding:0 48px;}
    .cart-layout{display:grid;grid-template-columns:1fr 380px;gap:28px;align-items:start;}

    /* ENTÊTE ITEMS */
    .items-header{display:grid;grid-template-columns:1fr auto auto auto;gap:16px;padding:0 24px 12px;font-size:.68rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:var(--light);border-bottom:1px solid rgba(0,0,0,.06);margin-bottom:12px;}

    /* ITEM PANIER */
    .cart-item{background:var(--white);border-radius:16px;padding:18px 22px;margin-bottom:12px;display:grid;grid-template-columns:72px 1fr auto auto auto;gap:16px;align-items:center;border:1px solid rgba(0,0,0,.05);transition:var(--tr);}
    .cart-item:hover{box-shadow:0 8px 24px rgba(0,0,0,.08);border-color:rgba(196,168,130,.2);}
    .ci-img{width:72px;height:72px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:2rem;flex-shrink:0;}
    .ci-cat{font-size:.62rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:var(--rose);margin-bottom:3px;}
    .ci-name{font-family:'Playfair Display',serif;font-size:.98rem;font-weight:600;color:var(--dark);margin-bottom:3px;}
    .ci-unit{font-size:.73rem;color:var(--light);}
    .ci-qty{display:flex;align-items:center;gap:8px;}
    .qty-btn{width:28px;height:28px;border-radius:50%;background:var(--bg2);border:none;cursor:pointer;font-size:.95rem;display:flex;align-items:center;justify-content:center;transition:var(--tr);font-weight:600;color:var(--dark);}
    .qty-btn:hover{background:var(--dark);color:white;}
    .qty-num{font-family:'Playfair Display',serif;font-size:1rem;font-weight:600;min-width:20px;text-align:center;}
    .ci-total{font-family:'Playfair Display',serif;font-size:1rem;font-weight:700;color:var(--dark);min-width:80px;text-align:right;}
    .ci-del{background:none;border:none;cursor:pointer;font-size:.9rem;padding:6px;border-radius:8px;transition:var(--tr);color:var(--light);}
    .ci-del:hover{background:#fff0f0;color:var(--red);}

    /* PANIER VIDE */
    .empty-cart{background:var(--white);border-radius:20px;padding:80px 40px;text-align:center;border:1px solid rgba(0,0,0,.05);}
    .empty-icon{font-size:4rem;margin-bottom:16px;display:block;opacity:.5;}
    .empty-cart h3{font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:700;color:var(--dark);margin-bottom:10px;}
    .empty-cart p{color:var(--mid);font-size:.9rem;margin-bottom:28px;}

    /* ACTIONS */
    .cart-actions{display:flex;align-items:center;justify-content:space-between;margin-top:8px;gap:12px;}
    .btn-ghost{padding:10px 20px;border-radius:50px;background:transparent;border:1px solid rgba(0,0,0,.15);color:var(--mid);font-family:'Inter',sans-serif;font-size:.78rem;font-weight:500;cursor:pointer;transition:var(--tr);}
    .btn-ghost:hover{background:var(--bg2);color:var(--dark);}
    .btn-danger{border-color:#ffd0d0;color:var(--red);}
    .btn-danger:hover{background:#fff0f0;}

    /* RÉCAPITULATIF */
    .cart-summary{background:var(--white);border-radius:20px;border:1px solid rgba(0,0,0,.06);box-shadow:0 4px 20px rgba(0,0,0,.06);overflow:hidden;position:sticky;top:88px;}
    .summary-header{padding:22px 24px 16px;border-bottom:1px solid rgba(0,0,0,.06);}
    .summary-header h2{font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700;color:var(--dark);margin-bottom:3px;}
    .summary-header p{font-size:.76rem;color:var(--light);}
    .summary-body{padding:20px 24px 24px;}
    .sum-row{display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid rgba(0,0,0,.04);font-size:.84rem;color:var(--mid);}
    .sum-row:last-of-type{border-bottom:none;}
    .sum-row .val{font-weight:500;color:var(--dark);}
    .sum-row .val.green{color:var(--green);}
    .sum-row .val.red{color:var(--red);}
    .total-box{background:linear-gradient(135deg,#1e1c1a,#2a2826);border-radius:14px;padding:18px 20px;margin:16px 0;text-align:center;}
    .total-label{font-size:.68rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.5);margin-bottom:6px;}
    .total-amount{font-family:'Playfair Display',serif;font-size:2.4rem;font-weight:700;color:white;line-height:1;}
    .total-tva{font-size:.7rem;color:rgba(255,255,255,.4);margin-top:4px;}

    /* COUPON */
    .coupon-section{margin-bottom:16px;}
    .coupon-label{font-size:.72rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--mid);margin-bottom:8px;}
    .coupon-row{display:flex;gap:8px;}
    .coupon-input{flex:1;padding:10px 14px;border-radius:50px;border:1.5px solid rgba(0,0,0,.12);background:var(--bg);font-family:'Inter',sans-serif;font-size:.82rem;color:var(--dark);outline:none;transition:border-color var(--tr);}
    .coupon-input:focus{border-color:var(--accent);}
    .coupon-input.valid{border-color:var(--green);}
    .coupon-input.invalid{border-color:var(--red);}
    .coupon-btn{padding:10px 18px;border-radius:50px;background:var(--dark);color:white;border:none;cursor:pointer;font-family:'Inter',sans-serif;font-size:.75rem;font-weight:600;transition:var(--tr);}
    .coupon-btn:hover{background:var(--green);}
    .coupon-feedback{font-size:.76rem;margin-top:6px;display:none;}
    .coupon-feedback.show{display:block;}
    .coupon-feedback.ok{color:var(--green);}
    .coupon-feedback.err{color:var(--red);}

    /* CHECKOUT BTN */
    .checkout-btn{width:100%;padding:14px;border-radius:50px;background:var(--green);color:white;border:none;cursor:pointer;font-family:'Inter',sans-serif;font-size:.85rem;font-weight:600;letter-spacing:.04em;transition:var(--tr);margin-bottom:14px;}
    .checkout-btn:hover{background:#3a4a38;transform:translateY(-2px);box-shadow:0 8px 24px rgba(74,90,72,.4);}

    /* TRUST BADGES */
    .trust-badges{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px;}
    .trust-item{display:flex;align-items:center;gap:6px;font-size:.72rem;color:var(--mid);background:var(--bg);border-radius:8px;padding:8px 10px;}
    .trust-item span{font-size:.9rem;}

    /* SUGGESTIONS */
    .suggestions{margin-top:48px;}
    .sug-header{margin-bottom:24px;}
    .sug-header h3{font-family:'Playfair Display',serif;font-size:1.6rem;font-weight:700;color:var(--dark);}
    .sug-header h3 em{font-style:italic;color:var(--accent);}
    .sug-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;}
    .sug-card{background:var(--white);border-radius:16px;overflow:hidden;border:1px solid rgba(0,0,0,.05);transition:var(--tr);}
    .sug-card:hover{transform:translateY(-4px);box-shadow:0 12px 32px rgba(0,0,0,.08);}
    .sug-img{height:140px;display:flex;align-items:center;justify-content:center;font-size:3rem;transition:transform var(--tr);}
    .sug-card:hover .sug-img{transform:scale(1.05);}
    .sug-info{padding:14px;}
    .sug-cat{font-size:.6rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:var(--rose);margin-bottom:3px;}
    .sug-name{font-family:'Playfair Display',serif;font-size:.9rem;font-weight:600;color:var(--dark);margin-bottom:10px;line-height:1.3;}
    .sug-foot{display:flex;align-items:center;justify-content:space-between;}
    .sug-price{font-family:'Playfair Display',serif;font-size:1rem;font-weight:700;color:var(--dark);}
    .sug-add{width:30px;height:30px;border-radius:50%;background:var(--dark);color:white;border:none;cursor:pointer;font-size:1.1rem;display:flex;align-items:center;justify-content:center;transition:var(--tr);}
    .sug-add:hover{background:var(--green);transform:scale(1.1);}

    /* MODAL */
    .modal-overlay{position:fixed;inset:0;background:rgba(10,8,5,.6);backdrop-filter:blur(4px);z-index:2000;display:flex;align-items:center;justify-content:center;opacity:0;visibility:hidden;transition:all var(--tr);}
    .modal-overlay.show{opacity:1;visibility:visible;}
    .modal{background:var(--white);border-radius:24px;padding:40px;max-width:480px;width:90%;text-align:center;transform:translateY(20px);transition:transform var(--tr);}
    .modal-overlay.show .modal{transform:translateY(0);}
    .modal-icon{font-size:3rem;margin-bottom:16px;display:block;}
    .modal h2{font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:700;color:var(--dark);margin-bottom:8px;}
    .modal p{font-size:.88rem;color:var(--mid);margin-bottom:20px;line-height:1.7;}
    .modal-total{font-family:'Playfair Display',serif;font-size:2rem;font-weight:700;color:var(--dark);margin-bottom:24px;display:block;}
    .modal-btns{display:flex;gap:12px;justify-content:center;}
    .btn-confirm{padding:13px 28px;border-radius:50px;background:var(--green);color:white;border:none;cursor:pointer;font-family:'Inter',sans-serif;font-size:.82rem;font-weight:600;transition:var(--tr);}
    .btn-confirm:hover{background:#3a4a38;}
    .btn-cancel{padding:13px 28px;border-radius:50px;background:transparent;color:var(--mid);border:1px solid rgba(0,0,0,.15);cursor:pointer;font-family:'Inter',sans-serif;font-size:.82rem;font-weight:500;transition:var(--tr);}
    .btn-cancel:hover{background:var(--bg2);}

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

    @media(max-width:1024px){.cart-layout{grid-template-columns:1fr;}.sug-grid{grid-template-columns:repeat(2,1fr);}.footer-grid{grid-template-columns:1fr 1fr;}}
    @media(max-width:768px){header{padding:0 20px;}nav{display:none;}.container{padding:0 20px;}.cart-item{grid-template-columns:56px 1fr auto;gap:12px;}.ci-total,.ci-del{display:none;}.footer-grid{grid-template-columns:1fr;}.footer-bottom{flex-direction:column;gap:8px;}}
  </style>
</head>
<body>

<?php if($is_logged_in): ?>
<div class="welcome-bar">
  Bienvenue, <strong><?= htmlspecialchars($user_prenom) ?></strong> — Profitez de vos offres exclusives 🌸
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
    <div class="breadcrumb">
      <a href="../index.php">Accueil</a>
      <span>›</span>
      <span>Mon Panier</span>
    </div>
    <div class="page-eyebrow">Votre sélection</div>
    <h1>Mon <em>Panier</em></h1>
    <p id="cart-count-msg">Chargement...</p>
  </div>
</section>

<!-- CONTENU PANIER -->
<div class="cart-page">
  <div class="container">

    <!-- BARRE LIVRAISON -->
    <div class="shipping-bar">
      <div class="sb-top">
        <span>🚚 Livraison gratuite dès <strong>50,00 €</strong></span>
        <span id="fsb-amount" style="color:var(--accent);font-weight:500">0,00 € / 50,00 €</span>
      </div>
      <div class="sb-track"><div class="sb-fill" id="fsb-fill" style="width:0%"></div></div>
      <div class="sb-msg" id="fsb-msg">Ajoutez encore <strong>50,00 €</strong> pour la livraison gratuite</div>
    </div>

    <div class="cart-layout">

      <!-- ITEMS -->
      <div>
        <div class="items-header" id="items-header" style="display:none">
          <span>Produit</span><span></span><span>Quantité</span><span>Total</span><span></span>
        </div>
        <div id="cart-items-list"></div>
        <div class="cart-actions" id="cart-actions" style="display:none">
          <a href="../index.php" class="btn-ghost">← Continuer mes achats</a>
          <button class="btn-ghost btn-danger" onclick="clearCart()">🗑️ Vider le panier</button>
        </div>
      </div>

      <!-- RÉCAPITULATIF -->
      <div class="cart-summary" id="cart-summary">
        <div class="summary-header">
          <h2>Récapitulatif</h2>
          <p>Détail de votre commande</p>
        </div>
        <div class="summary-body">
          <div class="sum-row">
            <span>Sous-total (<span id="sum-qty">0</span> article<span id="sum-qty-s"></span>)</span>
            <span class="val" id="sum-subtotal">0,00 €</span>
          </div>
          <div class="sum-row" id="discount-row" style="display:none">
            <span>🎁 Réduction (<span id="coupon-name-display"></span>)</span>
            <span class="val red" id="sum-discount">-0,00 €</span>
          </div>
          <div class="sum-row">
            <span>Livraison</span>
            <span class="val" id="sum-delivery">5,90 €</span>
          </div>
          <div class="sum-row">
            <span>TVA incluse (20%)</span>
            <span class="val" id="sum-tva">0,00 €</span>
          </div>
          <div class="total-box">
            <div class="total-label">Total à payer</div>
            <div class="total-amount">€ <span id="sum-total">0,00</span></div>
            <div class="total-tva">TVA & livraison comprises</div>
          </div>
          <div class="coupon-section">
            <div class="coupon-label">🏷️ Code promotionnel</div>
            <div class="coupon-row">
              <input type="text" class="coupon-input" id="coupon-input" placeholder="ex: BEAUTY20" maxlength="12">
              <button class="coupon-btn" onclick="applyCoupon()">Appliquer</button>
            </div>
            <div class="coupon-feedback" id="coupon-feedback"></div>
          </div>
          <button class="checkout-btn" onclick="openCheckout()">✅ Valider ma commande</button>
          <div class="trust-badges">
            <div class="trust-item"><span>🔒</span> Paiement sécurisé SSL</div>
            <div class="trust-item"><span>🔄</span> Retours sous 30 jours</div>
            <div class="trust-item"><span>📦</span> Expédition 24–48h</div>
            <div class="trust-item"><span>💬</span> Service client 7j/7</div>
          </div>
        </div>
      </div>
    </div>

    
  </div>
</div>

<!-- MODAL CONFIRMATION -->
<div class="modal-overlay" id="checkout-modal">
  <div class="modal">
    <span class="modal-icon">🛍️</span>
    <h2>Confirmer la commande</h2>
    <p>Votre commande sera enregistrée et traitée dans les plus brefs délais.</p>
    <span class="modal-total" id="modal-total">0,00 €</span>
    <div class="modal-btns">
      <button class="btn-cancel" onclick="closeModal()">Annuler</button>
      <button class="btn-confirm" onclick="confirmOrder()">✅ Confirmer</button>
    </div>
  </div>
</div>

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
const SUGGESTIONS = <?php echo json_encode($suggestions); ?>;
const COUPONS = {
  'BEAUTY20': { type:'percent', value:20 },
  'ISBEAUTY': { type:'fixed',   value:10 },
  'WELCOME':  { type:'percent', value:15 },
  'FREESHIP': { type:'ship',    value:0 },
};
const DELIVERY_THRESHOLD = 50;
const DELIVERY_PRICE = 5.90;
const TVA_RATE = 0.20;
const CART_KEY = 'isb_cart_<?php echo $is_logged_in ? $_SESSION["user_id"] : "guest"; ?>';
let appliedCoupon = null;

function getCart() { try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; } catch { return []; } }
function saveCart(items) { localStorage.setItem(CART_KEY, JSON.stringify(items)); }
function calcSubtotal(items) { return items.reduce((s, i) => s + (i.price||0) * i.qty, 0); }
function calcDiscount(sub) {
  if (!appliedCoupon) return 0;
  const c = COUPONS[appliedCoupon];
  if (c.type==='percent') return sub * c.value / 100;
  if (c.type==='fixed') return Math.min(c.value, sub);
  return 0;
}
function calcDelivery(sub) {
  if (appliedCoupon && COUPONS[appliedCoupon]?.type==='ship') return 0;
  return sub >= DELIVERY_THRESHOLD ? 0 : DELIVERY_PRICE;
}
function fmt(n) { return n.toFixed(2).replace('.', ',') + ' €'; }

function renderItems() {
  const items = getCart();
  const list = document.getElementById('cart-items-list');
  const header = document.getElementById('items-header');
  const actions = document.getElementById('cart-actions');
  const summary = document.getElementById('cart-summary');
  const countMsg = document.getElementById('cart-count-msg');

  if (!items.length) {
    list.innerHTML = `<div class="empty-cart"><span class="empty-icon">🛒</span><h3>Votre panier est vide</h3><p>Découvrez nos produits et ajoutez vos coups de cœur !</p><a href="../index.php" class="checkout-btn" style="display:inline-block;width:auto;padding:13px 28px;text-decoration:none">🌸 Découvrir nos produits</a></div>`;
    header.style.display = 'none';
    actions.style.display = 'none';
    summary.style.display = 'none';
    countMsg.textContent = 'Votre panier est vide';
    updateShippingBar([]);
    updateSuggestions([]);
    updateCartBadge([]);
    return;
  }

  header.style.display = 'grid';
  actions.style.display = 'flex';
  summary.style.display = 'block';

  const totalQty = items.reduce((s, i) => s + i.qty, 0);
  countMsg.textContent = `${totalQty} article${totalQty > 1 ? 's' : ''} dans votre panier`;

  list.innerHTML = items.map(item => {
    const name = item.name || 'Produit IS Beauty';
    const price = parseFloat(item.price) || 0;
    const cat = item.cat || 'IS Beauty';
    const emoji = item.emoji || '🛍️';
    const bg = item.bg || 'linear-gradient(145deg,#f0e8e0,#d4c0b0)';
    const lineTotal = (price * item.qty).toFixed(2).replace('.', ',');
    return `<div class="cart-item" id="item-${item.id}">
      <div class="ci-img" style="background:${bg}">${emoji}</div>
      <div class="ci-info">
        <div class="ci-cat">${cat}</div>
        <div class="ci-name">${name}</div>
        <div class="ci-unit">${price.toFixed(2).replace('.', ',')} € / unité</div>
      </div>
      <div class="ci-qty">
        <button class="qty-btn" onclick="changeQty(${item.id}, -1)">−</button>
        <span class="qty-num">${item.qty}</span>
        <button class="qty-btn" onclick="changeQty(${item.id}, 1)">+</button>
      </div>
      <div class="ci-total">${lineTotal} €</div>
      <button class="ci-del" onclick="removeItem(${item.id})" title="Supprimer">🗑️</button>
    </div>`;
  }).join('');

  updateSummary(items);
  updateShippingBar(items);
  updateSuggestions(items);
  updateCartBadge(items);
}

function updateSummary(items) {
  const subtotal = calcSubtotal(items);
  const discount = calcDiscount(subtotal);
  const afterDiscount = subtotal - discount;
  const delivery = calcDelivery(afterDiscount);
  const total = afterDiscount + delivery;
  const tva = total * TVA_RATE / (1 + TVA_RATE);
  const totalQty = items.reduce((s, i) => s + i.qty, 0);
  document.getElementById('sum-qty').textContent = totalQty;
  document.getElementById('sum-qty-s').textContent = totalQty > 1 ? 's' : '';
  document.getElementById('sum-subtotal').textContent = fmt(subtotal);
  const dr = document.getElementById('discount-row');
  if (discount > 0) {
    dr.style.display = 'flex';
    document.getElementById('sum-discount').textContent = '-' + fmt(discount);
    document.getElementById('coupon-name-display').textContent = appliedCoupon;
  } else { dr.style.display = 'none'; }
  const delEl = document.getElementById('sum-delivery');
  if (delivery === 0) { delEl.textContent = 'Gratuite 🎉'; delEl.className = 'val green'; }
  else { delEl.textContent = fmt(delivery); delEl.className = 'val'; }
  document.getElementById('sum-tva').textContent = fmt(tva);
  document.getElementById('sum-total').textContent = total.toFixed(2).replace('.', ',');
  document.getElementById('modal-total').textContent = fmt(total);
}

function updateShippingBar(items) {
  const sub = calcSubtotal(items);
  const pct = Math.min(100, (sub / DELIVERY_THRESHOLD) * 100);
  const rem = Math.max(0, DELIVERY_THRESHOLD - sub);
  document.getElementById('fsb-fill').style.width = pct + '%';
  document.getElementById('fsb-amount').textContent = sub.toFixed(2).replace('.', ',') + ' € / 50,00 €';
  const msg = document.getElementById('fsb-msg');
  if (rem <= 0) { msg.className = 'sb-msg reached'; msg.innerHTML = '🎉 Livraison <strong>gratuite</strong> sur votre commande !'; }
  else { msg.className = 'sb-msg'; msg.innerHTML = `Ajoutez encore <strong>${rem.toFixed(2).replace('.', ',')} €</strong> pour la livraison gratuite`; }
}

function updateSuggestions(cartItems) {
  const ids = cartItems.map(i => i.id);
  const sugs = SUGGESTIONS.filter(p => !ids.includes(p.id)).slice(0, 4);
  document.getElementById('sug-grid').innerHTML = sugs.map(p => `
    <div class="sug-card">
      <div class="sug-img" style="background:${p.bg}">${p.emoji}</div>
      <div class="sug-info">
        <div class="sug-cat">${p.cat}</div>
        <div class="sug-name">${p.name}</div>
        <div class="sug-foot">
          <div class="sug-price">${p.price.toFixed(2).replace('.', ',')} €</div>
          <button class="sug-add" onclick="addSuggestion(${p.id})">+</button>
        </div>
      </div>
    </div>`).join('');
}

function changeQty(id, delta) {
  let items = getCart();
  const item = items.find(i => i.id === id);
  if (!item) return;
  item.qty += delta;
  if (item.qty <= 0) { items = items.filter(i => i.id !== id); showToast('Produit retiré', 'del'); }
  saveCart(items); renderItems();
}
function removeItem(id) { saveCart(getCart().filter(i => i.id !== id)); showToast('Produit retiré', 'del'); renderItems(); }
function clearCart() { if (!confirm('Vider le panier ?')) return; saveCart([]); appliedCoupon = null; renderItems(); showToast('Panier vidé', 'del'); }
function addSuggestion(id) {
  const p = SUGGESTIONS.find(x => x.id === id);
  if (!p) return;
  const items = getCart();
  const ex = items.find(i => i.id === id);
  if (ex) ex.qty++; else items.push({id, qty:1, name:p.name, price:p.price, cat:p.cat, emoji:p.emoji, bg:p.bg});
  saveCart(items); showToast(p.name + ' ajouté 🛒', 'add'); renderItems();
}
function updateCartBadge(items) {
  const b = document.getElementById('cart-badge');
  const c = items.reduce((s, i) => s + i.qty, 0);
  b.textContent = c; b.style.display = c > 0 ? 'flex' : 'none';
}
function applyCoupon() {
  const input = document.getElementById('coupon-input');
  const code = input.value.trim().toUpperCase();
  if (!code) { showFeedback('Veuillez entrer un code promo', false); return; }
  if (COUPONS[code]) {
    appliedCoupon = code;
    const c = COUPONS[code];
    input.className = 'coupon-input valid';
    const label = c.type==='percent' ? `-${c.value}%` : c.type==='fixed' ? `-${c.value} €` : 'Livraison offerte';
    showFeedback('✅ Code "' + code + '" : ' + label, true);
    showToast('Code promo : ' + label + ' 🎉', 'add');
    updateSummary(getCart()); updateShippingBar(getCart());
  } else {
    appliedCoupon = null;
    input.className = 'coupon-input invalid';
    showFeedback('❌ Code invalide ou expiré', false);
  }
}
function showFeedback(msg, ok) {
  const fb = document.getElementById('coupon-feedback');
  fb.textContent = msg; fb.className = 'coupon-feedback show ' + (ok ? 'ok' : 'err');
}
function openCheckout() { if (!getCart().length) { showToast('Votre panier est vide', 'del'); return; } document.getElementById('checkout-modal').classList.add('show'); }
function closeModal() { document.getElementById('checkout-modal').classList.remove('show'); }
function confirmOrder() {
  const total = parseFloat(document.getElementById('sum-total').textContent.replace(',', '.')) || 0;
  fetch(window.location.href, {
    method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body:'action=confirm_order&cart='+encodeURIComponent(JSON.stringify(getCart()))+'&total='+total
  }).then(() => {
    closeModal(); showToast('Commande passée ! Merci ✨', 'ok');
    setTimeout(() => { saveCart([]); appliedCoupon = null; renderItems(); }, 800);
  }).catch(() => {
    closeModal(); showToast('Commande passée ! Merci ✨', 'ok');
    setTimeout(() => { saveCart([]); appliedCoupon = null; renderItems(); }, 800);
  });
}
document.getElementById('checkout-modal').addEventListener('click', function(e) { if (e.target === this) closeModal(); });
document.getElementById('coupon-input').addEventListener('keydown', e => { if (e.key==='Enter') applyCoupon(); });

function showToast(msg, type='') {
  const box = document.getElementById('toast-box');
  const t = document.createElement('div'); t.className = 'toast';
  const icons = {add:'🛒', del:'🗑️', ok:'✅', '':'✨'};
  t.innerHTML = `<span>${icons[type]||'✨'}</span><span>${msg}</span>`;
  if (type==='del') t.style.borderColor = '#e74c3c';
  if (type==='ok') t.style.borderColor = '#6a9c7a';
  box.appendChild(t);
  setTimeout(() => { t.style.animation='tIn .3s ease reverse'; setTimeout(()=>t.remove(),300); }, 3000);
}

window.addEventListener('scroll', function(){ document.getElementById('site-header').classList.toggle('scrolled', window.scrollY>10); });
document.addEventListener('DOMContentLoaded', renderItems);
</script>
</body>
</html>