<?php
session_start();

define('DB_HOST', 'localhost');
define('DB_NAME', 'isbeauty');
define('DB_USER', 'root');
define('DB_PASS', '');

$errors = [];
$form_data = ['prenom'=>'','nom'=>'','mail'=>'','newsletter'=>0];

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db_connected = true;
} catch (PDOException $e) {
    $db_connected = false;
    $errors['general'] = "Erreur de connexion à la base de données.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    $prenom      = trim($_POST['prenom']      ?? '');
    $nom         = trim($_POST['nom']         ?? '');
    $mail        = trim($_POST['mail']        ?? '');
    $mdp         = $_POST['mdp']              ?? '';
    $confirm_mdp = $_POST['confirm_mdp']      ?? '';
    $terms       = isset($_POST['terms']);
    $newsletter  = isset($_POST['newsletter']) ? 1 : 0;

    $form_data = ['prenom'=>htmlspecialchars($prenom),'nom'=>htmlspecialchars($nom),'mail'=>htmlspecialchars($mail),'newsletter'=>$newsletter];

    if (strlen($prenom) < 2)                        $errors['prenom']      = 'Le prénom doit contenir au moins 2 caractères';
    if (strlen($nom) < 2)                           $errors['nom']         = 'Le nom doit contenir au moins 2 caractères';
    if (!filter_var($mail, FILTER_VALIDATE_EMAIL))  $errors['mail']        = 'Veuillez entrer une adresse email valide';
    if (strlen($mdp) < 8)                           $errors['mdp']         = 'Le mot de passe doit contenir au moins 8 caractères';
    elseif (!preg_match('/[A-Z]/', $mdp))           $errors['mdp']         = 'Le mot de passe doit contenir au moins une majuscule';
    elseif (!preg_match('/[0-9]/', $mdp))           $errors['mdp']         = 'Le mot de passe doit contenir au moins un chiffre';
    if ($mdp !== $confirm_mdp)                      $errors['confirm_mdp'] = 'Les mots de passe ne correspondent pas';
    if (!$terms)                                    $errors['terms']       = 'Vous devez accepter les conditions générales';

    if (empty($errors) && $db_connected) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE mail = ?");
            $stmt->execute([$mail]);
            if ($stmt->fetch()) $errors['mail'] = 'Cette adresse email est déjà utilisée';
        } catch (PDOException $e) {
            $errors['general'] = 'Erreur lors de la vérification de l\'email';
        }
    }

    if (empty($errors) && $db_connected) {
        try {
            $hashed = password_hash($mdp, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nom, prenom, mail, mdp) VALUES (?, ?, ?, ?)");
            $result = $stmt->execute([$nom, $prenom, $mail, $hashed]);
            if ($result) {
                $user_id = $pdo->lastInsertId();
                $_SESSION['user_id']      = $user_id;
                $_SESSION['user_prenom']  = $prenom;
                $_SESSION['user_nom']     = $nom;
                $_SESSION['user_mail']    = $mail;
                $_SESSION['is_logged_in'] = true;
                $_SESSION['register_success'] = "Inscription réussie ! Bienvenue chez IS Beauty, $prenom !";
                header('Location: ../index.php');
                exit();
            } else {
                $errors['general'] = 'Une erreur est survenue lors de l\'inscription';
            }
        } catch (PDOException $e) {
            $errors['general'] = 'Erreur technique : ' . $e->getMessage();
        }
    } elseif (empty($errors) && !$db_connected) {
        $_SESSION['register_success'] = "Bienvenue chez IS Beauty, $prenom ! (Mode démo)";
        header('Location: ../index.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription — IS Beauty</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg:#f5f0eb; --bg2:#ede8e1; --white:#fff;
      --dark:#1a1a18; --mid:#5c5a56; --light:#9a9690;
      --accent:#8a7c6e; --green:#4a5a48; --rose:#c4a882;
      --red:#c0392b; --red-light:#fdf0f0;
      --green-ok:#2d6a2d; --green-light:#eaf5ea;
      --tr:.35s cubic-bezier(.4,0,.2,1);
    }
    *{box-sizing:border-box;margin:0;padding:0;}
    html{scroll-behavior:smooth;}
    body{font-family:'Inter',sans-serif;color:var(--dark);min-height:100vh;background:var(--bg);overflow-x:hidden;display:flex;flex-direction:column;}
    body::before{content:'';position:fixed;inset:0;z-index:0;pointer-events:none;
      background:radial-gradient(ellipse at 85% 10%, rgba(196,168,130,.12) 0%, transparent 55%),
                 radial-gradient(ellipse at 5% 90%, rgba(74,90,72,.09) 0%, transparent 50%);}
    a{text-decoration:none;color:inherit;}
    ul{list-style:none;}
    ::-webkit-scrollbar{width:4px;}
    ::-webkit-scrollbar-thumb{background:var(--accent);border-radius:99px;}

    /* HEADER */
    header{position:fixed;top:0;left:0;right:0;z-index:1000;height:64px;padding:0 40px;display:flex;align-items:center;justify-content:space-between;background:rgba(245,240,235,.97);backdrop-filter:blur(20px);border-bottom:1px solid rgba(154,150,144,.15);box-shadow:0 2px 20px rgba(0,0,0,.04);}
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
    .cart-btn{width:36px;height:36px;border-radius:50%;background:none;border:none;cursor:pointer;font-size:.95rem;display:flex;align-items:center;justify-content:center;color:var(--mid);transition:var(--tr);}
    .cart-btn:hover{background:var(--bg2);color:var(--dark);}

    /* MAIN */
    main{position:relative;z-index:1;flex:1;display:flex;align-items:center;justify-content:center;padding:88px 24px 60px;}

    /* CARD */
    .card{
      width:100%;max-width:940px;
      background:var(--white);
      border-radius:24px;
      box-shadow:0 24px 64px rgba(0,0,0,.09),0 4px 16px rgba(0,0,0,.04);
      border:1px solid rgba(0,0,0,.05);
      overflow:hidden;
      display:grid;
      grid-template-columns:1fr 1.25fr;
      animation:fadeUp .5s ease-out;
    }
    @keyframes fadeUp{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:none}}

    /* SIDEBAR */
    .sidebar{
      background:linear-gradient(160deg, var(--dark) 0%, #2a2018 60%, #1e2a1e 100%);
      padding:52px 40px;
      display:flex;flex-direction:column;justify-content:center;
      position:relative;overflow:hidden;
    }
    .sidebar::before{
      content:'';position:absolute;inset:0;
      background:radial-gradient(ellipse at 50% 20%, rgba(196,168,130,.18) 0%, transparent 60%),
                 radial-gradient(ellipse at 80% 90%, rgba(74,90,72,.2) 0%, transparent 50%);
      pointer-events:none;
    }
    .sidebar-inner{position:relative;z-index:1;}
    .sidebar-logo{font-family:'Playfair Display',serif;font-size:2rem;font-style:italic;font-weight:700;color:white;display:block;margin-bottom:8px;}
    .sidebar-line{width:36px;height:2px;background:var(--rose);border-radius:99px;margin-bottom:28px;}
    .sidebar-title{font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;color:white;line-height:1.25;margin-bottom:12px;}
    .sidebar-title em{font-style:italic;font-weight:400;color:var(--rose);}
    .sidebar-desc{font-size:.82rem;color:rgba(255,255,255,.5);line-height:1.75;margin-bottom:36px;font-weight:300;}
    .perks{display:flex;flex-direction:column;gap:0;}
    .perk-item{display:flex;align-items:center;gap:14px;padding:13px 0;border-bottom:1px solid rgba(255,255,255,.06);font-size:.8rem;color:rgba(255,255,255,.7);}
    .perk-item:last-child{border-bottom:none;}
    .perk-dot{width:28px;height:28px;border-radius:50%;background:rgba(196,168,130,.15);border:1px solid rgba(196,168,130,.25);display:flex;align-items:center;justify-content:center;font-size:.65rem;color:var(--rose);flex-shrink:0;}

    /* FORM SIDE */
    .form-side{padding:48px 44px;overflow-y:auto;max-height:90vh;}
    .form-eyebrow{font-size:.68rem;font-weight:600;letter-spacing:.14em;text-transform:uppercase;color:var(--rose);margin-bottom:10px;}
    .form-title{font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:700;color:var(--dark);line-height:1.2;margin-bottom:6px;}
    .form-title em{font-style:italic;font-weight:400;}
    .form-sub{font-size:.82rem;color:var(--light);margin-bottom:32px;}

    /* ALERT */
    .alert-general{background:var(--red-light);border-left:3px solid var(--red);padding:12px 16px;border-radius:10px;margin-bottom:20px;color:var(--red);font-size:.82rem;}

    /* CHAMPS */
    .form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
    .form-group{margin-bottom:18px;position:relative;}
    .form-group label{display:block;font-size:.7rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:var(--mid);margin-bottom:7px;transition:color var(--tr);}
    .form-group:focus-within label{color:var(--dark);}
    .form-group input{
      width:100%;padding:12px 16px;
      border:1.5px solid rgba(0,0,0,.1);border-radius:10px;
      font-family:'Inter',sans-serif;font-size:.88rem;color:var(--dark);
      background:var(--bg);outline:none;
      transition:border-color var(--tr),box-shadow var(--tr),background var(--tr);
    }
    .form-group input:focus{border-color:var(--rose);background:var(--white);box-shadow:0 0 0 3px rgba(196,168,130,.14);}
    .form-group.has-error input{border-color:var(--red);background:var(--red-light);}
    .error-msg{font-size:.72rem;color:var(--red);margin-top:5px;display:block;}

    /* FORCE MOT DE PASSE */
    .pw-strength{display:flex;gap:5px;margin-top:9px;}
    .pw-seg{height:3px;flex:1;border-radius:2px;background:rgba(0,0,0,.08);transition:background var(--tr);}
    .pw-seg.weak{background:#e07060;}
    .pw-seg.medium{background:#e8a840;}
    .pw-seg.strong{background:var(--green);}
    .pw-hint{font-size:.72rem;color:var(--light);margin-top:6px;}

    /* CHECKBOXES */
    .checkbox-group{display:flex;align-items:flex-start;gap:11px;margin-bottom:14px;}
    .checkbox-group input[type="checkbox"]{width:17px;height:17px;min-width:17px;margin-top:2px;cursor:pointer;accent-color:var(--dark);}
    .checkbox-group label{font-size:.8rem;color:var(--mid);cursor:pointer;line-height:1.55;}
    .checkbox-group label a{color:var(--rose);border-bottom:1px solid transparent;transition:border-color var(--tr);}
    .checkbox-group label a:hover{border-bottom-color:var(--rose);}

    /* BOUTON */
    .submit-btn{
      width:100%;padding:13px 24px;margin-top:6px;
      background:var(--dark);color:white;border:none;border-radius:50px;
      font-family:'Inter',sans-serif;font-size:.8rem;font-weight:600;
      letter-spacing:.07em;text-transform:uppercase;cursor:pointer;
      transition:var(--tr);display:flex;align-items:center;justify-content:center;gap:10px;
      position:relative;overflow:hidden;
    }
    .submit-btn:hover{background:var(--green);transform:translateY(-2px);box-shadow:0 8px 24px rgba(74,90,72,.25);}
    .submit-btn:disabled{opacity:.6;cursor:not-allowed;transform:none;box-shadow:none;}

    /* FOOTER LIEN */
    .card-footer{text-align:center;margin-top:24px;padding-top:20px;border-top:1px solid rgba(0,0,0,.06);}
    .card-footer p{font-size:.8rem;color:var(--light);}
    .card-footer a{font-weight:600;color:var(--dark);border-bottom:1px solid transparent;transition:border-color var(--tr);}
    .card-footer a:hover{border-bottom-color:var(--dark);}

    @media(max-width:840px){
      .card{grid-template-columns:1fr;}
      .sidebar{display:none;}
      .form-side{padding:40px 28px;}
    }
    @media(max-width:640px){
      header{padding:0 20px;}
      nav{display:none;}
      main{padding:80px 16px 48px;}
      .form-row{grid-template-columns:1fr;}
    }
  </style>
</head>
<body>

<!-- HEADER -->
<header>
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
    <a href="login.php" class="btn-sm btn-outline-dark">Connexion</a>
    <button class="cart-btn" onclick="location.href='panier.php'" title="Panier">🛒</button>
  </div>
</header>

<main>
  <div class="card">

    <!-- SIDEBAR -->
    <div class="sidebar">
      <div class="sidebar-inner">
        <span class="sidebar-logo">IS Beauty</span>
        <div class="sidebar-line"></div>
        <div class="sidebar-title">Rejoignez<br>notre <em>communauté</em></div>
        <p class="sidebar-desc">Créez votre espace beauté et profitez d'avantages exclusifs réservés à nos membres.</p>
        <div class="perks">
          <div class="perk-item"><div class="perk-dot">✦</div>Offres &amp; réductions exclusives</div>
          <div class="perk-item"><div class="perk-dot">✦</div>Conseils beauté personnalisés</div>
          <div class="perk-item"><div class="perk-dot">✦</div>Programme de fidélité</div>
          <div class="perk-item"><div class="perk-dot">✦</div>Livraison prioritaire</div>
        </div>
      </div>
    </div>

    <!-- FORMULAIRE -->
    <div class="form-side">
      <div class="form-eyebrow">Nouveau compte</div>
      <div class="form-title">Créer <em>votre</em><br>espace beauté</div>
      <div class="form-sub">Rejoignez la famille IS Beauty</div>

      <?php if (isset($errors['general'])): ?>
        <div class="alert-general"><?= htmlspecialchars($errors['general']) ?></div>
      <?php endif; ?>

      <form method="POST" action="" id="registerForm" novalidate>
        <input type="hidden" name="action" value="register">

        <div class="form-row">
          <div class="form-group <?= isset($errors['prenom']) ? 'has-error' : '' ?>">
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($form_data['prenom']) ?>" placeholder="Votre prénom" autocomplete="given-name">
            <?php if (isset($errors['prenom'])): ?><span class="error-msg">⚠ <?= htmlspecialchars($errors['prenom']) ?></span><?php endif; ?>
          </div>
          <div class="form-group <?= isset($errors['nom']) ? 'has-error' : '' ?>">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($form_data['nom']) ?>" placeholder="Votre nom" autocomplete="family-name">
            <?php if (isset($errors['nom'])): ?><span class="error-msg">⚠ <?= htmlspecialchars($errors['nom']) ?></span><?php endif; ?>
          </div>
        </div>

        <div class="form-group <?= isset($errors['mail']) ? 'has-error' : '' ?>">
          <label for="mail">Adresse email</label>
          <input type="email" id="mail" name="mail" value="<?= htmlspecialchars($form_data['mail']) ?>" placeholder="votre@email.com" autocomplete="email">
          <?php if (isset($errors['mail'])): ?><span class="error-msg">⚠ <?= htmlspecialchars($errors['mail']) ?></span><?php endif; ?>
        </div>

        <div class="form-group <?= isset($errors['mdp']) ? 'has-error' : '' ?>">
          <label for="mdp">Mot de passe</label>
          <input type="password" id="mdp" name="mdp" placeholder="••••••••" autocomplete="new-password">
          <div class="pw-strength">
            <div class="pw-seg" id="seg1"></div>
            <div class="pw-seg" id="seg2"></div>
            <div class="pw-seg" id="seg3"></div>
          </div>
          <div class="pw-hint">8+ caractères, 1 majuscule, 1 chiffre</div>
          <?php if (isset($errors['mdp'])): ?><span class="error-msg">⚠ <?= htmlspecialchars($errors['mdp']) ?></span><?php endif; ?>
        </div>

        <div class="form-group <?= isset($errors['confirm_mdp']) ? 'has-error' : '' ?>">
          <label for="confirm_mdp">Confirmer le mot de passe</label>
          <input type="password" id="confirm_mdp" name="confirm_mdp" placeholder="••••••••" autocomplete="off">
          <?php if (isset($errors['confirm_mdp'])): ?><span class="error-msg">⚠ <?= htmlspecialchars($errors['confirm_mdp']) ?></span><?php endif; ?>
        </div>

        <div class="checkbox-group">
          <input type="checkbox" id="terms" name="terms" <?= isset($_POST['terms']) ? 'checked' : '' ?>>
          <label for="terms">J'accepte les <a href="#">Conditions Générales</a> et la <a href="#">Politique de confidentialité</a></label>
        </div>
        <?php if (isset($errors['terms'])): ?>
          <span class="error-msg" style="display:block;margin-top:-8px;margin-bottom:12px">⚠ <?= htmlspecialchars($errors['terms']) ?></span>
        <?php endif; ?>

        <div class="checkbox-group">
          <input type="checkbox" id="newsletter" name="newsletter" <?= $form_data['newsletter'] ? 'checked' : '' ?>>
          <label for="newsletter">Je souhaite recevoir les offres exclusives et nouveautés</label>
        </div>

        <button type="submit" class="submit-btn" id="submitBtn">
          <span>Créer mon compte</span>
          <span>→</span>
        </button>
      </form>

      <div class="card-footer">
        <p>Déjà inscrit ? <a href="login.php">Se connecter</a></p>
      </div>
    </div>

  </div>
</main>

<script>
(function(){
  var segs = [document.getElementById('seg1'), document.getElementById('seg2'), document.getElementById('seg3')];
  var pwField = document.getElementById('mdp');

  function updateStrength() {
    var pwd = pwField.value;
    var score = 0;
    if (pwd.length >= 8)            score++;
    if (/[A-Z]/.test(pwd))          score++;
    if (/[a-z]/.test(pwd))          score++;
    if (/[0-9]/.test(pwd))          score++;
    if (/[^A-Za-z0-9]/.test(pwd))   score++;

    var active = score >= 5 ? 3 : score >= 4 ? 2 : score >= 2 ? 1 : 0;
    var cls    = score <= 2 ? 'weak' : score <= 3 ? 'medium' : 'strong';

    segs.forEach(function(seg, i){
      seg.className = 'pw-seg';
      if (i < active) seg.classList.add(cls);
    });
  }

  if (pwField) {
    pwField.addEventListener('input', updateStrength);
    updateStrength();
  }
})();
</script>

</body>
</html>