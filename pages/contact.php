<?php
require_once 'auth.php';
define('ADMIN_EMAIL', 'contact@isbeauty.com');
define('DEMO_MODE', true);

$formMessage = '';
$formSuccess = false;
$name = $email = $subject = $message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'contact') {
    $name    = filter_var($_POST['name']    ?? '', FILTER_SANITIZE_STRING);
    $email   = filter_var($_POST['email']   ?? '', FILTER_SANITIZE_EMAIL);
    $subject = filter_var($_POST['subject'] ?? '', FILTER_SANITIZE_STRING);
    $message = filter_var($_POST['message'] ?? '', FILTER_SANITIZE_STRING);

    $errors = [];
    if (empty($name))                                     $errors['name']    = true;
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = true;
    if (empty($subject))                                  $errors['subject'] = true;
    if (empty($message))                                  $errors['message'] = true;

    if (empty($errors)) {
        if (DEMO_MODE) {
            $formSuccess = true;
            $formMessage = 'Votre message a été envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.';
        } else {
            $subjectOptions = ['order'=>'Commande','product'=>'Produit','return'=>'Retour','partnership'=>'Partenariat','other'=>'Autre'];
            $subjectLabel = $subjectOptions[$subject] ?? $subject;
            $headers  = "From: $name <$email>\r\nReply-To: $email\r\nContent-Type: text/html; charset=UTF-8\r\n";
            $emailBody = "<html><body style='font-family:Arial,sans-serif'><h2 style='color:#c4a882'>Nouveau message de contact</h2><p><strong>Nom :</strong> $name</p><p><strong>Email :</strong> $email</p><p><strong>Sujet :</strong> $subjectLabel</p><p><strong>Message :</strong></p><p style='background:#f5f5f5;padding:15px;border-radius:8px'>".nl2br(htmlspecialchars($message))."</p></body></html>";
            $sent = mail(ADMIN_EMAIL, "IS Beauty - Contact : $subjectLabel", $emailBody, $headers);
            $formSuccess = $sent;
            $formMessage = $sent ? 'Votre message a été envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.' : 'Une erreur est survenue lors de l\'envoi. Veuillez réessayer.';
        }
        if ($formSuccess) { $name = $email = $subject = $message = ''; }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact — IS Beauty</title>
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
      background:linear-gradient(135deg,#2a2018 0%,#3a2a20 50%,#1a1a18 100%);
      padding:90px 0 70px;
      text-align:center;
      position:relative;
      overflow:hidden;
    }
    .page-hero::before{
      content:'';position:absolute;inset:0;
      background:radial-gradient(ellipse at 60% 40%, rgba(219, 138, 188, 0.18) 0%, transparent 65%),
                 radial-gradient(ellipse at 20% 70%, rgba(220, 103, 140, 0.15) 0%, transparent 55%);
    }
    .page-hero-inner{position:relative;z-index:1;}
    .page-eyebrow{font-size:.7rem;font-weight:600;letter-spacing:.18em;text-transform:uppercase;color:rgba(255,255,255,.6);display:inline-flex;align-items:center;gap:12px;margin-bottom:16px;}
    .page-eyebrow::before,.page-eyebrow::after{content:'';width:24px;height:1px;background:rgba(196,168,130,.5);}
    .page-hero h1{font-family:'Playfair Display',serif;font-size:clamp(2.6rem,5.5vw,4.2rem);font-weight:700;color:white;margin-bottom:14px;letter-spacing:-.02em;line-height:1.1;}
    .page-hero h1 em{font-style:italic;font-weight:400;color:var(--rose);}
    .page-hero p{font-size:.95rem;font-weight:300;color:rgba(255,255,255,.65);font-style:italic;}

    /* CONTACT SECTION */
    .contact-section{padding:72px 0 90px;background:var(--white);}
    .container{max-width:1100px;margin:0 auto;padding:0 48px;}
    .contact-grid{display:grid;grid-template-columns:1fr 1.4fr;gap:64px;align-items:start;}

    /* INFO SIDE */
    .contact-info-title{font-family:'Playfair Display',serif;font-size:1.7rem;font-weight:700;color:var(--dark);margin-bottom:36px;}
    .info-item{display:flex;align-items:flex-start;gap:18px;margin-bottom:28px;}
    .info-icon{width:46px;height:46px;border-radius:50%;background:var(--bg);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;border:1px solid rgba(0,0,0,.06);}
    .info-content h3{font-family:'Playfair Display',serif;font-size:1rem;font-weight:600;color:var(--dark);margin-bottom:4px;}
    .info-content p{font-size:.82rem;color:var(--mid);line-height:1.7;}

    .contact-divider{height:1px;background:rgba(0,0,0,.06);margin:36px 0;}

    .hours-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
    .hours-item{background:var(--bg);border-radius:12px;padding:14px 16px;}
    .hours-day{font-size:.68rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:var(--light);margin-bottom:4px;}
    .hours-time{font-family:'Playfair Display',serif;font-size:.95rem;font-weight:600;color:var(--dark);}
    .hours-time.closed{color:var(--light);font-weight:400;font-style:italic;font-size:.85rem;}

    /* FORM SIDE */
    .form-title{font-family:'Playfair Display',serif;font-size:1.7rem;font-weight:700;color:var(--dark);margin-bottom:32px;}
    .form-row{display:grid;grid-template-columns:1fr 1fr;gap:18px;}
    .form-group{margin-bottom:20px;}
    .form-group label{display:block;font-size:.75rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--mid);margin-bottom:8px;}
    .form-group input,
    .form-group select,
    .form-group textarea{
      width:100%;padding:12px 16px;border:1.5px solid rgba(0,0,0,.1);border-radius:10px;
      font-family:'Inter',sans-serif;font-size:.88rem;color:var(--dark);
      background:var(--bg);transition:border-color var(--tr),box-shadow var(--tr);
      outline:none;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus{border-color:var(--rose);background:var(--white);box-shadow:0 0 0 3px rgba(196,168,130,.12);}
    .form-group input.error,
    .form-group select.error,
    .form-group textarea.error{border-color:#c0392b;}
    .form-group select{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%239a9690' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 14px center;cursor:pointer;}
    .form-group textarea{min-height:140px;resize:vertical;line-height:1.6;}
    .form-error{font-size:.72rem;color:#c0392b;margin-top:5px;display:none;}
    .form-error.show{display:block;}

    .submit-btn{width:100%;padding:14px 32px;background:var(--dark);color:white;border:none;border-radius:50px;font-family:'Inter',sans-serif;font-size:.82rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;cursor:pointer;transition:var(--tr);display:flex;align-items:center;justify-content:center;gap:8px;}
    .submit-btn:hover{background:var(--green);transform:translateY(-2px);box-shadow:0 8px 24px rgba(74,90,72,.25);}
    .submit-btn:disabled{opacity:.6;cursor:not-allowed;transform:none;}

    .alert-message{padding:14px 18px;border-radius:12px;margin-bottom:24px;font-size:.84rem;display:flex;align-items:center;gap:10px;}
    .alert-success{background:#eaf5ea;color:#2d6a2d;border:1px solid #c3e6c3;}
    .alert-error{background:#fdf0f0;color:#8b2020;border:1px solid #f5c6c6;}
    .alert-message::before{font-size:1rem;}
    .alert-success::before{content:'✓';}
    .alert-error::before{content:'✕';}

    /* FOOTER */
    footer{background:#111110;color:rgba(223, 95, 178, 0.5);padding:60px 0 0;}
    .footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:48px;margin-bottom:48px;}
    .footer-logo{font-family:'Playfair Display',serif;font-size:1.7rem;font-style:italic;font-weight:700;color:white;display:block;margin-bottom:12px;}
    .footer-brand p{font-size:.8rem;line-height:1.8;color:rgba(204, 86, 173, 0.35);max-width:220px;margin-bottom:18px;}
    .footer-social{display:flex;gap:8px;}
    .f-soc{width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.08);color:white;display:flex;align-items:center;justify-content:center;font-size:.82rem;cursor:pointer;transition:var(--tr);border:none;}
    .f-soc:hover{background:var(--accent);}
    footer h4{font-size:.68rem;font-weight:500;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.5);margin-bottom:16px;}
    footer ul li{margin-bottom:10px;}
    footer ul li a{font-size:.8rem;color:rgba(197, 93, 171, 0.35);transition:color var(--tr);}
    footer ul li a:hover{color:white;}
    .footer-bottom{border-top:1px solid rgba(255,255,255,.06);padding:20px 0;display:flex;align-items:center;justify-content:space-between;font-size:.72rem;}

    /* TOAST */
    .toast-box{position:fixed;bottom:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:8px;}
    .toast{background:var(--dark);color:white;padding:12px 18px;border-radius:10px;font-size:.82rem;display:flex;align-items:center;gap:10px;box-shadow:0 8px 24px rgba(0,0,0,.2);animation:tIn .3s ease;border-left:3px solid var(--rose);min-width:240px;}
    @keyframes tIn{from{transform:translateX(110%);opacity:0}to{transform:none;opacity:1}}

    @media(max-width:1024px){.contact-grid{grid-template-columns:1fr;gap:48px;}.footer-grid{grid-template-columns:1fr 1fr;}}
    @media(max-width:768px){header{padding:0 20px;}nav{display:none;}.container{padding:0 20px;}.form-row{grid-template-columns:1fr;}.hours-grid{grid-template-columns:1fr;}.footer-grid{grid-template-columns:1fr;}}
  </style>
</head>
<body>

<?php if($is_logged_in): ?>
<div class="welcome-bar">
  Bienvenue, <strong><?= htmlspecialchars($user_prenom) ?></strong> — Nous sommes à votre écoute ✉️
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
    <a href="contact.php" style="color:var(--dark);font-weight:500">Contact</a>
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

<!-- HERO -->
<section class="page-hero" <?php if(!$is_logged_in):?>style="margin-top:64px"<?php endif;?>>
  <div class="page-hero-inner">
    <div class="page-eyebrow">IS Beauty</div>
    <h1>Nous <em>Contacter</em></h1>
    <p>Une question, une demande ? Notre équipe est à votre écoute.</p>
  </div>
</section>

<!-- CONTACT SECTION -->
<section class="contact-section">
  <div class="container">
    <div class="contact-grid">

      <!-- INFOS -->
      <div>
        <div class="contact-info-title">Nos Coordonnées</div>

        <div class="info-item">
          <div class="info-icon">📍</div>
          <div class="info-content">
            <h3>Adresse</h3>
            <p>200 Avenue de la République<br>Nanterre 92000</p>
          </div>
        </div>

        <div class="info-item">
          <div class="info-icon">📞</div>
          <div class="info-content">
            <h3>Téléphone</h3>
            <p>+33 4 12 23 45 78</p>
          </div>
        </div>

        <div class="info-item">
          <div class="info-icon">✉️</div>
          <div class="info-content">
            <h3>Email</h3>
            <p>TAMANI Sara : 45004397@parisnanterre.fr</p>
            <p>HADDAG Imane : 45008401@parisnanterre.fr</p>
          </div>
        </div>

        <div class="contact-divider"></div>

        <div class="hours-grid">
          <div class="hours-item">
            <div class="hours-day">Lun — Ven</div>
            <div class="hours-time">9h – 17h</div>
          </div>
          <div class="hours-item">
            <div class="hours-day">Sam — Dim</div>
            <div class="hours-time closed">Fermé</div>
          </div>
        </div>
      </div>

      <!-- FORMULAIRE -->
      <div>
        <div class="form-title">Envoyez-nous un message</div>

        <?php if (!empty($formMessage)): ?>
        <div class="alert-message <?= $formSuccess ? 'alert-success' : 'alert-error' ?>">
          <?= htmlspecialchars($formMessage) ?>
        </div>
        <?php endif; ?>

        <form id="contactForm" method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" novalidate>
          <input type="hidden" name="action" value="contact">

          <div class="form-row">
            <div class="form-group">
              <label for="name">Nom complet *</label>
              <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="Votre nom complet" required>
              <span class="form-error" id="err-name">Veuillez entrer votre nom.</span>
            </div>
            <div class="form-group">
              <label for="email">Email *</label>
              <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="exemple@email.com" required>
              <span class="form-error" id="err-email">Email invalide.</span>
            </div>
          </div>

          <div class="form-group">
            <label for="subject">Sujet *</label>
            <select id="subject" name="subject" required>
              <option value="">Choisissez un sujet</option>
              <option value="order"       <?= $subject === 'order'       ? 'selected' : '' ?>>Commande</option>
              <option value="product"     <?= $subject === 'product'     ? 'selected' : '' ?>>Produit</option>
              <option value="return"      <?= $subject === 'return'      ? 'selected' : '' ?>>Retour</option>
              <option value="partnership" <?= $subject === 'partnership' ? 'selected' : '' ?>>Partenariat</option>
              <option value="other"       <?= $subject === 'other'       ? 'selected' : '' ?>>Autre</option>
            </select>
            <span class="form-error" id="err-subject">Veuillez sélectionner un sujet.</span>
          </div>

          <div class="form-group">
            <label for="message">Message *</label>
            <textarea id="message" name="message" placeholder="Écrivez votre message ici..." required><?= htmlspecialchars($message) ?></textarea>
            <span class="form-error" id="err-message">Veuillez écrire votre message.</span>
          </div>

          <button type="submit" class="submit-btn" id="submitBtn">
            <span>Envoyer le message</span>
            <span>→</span>
          </button>
        </form>
      </div>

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
  function updateBadge(){
    var c=getCart().reduce(function(s,i){return s+i.qty;},0);
    var b=document.getElementById('cart-badge');
    if(b){b.textContent=c;b.style.display=c>0?'flex':'none';}
  }
  document.addEventListener('DOMContentLoaded',updateBadge);
  window.addEventListener('storage',updateBadge);
})();

window.addEventListener('scroll',function(){
  document.getElementById('site-header').classList.toggle('scrolled',window.scrollY>10);
});

// Validation formulaire côté client
document.getElementById('contactForm').addEventListener('submit',function(e){
  var valid=true;
  [['name','err-name'],['email','err-email'],['subject','err-subject'],['message','err-message']].forEach(function(pair){
    var field=document.getElementById(pair[0]);
    var err=document.getElementById(pair[1]);
    var isEmpty=!field.value.trim();
    var isInvalidEmail=(pair[0]==='email'&&field.value&&!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value));
    if(isEmpty||isInvalidEmail){
      field.classList.add('error');err.classList.add('show');valid=false;
    }else{
      field.classList.remove('error');err.classList.remove('show');
    }
  });
  if(!valid)e.preventDefault();
});
</script>
</body>
</html>