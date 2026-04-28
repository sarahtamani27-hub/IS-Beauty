<?php
require_once 'auth.php';
require_once 'connexion.php';

// ===== PROTECTION ADMIN =====
if (!$is_logged_in) {
    header('Location: login.php?msg=login_required');
    exit();
}
if (($user_role ?? 'client') !== 'admin') {
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Accès refusé — IS Beauty</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Inter:wght@400;500&display=swap" rel="stylesheet">
  <style>
    body{font-family:'Inter',sans-serif;background:#f5f0eb;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;}
    .box{background:white;border-radius:20px;padding:60px 48px;text-align:center;max-width:440px;box-shadow:0 8px 32px rgba(0,0,0,.08);}
    .icon{font-size:3.5rem;margin-bottom:16px;}
    h1{font-family:'Playfair Display',serif;font-size:1.8rem;color:#1a1a18;margin-bottom:10px;}
    p{color:#5c5a56;font-size:.9rem;line-height:1.7;margin-bottom:24px;}
    a{display:inline-block;padding:11px 28px;border-radius:50px;background:#1a1a18;color:white;text-decoration:none;font-size:.82rem;font-weight:500;}
  </style>
</head>
<body><div class="box"><div class="icon">🚫</div><h1>Accès refusé</h1><p>Vous n'avez pas les droits pour accéder à cette page.<br>Seuls les administrateurs peuvent y accéder.</p><a href="../index.php">← Retour à l'accueil</a></div></body>
</html>
<?php
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administration — IS Beauty</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg:#f5f0eb; --bg2:#ede8e1; --white:#fff;
      --dark:#1a1a18; --mid:#5c5a56; --light:#9a9690;
      --accent:#8a7c6e; --green:#4a5a48; --rose:#c4a882;
      --red:#c0392b; --tr:.3s cubic-bezier(.4,0,.2,1);
    }
    *{box-sizing:border-box;margin:0;padding:0;}
    html{scroll-behavior:smooth;}
    body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--dark);}
    a{text-decoration:none;color:inherit;}

    /* HEADER */
    .admin-header{
      background:var(--dark);
      padding:0 48px;
      height:64px;
      display:flex;align-items:center;justify-content:space-between;
      position:sticky;top:0;z-index:100;
    }
    .admin-header-left{display:flex;align-items:center;gap:16px;}
    .admin-logo{font-family:'Playfair Display',serif;font-size:1.4rem;font-style:italic;font-weight:700;color:white;}
    .admin-tag{display:inline-flex;align-items:center;gap:5px;background:rgba(255,255,255,.1);color:rgba(255,255,255,.7);padding:4px 12px;border-radius:50px;font-size:.68rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;}
    .admin-header a.back-btn{display:flex;align-items:center;gap:6px;color:rgba(255,255,255,.6);font-size:.78rem;font-weight:500;transition:color var(--tr);}
    .admin-header a.back-btn:hover{color:var(--rose);}

    /* PAGE HERO */
    .page-hero{
      background:linear-gradient(135deg,#1e1c1a 0%,#2a2826 50%,#1a1a18 100%);
      padding:48px 0 36px;
      text-align:center;
      position:relative;
      overflow:hidden;
    }
    .page-hero::before{content:'⚙️';position:absolute;right:-20px;top:50%;transform:translateY(-50%);font-size:14rem;opacity:.04;pointer-events:none;}
    .page-hero-inner{position:relative;z-index:1;}
    .page-eyebrow{font-size:.68rem;font-weight:600;letter-spacing:.18em;text-transform:uppercase;color:var(--rose);display:inline-flex;align-items:center;gap:10px;margin-bottom:10px;}
    .page-eyebrow::before,.page-eyebrow::after{content:'';width:20px;height:1px;background:var(--rose);}
    .page-hero h1{font-family:'Playfair Display',serif;font-size:2.4rem;font-weight:700;color:white;margin-bottom:6px;}
    .page-hero h1 em{font-style:italic;color:var(--rose);}
    .page-hero p{font-size:.85rem;color:rgba(255,255,255,.5);}

    /* STATS RAPIDES */
    .stats-bar{background:var(--white);border-bottom:1px solid rgba(0,0,0,.06);}
    .stats-inner{max-width:1000px;margin:0 auto;padding:20px 24px;display:grid;grid-template-columns:repeat(4,1fr);gap:0;}
    .stat-box{text-align:center;padding:0 20px;border-right:1px solid rgba(0,0,0,.06);}
    .stat-box:last-child{border-right:none;}
    .stat-n{font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:700;color:var(--dark);}
    .stat-l{font-size:.65rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:var(--light);margin-top:2px;}

    /* CONTAINER */
    .container{max-width:1000px;margin:0 auto;padding:0 24px;}
    .main{padding:36px 0 80px;}

    /* ALERTES */
    .alert{padding:14px 18px;border-radius:12px;margin-bottom:20px;font-size:.88rem;display:flex;align-items:center;gap:10px;}
    .alert-success{background:#f0f9f0;border:1px solid #90c890;color:#2e7d32;}
    .alert-error{background:#fff5f5;border:1px solid #f5c0c0;color:var(--red);}

    /* CARD */
    .card{background:var(--white);border-radius:20px;padding:36px;box-shadow:0 2px 12px rgba(0,0,0,.05);margin-bottom:28px;border:1px solid rgba(0,0,0,.05);}
    .card-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;padding-bottom:18px;border-bottom:1px solid rgba(0,0,0,.06);}
    .card-title{font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700;color:var(--dark);display:flex;align-items:center;gap:10px;}
    .card-count{font-size:.75rem;color:var(--light);background:var(--bg);padding:4px 12px;border-radius:50px;font-weight:500;}

    /* FORMULAIRE */
    .form-row{display:grid;grid-template-columns:1fr 1fr;gap:18px;}
    .form-row-3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:18px;}
    .form-group{margin-bottom:20px;}
    .form-group label{display:block;font-size:.7rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:var(--mid);margin-bottom:8px;}
    .form-group input,
    .form-group textarea,
    .form-group select{
      width:100%;padding:11px 16px;
      border:1.5px solid rgba(0,0,0,.1);
      border-radius:10px;
      font-family:'Inter',sans-serif;font-size:.88rem;
      color:var(--dark);background:var(--bg);
      outline:none;transition:border-color var(--tr),background var(--tr);
    }
    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus{border-color:var(--accent);background:white;}
    .form-group textarea{min-height:100px;resize:vertical;}
    .btn-submit{
      width:100%;padding:14px;
      background:var(--dark);color:white;
      border:none;border-radius:50px;
      font-family:'Inter',sans-serif;font-size:.84rem;font-weight:600;
      cursor:pointer;transition:all var(--tr);
      letter-spacing:.04em;text-transform:uppercase;
    }
    .btn-submit:hover{background:var(--green);transform:translateY(-2px);box-shadow:0 8px 24px rgba(74,90,72,.3);}
    .btn-cancel-link{display:block;text-align:center;margin-top:12px;color:var(--light);font-size:.82rem;transition:color var(--tr);}
    .btn-cancel-link:hover{color:var(--dark);}

    /* TABLEAU */
    .table-wrap{overflow-x:auto;border-radius:12px;border:1px solid rgba(0,0,0,.06);}
    table{width:100%;border-collapse:collapse;}
    thead th{background:var(--bg);padding:12px 16px;text-align:left;font-size:.65rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--light);white-space:nowrap;}
    tbody td{padding:14px 16px;border-bottom:1px solid rgba(0,0,0,.04);font-size:.84rem;color:var(--dark);}
    tbody tr:last-child td{border-bottom:none;}
    tbody tr:hover td{background:var(--bg);}
    .td-name{font-family:'Playfair Display',serif;font-weight:600;font-size:.92rem;}
    .td-cat{display:inline-flex;align-items:center;gap:5px;}
    .td-sous{font-size:.74rem;color:var(--light);font-style:italic;}
    .td-price{font-family:'Playfair Display',serif;font-weight:700;font-size:.95rem;}

    /* BADGES */
    .badge{padding:3px 10px;border-radius:50px;font-size:.62rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;}
    .badge-bestseller{background:var(--dark);color:white;}
    .badge-new{background:var(--green);color:white;}
    .badge-sale{background:#e07060;color:white;}

    /* BOUTONS ACTION */
    .action-btns{display:flex;align-items:center;gap:8px;}
    .btn-edit{
      padding:6px 14px;border-radius:50px;
      background:var(--bg2);color:var(--dark);
      border:1px solid rgba(0,0,0,.1);
      font-family:'Inter',sans-serif;font-size:.72rem;font-weight:500;
      cursor:pointer;transition:all var(--tr);
      text-decoration:none;display:inline-block;
    }
    .btn-edit:hover{background:var(--dark);color:white;border-color:var(--dark);}
    .btn-delete{
      padding:6px 14px;border-radius:50px;
      background:#fff0f0;color:var(--red);
      border:1px solid #ffd0d0;
      font-family:'Inter',sans-serif;font-size:.72rem;font-weight:500;
      cursor:pointer;transition:all var(--tr);
      text-decoration:none;display:inline-block;
    }
    .btn-delete:hover{background:var(--red);color:white;border-color:var(--red);}

    /* VIDE */
    .empty-table{text-align:center;padding:60px 20px;color:var(--light);font-size:.9rem;font-style:italic;}

    /* FOOTER */
    .admin-footer{background:var(--dark);color:rgba(255,255,255,.3);text-align:center;padding:20px;font-size:.75rem;}
    .admin-footer strong{color:var(--rose);}

    /* RESPONSIVE */
    @media(max-width:768px){
      .admin-header{padding:0 20px;}
      .container{padding:0 16px;}
      .form-row,.form-row-3{grid-template-columns:1fr;}
      .stats-inner{grid-template-columns:repeat(2,1fr);}
      .card{padding:24px 18px;}
    }
  </style>
</head>
<body>

<?php
// ===== AJOUTER UN PRODUIT =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
    $nom            = mysqli_real_escape_string($conn, $_POST['nom']);
    $description    = mysqli_real_escape_string($conn, $_POST['description']);
    $prix           = floatval($_POST['prix']);
    $categorie      = mysqli_real_escape_string($conn, $_POST['categorie']);
    $sous_categorie = mysqli_real_escape_string($conn, $_POST['sous_categorie']);
    $image          = mysqli_real_escape_string($conn, $_POST['image']);
    $badge          = mysqli_real_escape_string($conn, $_POST['badge']);
    $sql = "INSERT INTO produits (nom, description, prix, categorie, image, badge, sous_categorie) VALUES ('$nom','$description',$prix,'$categorie','$image','$badge','$sous_categorie')";
    if (mysqli_query($conn, $sql)) { $success = "Produit \"$nom\" ajouté avec succès !"; }
    else { $error = "Erreur : " . mysqli_error($conn); }
}

// ===== MODIFIER UN PRODUIT =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier'])) {
    $id             = intval($_POST['id']);
    $nom            = mysqli_real_escape_string($conn, $_POST['nom']);
    $description    = mysqli_real_escape_string($conn, $_POST['description']);
    $prix           = floatval($_POST['prix']);
    $categorie      = mysqli_real_escape_string($conn, $_POST['categorie']);
    $sous_categorie = mysqli_real_escape_string($conn, $_POST['sous_categorie']);
    $image          = mysqli_real_escape_string($conn, $_POST['image']);
    $badge          = mysqli_real_escape_string($conn, $_POST['badge']);
    $sql = "UPDATE produits SET nom='$nom',description='$description',prix=$prix,categorie='$categorie',sous_categorie='$sous_categorie',image='$image',badge='$badge' WHERE id=$id";
    if (mysqli_query($conn, $sql)) { $success = "Produit \"$nom\" modifié avec succès !"; }
    else { $error = "Erreur : " . mysqli_error($conn); }
}

// ===== SUPPRIMER UN PRODUIT =====
if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    mysqli_query($conn, "DELETE FROM produits WHERE id = $id");
    $success = "Produit supprimé avec succès.";
}

