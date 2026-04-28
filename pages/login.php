<?php
session_start();

define('DB_HOST', 'localhost');
define('DB_NAME', 'isbeauty');
define('DB_USER', 'root');
define('DB_PASS', '');

$demoMode = false;

function getDBConnection() {
    try {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        return $pdo;
    } catch (PDOException $e) {
        return null;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'login') {
        $email    = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Email et mot de passe requis']);
            exit;
        }

        if ($demoMode) {
            if ($email === 'test@test.com' && $password === 'wrong') {
                echo json_encode(['success' => false, 'message' => 'Email ou mot de passe incorrect']);
            } else {
                $_SESSION['user']         = ['id'=>1,'email'=>$email,'prenom'=>'Utilisateur','nom'=>'Beauty','logged_in'=>true];
                $_SESSION['user_id']      = 1;
                $_SESSION['user_prenom']  = 'Utilisateur';
                echo json_encode(['success' => true, 'message' => 'Connexion réussie']);
            }
            exit;
        }

        $pdo = getDBConnection();
        if ($pdo) {
            $stmt = $pdo->prepare("SELECT id, mail as email, mdp as password, prenom, nom, role FROM users WHERE mail = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $role = $user['role'] ?? 'client';
                $_SESSION['user']        = ['id'=>$user['id'],'email'=>$user['email'],'prenom'=>$user['prenom'],'nom'=>$user['nom'],'role'=>$role,'logged_in'=>true];
                $_SESSION['user_id']     = $user['id'];
                $_SESSION['user_prenom'] = $user['prenom'];
                $_SESSION['user_role']   = $role;
                echo json_encode(['success' => true, 'message' => 'Connexion réussie', 'role' => $role]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Email ou mot de passe incorrect']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur de connexion à la base de données']);
        }
        exit;
    }
}

if (isset($_SESSION['user']) && $_SESSION['user']['logged_in'] === true) {
    header('Location: ../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion — IS Beauty</title>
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
    body{font-family:'Inter',sans-serif;color:var(--dark);min-height:100vh;overflow-x:hidden;
      background:var(--bg);
      display:flex;flex-direction:column;
    }

    /* Fond décoratif */
    body::before{
      content:'';position:fixed;inset:0;z-index:0;
      background:
        radial-gradient(ellipse at 80% 10%, rgba(196,168,130,.13) 0%, transparent 55%),
        radial-gradient(ellipse at 10% 90%, rgba(74,90,72,.10) 0%, transparent 50%);
      pointer-events:none;
    }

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
    main{position:relative;z-index:1;flex:1;display:flex;align-items:center;justify-content:center;padding:100px 24px 60px;}

    /* CARD */
    .card{
      width:100%;max-width:480px;
      background:var(--white);
      border-radius:24px;
      box-shadow:0 24px 64px rgba(0,0,0,.09),0 4px 16px rgba(0,0,0,.04);
      border:1px solid rgba(0,0,0,.05);
      overflow:hidden;
      animation:fadeUp .5s ease-out;
    }
    @keyframes fadeUp{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:none}}

    .card-inner{padding:52px 44px;}

    /* LOGO DÉCO */
    .card-brand{text-align:center;margin-bottom:32px;}
    .card-brand-logo{font-family:'Playfair Display',serif;font-size:2rem;font-style:italic;font-weight:700;color:var(--dark);}
    .card-brand-line{width:40px;height:2px;background:var(--rose);border-radius:99px;margin:10px auto 0;}

    .card-title{font-family:'Playfair Display',serif;font-size:1.55rem;font-weight:700;color:var(--dark);text-align:center;margin-bottom:6px;}
    .card-sub{font-size:.82rem;color:var(--light);text-align:center;font-weight:300;margin-bottom:36px;}

    /* CHAMPS */
    .field{margin-bottom:20px;}
    .field label{display:block;font-size:.7rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:var(--mid);margin-bottom:7px;}
    .field input{
      width:100%;padding:12px 16px;
      border:1.5px solid rgba(0,0,0,.1);border-radius:10px;
      font-family:'Inter',sans-serif;font-size:.9rem;color:var(--dark);
      background:var(--bg);outline:none;
      transition:border-color var(--tr),box-shadow var(--tr),background var(--tr);
    }
    .field input:focus{border-color:var(--rose);background:var(--white);box-shadow:0 0 0 3px rgba(196,168,130,.14);}
    .field input.error{border-color:var(--red);background:var(--red-light);}
    .field input.valid{border-color:var(--green);background:var(--green-light);}

    .pw-wrap{position:relative;}
    .pw-wrap input{padding-right:48px;}
    .pw-toggle{position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--light);font-size:1rem;padding:0;transition:color var(--tr);}
    .pw-toggle:hover{color:var(--dark);}

    .field-err{font-size:.72rem;color:var(--red);margin-top:5px;display:none;}
    .field-err.show{display:block;}

    /* OPTIONS */
    .form-options{display:flex;align-items:center;justify-content:space-between;margin-bottom:26px;flex-wrap:wrap;gap:8px;}
    .checkbox-row{display:flex;align-items:center;gap:8px;}
    .checkbox-row input[type="checkbox"]{width:16px;height:16px;accent-color:var(--rose);cursor:pointer;}
    .checkbox-row label{font-size:.8rem;color:var(--mid);cursor:pointer;}
    .link-accent{font-size:.8rem;color:var(--rose);font-weight:500;transition:color var(--tr);}
    .link-accent:hover{color:var(--accent);}

    /* BOUTON */
    .submit-btn{
      width:100%;padding:13px 24px;
      background:var(--dark);color:white;border:none;border-radius:50px;
      font-family:'Inter',sans-serif;font-size:.8rem;font-weight:600;
      letter-spacing:.07em;text-transform:uppercase;cursor:pointer;
      transition:var(--tr);display:flex;align-items:center;justify-content:center;gap:10px;
    }
    .submit-btn:hover{background:var(--green);transform:translateY(-2px);box-shadow:0 8px 24px rgba(74,90,72,.25);}
    .submit-btn:disabled{opacity:.6;cursor:not-allowed;transform:none;box-shadow:none;}

    /* DIVIDER */
    .divider{display:flex;align-items:center;gap:14px;margin:24px 0;font-size:.72rem;color:var(--light);letter-spacing:.06em;text-transform:uppercase;}
    .divider::before,.divider::after{content:'';flex:1;height:1px;background:rgba(0,0,0,.07);}

    /* SOCIAL */
    .social-btns{display:flex;gap:12px;margin-bottom:28px;}
    .social-btn{flex:1;display:flex;align-items:center;justify-content:center;gap:8px;padding:11px;border:1.5px solid rgba(0,0,0,.1);border-radius:10px;background:var(--bg);font-family:'Inter',sans-serif;font-size:.78rem;font-weight:500;color:var(--mid);cursor:pointer;transition:var(--tr);}
    .social-btn:hover{border-color:var(--dark);color:var(--dark);background:var(--bg2);}

    /* REGISTER FOOTER */
    .register-footer{text-align:center;padding-top:22px;border-top:1px solid rgba(0,0,0,.06);margin-top:4px;}
    .register-footer p{font-size:.8rem;color:var(--light);margin-bottom:12px;}
    .register-link{display:inline-flex;align-items:center;gap:7px;padding:10px 22px;background:var(--bg);border:1px solid rgba(0,0,0,.08);border-radius:50px;font-family:'Inter',sans-serif;font-size:.78rem;font-weight:600;color:var(--dark);transition:var(--tr);}
    .register-link:hover{background:var(--dark);color:white;border-color:var(--dark);}

    /* SUCCESS */
    .success-state{display:none;flex-direction:column;align-items:center;text-align:center;padding:48px 24px;}
    .success-state.show{display:flex;}
    .success-icon{font-size:3.5rem;margin-bottom:20px;animation:pop .5s cubic-bezier(.175,.885,.32,1.5);}
    @keyframes pop{from{transform:scale(0) rotate(-15deg);opacity:0}to{transform:scale(1) rotate(0);opacity:1}}
    .success-state h2{font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:700;color:var(--green);margin-bottom:8px;}
    .success-state p{font-size:.85rem;color:var(--light);margin-bottom:28px;}

    @media(max-width:640px){
      header{padding:0 20px;}
      nav{display:none;}
      main{padding:88px 16px 48px;}
      .card-inner{padding:36px 24px;}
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
    <a href="register.php" class="btn-sm btn-outline-dark">S'inscrire</a>
    <button class="cart-btn" onclick="location.href='panier.php'" title="Panier">🛒</button>
  </div>
</header>

<main>
  <div class="card">
    <div class="card-inner">

      <!-- BRAND -->
      <div class="card-brand">
        <div class="card-brand-logo">IS Beauty</div>
        <div class="card-brand-line"></div>
      </div>

      <div class="card-title">Bon retour 👋</div>
      <div class="card-sub">Connectez-vous à votre espace beauté</div>

      <!-- FORMULAIRE -->
      <div id="panel-login">
        <form id="loginForm" novalidate>
          <input type="hidden" name="action" value="login">

          <div class="field">
            <label for="login-email">Adresse email</label>
            <input type="email" id="login-email" name="email" placeholder="votre@email.com" autocomplete="email" required>
            <span class="field-err" id="err-login-email">Veuillez entrer un email valide.</span>
          </div>

          <div class="field">
            <label for="login-pw">Mot de passe</label>
            <div class="pw-wrap">
              <input type="password" id="login-pw" name="password" placeholder="••••••••" autocomplete="current-password" required>
              <button type="button" class="pw-toggle" onclick="togglePw('login-pw',this)" title="Afficher/masquer">👁</button>
            </div>
            <span class="field-err" id="err-login-pw">Veuillez entrer votre mot de passe.</span>
          </div>

          <div class="form-options">
            <div class="checkbox-row">
              <input type="checkbox" id="remember" name="remember">
              <label for="remember">Se souvenir de moi</label>
            </div>
            <a href="forgot_password.php" class="link-accent">Mot de passe oublié ?</a>
          </div>

          <button type="submit" class="submit-btn" id="login-submit-btn">
            <span>Se connecter</span>
            <span id="login-spinner" style="display:none">⏳</span>
          </button>
        </form>

        <div class="divider">ou continuer avec</div>
        <div class="social-btns">
          <a href="#" class="social-btn">🇬 Google</a>
          <a href="#" class="social-btn">🔵 Facebook</a>
        </div>

        <div class="register-footer">
          <p>Pas encore de compte ?</p>
          <a href="register.php" class="register-link">
            ✦ Créer un compte gratuitement
          </a>
        </div>
      </div>

      <!-- SUCCÈS -->
      <div class="success-state" id="success-login">
        <div class="success-icon">✓</div>
        <h2>Connexion réussie !</h2>
        <p>Bienvenue sur IS Beauty. Vous allez être redirigé(e)…</p>
        <button class="submit-btn" onclick="window.location.href='../index.php'" style="max-width:260px;margin:0 auto">
          Accéder à l'accueil →
        </button>
      </div>

    </div>
  </div>
</main>

<script>
function togglePw(inputId, btn) {
  var input = document.getElementById(inputId);
  if (input.type === 'password') {
    input.type = 'text';
    btn.textContent = '🙈';
  } else {
    input.type = 'password';
    btn.textContent = '👁';
  }
}

function showErr(id, show, msg) {
  var el = document.getElementById(id);
  if (!el) return;
  el.classList.toggle('show', show);
  if (msg) el.textContent = msg;
}

function markField(inputId, valid) {
  var el = document.getElementById(inputId);
  if (!el) return;
  el.classList.toggle('valid', valid);
  el.classList.toggle('error', !valid);
}

function isValidEmail(v) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
}