// ===== RÉCUPÉRER PRODUIT À MODIFIER =====
$produit_a_modifier = null;
if (isset($_GET['modifier'])) {
    $id = intval($_GET['modifier']);
    $r = mysqli_query($conn, "SELECT * FROM produits WHERE id = $id");
    $produit_a_modifier = mysqli_fetch_assoc($r);
}

// ===== TOUS LES PRODUITS =====
$produits = mysqli_query($conn, "SELECT * FROM produits ORDER BY categorie, sous_categorie");
$total_produits = mysqli_num_rows($produits);

// Stats par catégorie
$stats = ['Maquillage'=>0,'Soins Cheveux'=>0,'Parfums'=>0,'Soins Visage'=>0];
$tmp = mysqli_query($conn, "SELECT categorie, COUNT(*) as n FROM produits GROUP BY categorie");
while ($r = mysqli_fetch_assoc($tmp)) { $stats[$r['categorie']] = (int)$r['n']; }
?>

<!-- HEADER ADMIN -->
<header class="admin-header">
  <div class="admin-header-left">
    <span class="admin-logo">IS Beauty</span>
    <span class="admin-tag">⚙️ Admin</span>
  </div>
  <a href="../index.php" class="back-btn">← Retour au site</a>
</header>

<!-- HERO -->
<div class="page-hero">
  <div class="page-hero-inner">
    <div class="page-eyebrow">Espace administration</div>
    <h1>Gestion des <em>Produits</em></h1>
    <p>Connecté en tant qu'administrateur — <?= htmlspecialchars($user_prenom ?? '') ?></p>
  </div>