document.getElementById('loginForm').addEventListener('submit', function(e) {
  e.preventDefault();

  var email = document.getElementById('login-email').value.trim();
  var pw    = document.getElementById('login-pw').value;
  var ok    = true;

  if (!isValidEmail(email)) {
    showErr('err-login-email', true, 'Veuillez entrer un email valide.');
    markField('login-email', false); ok = false;
  } else {
    showErr('err-login-email', false);
    markField('login-email', true);
  }
  if (!pw) {
    showErr('err-login-pw', true, 'Veuillez entrer votre mot de passe.');
    markField('login-pw', false); ok = false;
  } else {
    showErr('err-login-pw', false);
    markField('login-pw', true);
  }
  if (!ok) return;

  var btn     = document.getElementById('login-submit-btn');
  var spinner = document.getElementById('login-spinner');
  btn.disabled = true;
  spinner.style.display = 'inline';
  btn.querySelector('span:first-child').textContent = 'Connexion…';

  fetch('login.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'action=login&email=' + encodeURIComponent(email) + '&password=' + encodeURIComponent(pw)
  })
  .then(function(r){ return r.json(); })
  .then(function(data) {
    if (data.success) {
      document.getElementById('panel-login').style.display = 'none';
      document.getElementById('success-login').classList.add('show');
      var dest = data.role === 'admin' ? '../pages/admin.php' : '../index.php';
      setTimeout(function(){ window.location.href = dest; }, 2000);
    } else {
      btn.disabled = false;
      spinner.style.display = 'none';
      btn.querySelector('span:first-child').textContent = 'Se connecter';
      showErr('err-login-email', true, data.message || 'Email ou mot de passe incorrect.');
      markField('login-email', false);
      markField('login-pw', false);
    }
  })
  .catch(function() {
    btn.disabled = false;
    spinner.style.display = 'none';
    btn.querySelector('span:first-child').textContent = 'Se connecter';
    showErr('err-login-email', true, 'Erreur de connexion au serveur.');
  });
});
</script>

</body>
</html>