</div>

<!-- STATS -->
<div class="stats-bar">
  <div class="stats-inner">
    <div class="stat-box">
      <div class="stat-n"><?= $total_produits ?></div>
      <div class="stat-l">Total produits</div>
    </div>
    <div class="stat-box">
      <div class="stat-n"><?= $stats['Maquillage'] ?></div>
      <div class="stat-l">💄 Maquillage</div>
    </div>
    <div class="stat-box">
      <div class="stat-n"><?= $stats['Parfums'] + $stats['Soins Visage'] ?></div>
      <div class="stat-l">🌸 Parfums & Soins</div>
    </div>
    <div class="stat-box">
      <div class="stat-n"><?= $stats['Soins Cheveux'] ?></div>
      <div class="stat-l">💇 Soins Cheveux</div>
    </div>
  </div>
</div>

<!-- MAIN -->
<div class="main">
  <div class="container">

    <?php if (isset($success)): ?>
      <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
      <div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- FORMULAIRE -->
    <div class="card">
      <div class="card-header">
        <div class="card-title">
          <?= $produit_a_modifier ? '✏️ Modifier le produit' : '➕ Ajouter un produit' ?>
        </div>
      </div>

      <form method="POST">
        <?php if ($produit_a_modifier): ?>
          <input type="hidden" name="id" value="<?= $produit_a_modifier['id'] ?>">
        <?php endif; ?>

        <div class="form-row">
          <div class="form-group">
            <label>Nom du produit *</label>
            <input type="text" name="nom" value="<?= $produit_a_modifier ? htmlspecialchars($produit_a_modifier['nom']) : '' ?>" placeholder="ex: Fond de Teint Velours" required>
          </div>
          <div class="form-group">
            <label>Prix (€) *</label>
            <input type="number" name="prix" step="0.01" value="<?= $produit_a_modifier ? $produit_a_modifier['prix'] : '' ?>" placeholder="ex: 42.00" required>
          </div>
        </div>

        <div class="form-group">
          <label>Description</label>
          <textarea name="description" placeholder="Description du produit..."><?= $produit_a_modifier ? htmlspecialchars($produit_a_modifier['description']) : '' ?></textarea>
        </div>

        <div class="form-row-3">
          <div class="form-group">
            <label>Catégorie *</label>
            <select name="categorie" id="categorie" required onchange="updateSousCategorie()">
              <option value="">Choisir</option>
              <option value="Maquillage" <?= $produit_a_modifier && $produit_a_modifier['categorie']=='Maquillage'?'selected':'' ?>>💄 Maquillage</option>
              <option value="Soins Cheveux" <?= $produit_a_modifier && $produit_a_modifier['categorie']=='Soins Cheveux'?'selected':'' ?>>💇 Soins Cheveux</option>
              <option value="Parfums" <?= $produit_a_modifier && $produit_a_modifier['categorie']=='Parfums'?'selected':'' ?>>🌸 Parfums</option>
              <option value="Soins Visage" <?= $produit_a_modifier && $produit_a_modifier['categorie']=='Soins Visage'?'selected':'' ?>>✨ Soins Visage</option>
            </select>
          </div>
          <div class="form-group">
            <label>Sous-catégorie *</label>
            <select name="sous_categorie" id="sous_categorie" required>
              <option value="">Choisir d'abord la catégorie</option>
            </select>
          </div>
          <div class="form-group">
            <label>Badge</label>
            <select name="badge">
              <option value="">Aucun</option>
              <option value="bestseller" <?= $produit_a_modifier && $produit_a_modifier['badge']=='bestseller'?'selected':'' ?>>⭐ Best Seller</option>
              <option value="new" <?= $produit_a_modifier && $produit_a_modifier['badge']=='new'?'selected':'' ?>>🆕 Nouveau</option>
              <option value="sale" <?= $produit_a_modifier && $produit_a_modifier['badge']=='sale'?'selected':'' ?>>🏷️ Promo</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label>URL de l'image</label>
          <input type="text" name="image" value="<?= $produit_a_modifier ? htmlspecialchars($produit_a_modifier['image']) : '' ?>" placeholder="https://images.unsplash.com/...">
        </div>

        <button type="submit" name="<?= $produit_a_modifier ? 'modifier' : 'ajouter' ?>" class="btn-submit">
          <?= $produit_a_modifier ? '✏️ Modifier le produit' : '➕ Ajouter le produit' ?>
        </button>
        <?php if ($produit_a_modifier): ?>
          <a href="admin.php" class="btn-cancel-link">← Annuler la modification</a>
        <?php endif; ?>
      </form>
    </div>

    <!-- TABLEAU PRODUITS -->
    <div class="card">
      <div class="card-header">
        <div class="card-title">📦 Liste des produits</div>
        <span class="card-count"><?= $total_produits ?> produit<?= $total_produits > 1 ? 's' : '' ?></span>
      </div>

      <?php if ($total_produits === 0): ?>
        <p class="empty-table">Aucun produit pour l'instant. Ajoutez votre premier produit ci-dessus !</p>
      <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Nom</th>
              <th>Catégorie</th>
              <th>Sous-catégorie</th>
              <th>Prix</th>
              <th>Badge</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // Re-query pour éviter le problème de pointeur
            $produits2 = mysqli_query($conn, "SELECT * FROM produits ORDER BY categorie, sous_categorie");
            while ($p = mysqli_fetch_assoc($produits2)):
              $catEmoji = ['Maquillage'=>'💄','Soins Cheveux'=>'💇','Parfums'=>'🌸','Soins Visage'=>'✨'];
              $em = $catEmoji[$p['categorie']] ?? '🛍️';
            ?>
            <tr>
              <td style="color:var(--light);font-size:.78rem"><?= $p['id'] ?></td>
              <td><div class="td-name"><?= htmlspecialchars($p['nom']) ?></div></td>
              <td><span class="td-cat"><?= $em ?> <?= htmlspecialchars($p['categorie']) ?></span></td>
              <td><span class="td-sous"><?= htmlspecialchars($p['sous_categorie']) ?></span></td>
              <td><span class="td-price"><?= number_format($p['prix'], 2) ?> €</span></td>
              <td>
                <?php if ($p['badge']): ?>
                  <span class="badge badge-<?= $p['badge'] ?>"><?= $p['badge'] === 'bestseller' ? 'Best Seller' : ($p['badge'] === 'new' ? 'Nouveau' : 'Promo') ?></span>
                <?php else: ?>
                  <span style="color:var(--light)">—</span>
                <?php endif; ?>
              </td>
              <td>
                <div class="action-btns">
                  <a href="admin.php?modifier=<?= $p['id'] ?>" class="btn-edit">✏️ Modifier</a>
                  <a href="admin.php?supprimer=<?= $p['id'] ?>" onclick="return confirm('Supprimer ce produit ?')" class="btn-delete">🗑️ Supprimer</a>
                </div>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>

  </div>
</div>

<!-- FOOTER ADMIN -->
<footer class="admin-footer">
  © 2026 <strong>IS Beauty</strong> — Espace Administration
</footer>

<script>
const sousCategories = {
  'Maquillage':    ['Teint','Lèvres','Yeux','Joues','Pinceaux'],
  'Soins Cheveux': ['Shampoings','Après-shampoings','Masques','Huiles','Sérums','Traitements'],
  'Parfums':       ['Florale','Orientale','Boisée','Fraîche'],
  'Soins Visage':  ['Sérums','Crèmes','Masques','Contour yeux','Gommages']
};

function updateSousCategorie() {
  const cat = document.getElementById('categorie').value;
  const sousCat = document.getElementById('sous_categorie');
  sousCat.innerHTML = '<option value="">Choisir</option>';
  if (sousCategories[cat]) {
    sousCategories[cat].forEach(s => {
      sousCat.innerHTML += `<option value="${s}">${s}</option>`;
    });
  }
}

document.addEventListener('DOMContentLoaded', function() {
  const cat = document.getElementById('categorie').value;
  const sousCatValue = "<?= $produit_a_modifier ? addslashes($produit_a_modifier['sous_categorie']) : '' ?>";
  if (cat && sousCategories[cat]) {
    updateSousCategorie();
    if (sousCatValue) {
      const sel = document.getElementById('sous_categorie');
      for (let i = 0; i < sel.options.length; i++) {
        if (sel.options[i].value === sousCatValue) { sel.selectedIndex = i; break; }
      }
    }
  }
});
</script>
</body>
</html>