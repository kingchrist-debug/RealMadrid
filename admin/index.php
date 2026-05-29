<?php
// admin/index.php — Espace Admin Real Madrid
session_start();
require_once '../includes/db.php';

$error = '';
$success = '';

// ================================================
// CONNEXION
// ================================================
if(isset($_POST['login'])) {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
  $stmt->execute([$username]);
  $admin = $stmt->fetch();
  if($admin && password_verify($password, $admin['password'])) {
    $_SESSION['admin_logged'] = true;
    $_SESSION['admin_user']   = $admin['username'];
    header('Location: index.php');
    exit;
  } else {
    $error = 'Identifiants incorrects.';
  }
}

// DÉCONNEXION
if(isset($_GET['logout'])) {
  session_destroy();
  header('Location: index.php');
  exit;
}

// Vérifie connexion
$logged = !empty($_SESSION['admin_logged']);

// ================================================
// ACTIONS CRUD (si connecté)
// ================================================
if($logged) {
  $action = $_POST['action'] ?? $_GET['action'] ?? '';

  // ----- JOUEURS -----
  if($action === 'add_joueur') {
    $img = $_FILES['image']['name'] ?? '';
    if(!empty($_FILES['image']['tmp_name'])) {
      $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
      $allowed = ['jpg','jpeg','png','webp','gif'];
      if(in_array($ext, $allowed)) {
        $newName = 'player-' . strtolower(preg_replace('/[^a-zA-Z0-9]/','-',$_POST['nom'])) . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $newName);
        $img = $newName;
      }
    } else {
      $img = $_POST['image_existing'] ?? '';
    }
    $stmt = $pdo->prepare("INSERT INTO joueurs (numero,prenom,nom,poste,categorie,nationalite,image,buts,passes,matchs,description) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([$_POST['numero'],$_POST['prenom'],$_POST['nom'],$_POST['poste'],$_POST['categorie'],$_POST['nationalite'],$img,$_POST['buts'],$_POST['passes'],$_POST['matchs'],$_POST['description']]);
    $success = 'Joueur ajouté avec succès !';
  }

  if($action === 'edit_joueur') {
    $img = $_POST['image_existing'] ?? '';
    if(!empty($_FILES['image']['tmp_name'])) {
      $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
      $newName = 'player-' . strtolower(preg_replace('/[^a-zA-Z0-9]/','-',$_POST['nom'])) . '.' . $ext;
      move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $newName);
      $img = $newName;
    }
    $stmt = $pdo->prepare("UPDATE joueurs SET numero=?,prenom=?,nom=?,poste=?,categorie=?,nationalite=?,image=?,buts=?,passes=?,matchs=?,description=? WHERE id=?");
    $stmt->execute([$_POST['numero'],$_POST['prenom'],$_POST['nom'],$_POST['poste'],$_POST['categorie'],$_POST['nationalite'],$img,$_POST['buts'],$_POST['passes'],$_POST['matchs'],$_POST['description'],$_POST['id']]);
    $success = 'Joueur modifié avec succès !';
  }

  if($action === 'delete_joueur' && isset($_GET['id'])) {
    $pdo->prepare("DELETE FROM joueurs WHERE id=?")->execute([$_GET['id']]);
    $success = 'Joueur supprimé.';
  }

  // ----- MATCHS -----
  if($action === 'add_match') {
    $stmt = $pdo->prepare("INSERT INTO matchs (competition,adversaire,date_match,lieu,domicile,score_rm,score_adv,statut) VALUES (?,?,?,?,?,?,?,?)");
    $scoreRm  = $_POST['score_rm']  !== '' ? (int)$_POST['score_rm']  : null;
    $scoreAdv = $_POST['score_adv'] !== '' ? (int)$_POST['score_adv'] : null;
    $stmt->execute([$_POST['competition'],$_POST['adversaire'],$_POST['date_match'],$_POST['lieu'],(int)$_POST['domicile'],$scoreRm,$scoreAdv,$_POST['statut']]);
    $success = 'Match ajouté !';
  }

  if($action === 'delete_match' && isset($_GET['id'])) {
    $pdo->prepare("DELETE FROM matchs WHERE id=?")->execute([$_GET['id']]);
    $success = 'Match supprimé.';
  }

  if($action === 'edit_match') {
    $scoreRm  = $_POST['score_rm']  !== '' ? (int)$_POST['score_rm']  : null;
    $scoreAdv = $_POST['score_adv'] !== '' ? (int)$_POST['score_adv'] : null;
    $stmt = $pdo->prepare("UPDATE matchs SET competition=?,adversaire=?,date_match=?,lieu=?,domicile=?,score_rm=?,score_adv=?,statut=? WHERE id=?");
    $stmt->execute([$_POST['competition'],$_POST['adversaire'],$_POST['date_match'],$_POST['lieu'],(int)$_POST['domicile'],$scoreRm,$scoreAdv,$_POST['statut'],$_POST['id']]);
    $success = 'Match modifié !';
  }
}

// Données
$tab = $_GET['tab'] ?? 'dashboard';
if($logged) {
  $joueurs      = $pdo->query("SELECT * FROM joueurs ORDER BY categorie,ordre,numero")->fetchAll();
  $matchsProg   = $pdo->query("SELECT * FROM matchs WHERE statut='programme' ORDER BY date_match ASC")->fetchAll();
  $matchsTerm   = $pdo->query("SELECT * FROM matchs WHERE statut='termine' ORDER BY date_match DESC LIMIT 10")->fetchAll();
  $nbJoueurs    = count($joueurs);
  $nbMatchsProg = count($matchsProg);
  $nbMatchsTerm = count($matchsTerm);
  // Joueur à éditer
  $editJoueur = null;
  $editMatch  = null;
  if(isset($_GET['edit_joueur'])) $editJoueur = $pdo->prepare("SELECT * FROM joueurs WHERE id=?")->execute([$_GET['edit_joueur']]) ? $pdo->query("SELECT * FROM joueurs WHERE id=".(int)$_GET['edit_joueur'])->fetch() : null;
  if(isset($_GET['edit_match']))  $editMatch  = $pdo->query("SELECT * FROM matchs WHERE id=".(int)$_GET['edit_match'])->fetch();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Admin — Real Madrid CF</title>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;700;900&family=Space+Mono&display=swap" rel="stylesheet">
  <style>
    :root{--gold:#C9A227;--dark:#080808;--dark2:#0e0e0e;--dark3:#141414;--white:#fff;--gray:#666;--red:#e74c3c;--green:#27ae60;}
    *{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:'Barlow Condensed',sans-serif;background:var(--dark);color:var(--white);min-height:100vh;}
    a{color:inherit;text-decoration:none;}

    /* LOGIN */
    .login-wrap{display:flex;align-items:center;justify-content:center;min-height:100vh;background:var(--dark);}
    .login-box{width:380px;padding:48px;background:var(--dark2);border:1px solid rgba(201,162,39,0.2);}
    .login-logo{text-align:center;font-size:3rem;margin-bottom:8px;}
    .login-title{text-align:center;font-size:1.6rem;letter-spacing:4px;color:var(--gold);margin-bottom:32px;}
    .form-group{margin-bottom:16px;}
    .form-group label{display:block;font-size:0.7rem;letter-spacing:3px;color:var(--gray);text-transform:uppercase;margin-bottom:6px;}
    .form-group input,.form-group select,.form-group textarea{width:100%;padding:12px;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);color:var(--white);font-family:'Barlow Condensed',sans-serif;font-size:1rem;}
    .form-group input:focus,.form-group select:focus,.form-group textarea:focus{outline:none;border-color:var(--gold);}
    .form-group textarea{resize:vertical;min-height:80px;}
    .btn{display:inline-flex;align-items:center;gap:8px;padding:10px 24px;font-family:'Barlow Condensed',sans-serif;font-size:0.85rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;cursor:pointer;border:none;transition:0.2s;}
    .btn-gold{background:var(--gold);color:var(--dark);}
    .btn-gold:hover{background:#e8c84a;}
    .btn-sm{padding:6px 14px;font-size:0.75rem;}
    .btn-red{background:rgba(231,76,60,0.15);color:var(--red);border:1px solid rgba(231,76,60,0.3);}
    .btn-red:hover{background:rgba(231,76,60,0.25);}
    .btn-blue{background:rgba(52,152,219,0.15);color:#3498db;border:1px solid rgba(52,152,219,0.3);}
    .btn-blue:hover{background:rgba(52,152,219,0.25);}
    .btn-green{background:rgba(39,174,96,0.15);color:var(--green);border:1px solid rgba(39,174,96,0.3);}
    .error{padding:12px 16px;background:rgba(231,76,60,0.15);border:1px solid rgba(231,76,60,0.3);color:var(--red);margin-bottom:16px;font-size:0.9rem;}
    .success{padding:12px 16px;background:rgba(39,174,96,0.15);border:1px solid rgba(39,174,96,0.3);color:var(--green);margin-bottom:20px;font-size:0.9rem;}

    /* LAYOUT ADMIN */
    .admin-layout{display:flex;min-height:100vh;}
    .sidebar{width:240px;background:var(--dark2);border-right:1px solid rgba(255,255,255,0.05);flex-shrink:0;display:flex;flex-direction:column;}
    .sidebar-logo{padding:24px 20px;border-bottom:1px solid rgba(255,255,255,0.05);}
    .sidebar-logo-title{font-size:1.1rem;font-weight:700;letter-spacing:3px;color:var(--gold);}
    .sidebar-logo-sub{font-size:0.6rem;color:var(--gray);letter-spacing:2px;margin-top:2px;}
    .sidebar-nav{padding:16px 0;flex:1;}
    .sidebar-nav a{display:flex;align-items:center;gap:10px;padding:12px 20px;font-size:0.85rem;letter-spacing:1px;color:rgba(255,255,255,0.45);transition:0.2s;}
    .sidebar-nav a:hover,.sidebar-nav a.active{color:var(--gold);background:rgba(201,162,39,0.06);border-left:2px solid var(--gold);}
    .sidebar-nav .icon{font-size:1.1rem;width:20px;text-align:center;}
    .sidebar-footer{padding:16px 20px;border-top:1px solid rgba(255,255,255,0.05);}
    .sidebar-footer a{font-size:0.75rem;color:var(--gray);letter-spacing:1px;}
    .sidebar-footer a:hover{color:var(--red);}

    /* MAIN */
    .admin-main{flex:1;overflow-y:auto;}
    .admin-header{padding:20px 32px;border-bottom:1px solid rgba(255,255,255,0.05);display:flex;align-items:center;justify-content:space-between;}
    .admin-header h1{font-size:1.8rem;letter-spacing:3px;color:var(--white);}
    .admin-header-user{font-size:0.75rem;color:var(--gray);letter-spacing:2px;}
    .admin-content{padding:32px;}

    /* DASHBOARD STATS */
    .dash-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:32px;}
    .dash-stat{background:var(--dark2);border:1px solid rgba(255,255,255,0.05);padding:24px;position:relative;overflow:hidden;}
    .dash-stat::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:var(--gold);}
    .dash-stat-num{font-size:3rem;font-weight:900;color:var(--gold);line-height:1;}
    .dash-stat-label{font-size:0.75rem;color:var(--gray);letter-spacing:2px;text-transform:uppercase;margin-top:4px;}

    /* TABLES */
    .admin-table{width:100%;border-collapse:collapse;margin-top:16px;}
    .admin-table th{background:rgba(255,255,255,0.03);padding:10px 14px;text-align:left;font-size:0.7rem;letter-spacing:3px;color:var(--gray);text-transform:uppercase;border-bottom:1px solid rgba(255,255,255,0.05);}
    .admin-table td{padding:12px 14px;border-bottom:1px solid rgba(255,255,255,0.04);font-size:0.9rem;vertical-align:middle;}
    .admin-table tr:hover td{background:rgba(255,255,255,0.02);}
    .player-thumb{width:40px;height:50px;object-fit:cover;object-position:top;border-radius:2px;}
    .badge{display:inline-block;padding:3px 10px;font-size:0.65rem;letter-spacing:1px;border-radius:2px;}
    .badge-w{background:rgba(39,174,96,0.2);color:var(--green);}
    .badge-l{background:rgba(231,76,60,0.2);color:var(--red);}
    .badge-d{background:rgba(255,255,255,0.08);color:var(--gray);}
    .badge-prog{background:rgba(201,162,39,0.15);color:var(--gold);}
    .section-title{font-size:1.5rem;letter-spacing:3px;color:var(--white);margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid rgba(255,255,255,0.06);}
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
    .form-full{grid-column:1/-1;}
    .block{background:var(--dark2);border:1px solid rgba(255,255,255,0.05);padding:24px;margin-bottom:28px;}
    .block-title{font-size:1.1rem;letter-spacing:3px;color:var(--gold);margin-bottom:20px;}
    .result-score{font-weight:700;color:var(--white);}
    .pos-num{font-family:'Space Mono',monospace;font-weight:700;color:var(--gold);}
    .rm-row td{background:rgba(201,162,39,0.05)!important;border-left:2px solid var(--gold);}
    @media(max-width:768px){
      .sidebar{width:60px;}
      .sidebar-nav a span,.sidebar-logo-title,.sidebar-logo-sub,.sidebar-footer{display:none;}
      .dash-stats{grid-template-columns:1fr;}
      .form-grid{grid-template-columns:1fr;}
    }
  </style>
</head>
<body>

<?php if(!$logged): ?>
<!-- ================================================
     PAGE LOGIN
     ================================================ -->
<div class="login-wrap">
  <div class="login-box">
    <div class="login-logo">⚽</div>
    <div class="login-title">ADMIN PANEL</div>
    <p style="text-align:center;color:var(--gray);font-size:0.85rem;letter-spacing:1px;margin-bottom:28px;">REAL MADRID C.F.</p>
    <?php if($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST">
      <div class="form-group">
        <label>Identifiant</label>
        <input type="text" name="username" placeholder="admin" required autofocus>
      </div>
      <div class="form-group">
        <label>Mot de passe</label>
        <input type="password" name="password" placeholder="••••••••" required>
      </div>
      <button type="submit" name="login" class="btn btn-gold" style="width:100%;justify-content:center;margin-top:8px;">
        SE CONNECTER
      </button>
    </form>
    <p style="text-align:center;margin-top:20px;font-size:0.7rem;color:var(--gray);letter-spacing:1px;">
      Mot de passe par défaut : <span style="color:var(--gold)">Admin1234!</span>
    </p>
  </div>
</div>

<?php else: ?>
<!-- ================================================
     DASHBOARD ADMIN
     ================================================ -->
<div class="admin-layout">
  <!-- SIDEBAR -->
  <div class="sidebar">
    <div class="sidebar-logo">
      <div style="font-size:1.5rem;margin-bottom:4px;">⚽</div>
      <div class="sidebar-logo-title">ADMIN</div>
      <div class="sidebar-logo-sub">REAL MADRID CF</div>
    </div>
    <nav class="sidebar-nav">
      <a href="?tab=dashboard" class="<?= $tab==='dashboard'?'active':'' ?>">
        <span class="icon">📊</span><span>Dashboard</span>
      </a>
      <a href="?tab=joueurs" class="<?= $tab==='joueurs'?'active':'' ?>">
        <span class="icon">👥</span><span>Joueurs</span>
      </a>
      <a href="?tab=matchs" class="<?= $tab==='matchs'?'active':'' ?>">
        <span class="icon">⚽</span><span>Matchs</span>
      </a>
      <a href="?tab=ajouter_joueur" class="<?= $tab==='ajouter_joueur'?'active':'' ?>">
        <span class="icon">➕</span><span>Ajouter joueur</span>
      </a>
      <a href="?tab=ajouter_match" class="<?= $tab==='ajouter_match'?'active':'' ?>">
        <span class="icon">📅</span><span>Ajouter match</span>
      </a>
      <a href="../index.php" target="_blank">
        <span class="icon">🌐</span><span>Voir le site</span>
      </a>
    </nav>
    <div class="sidebar-footer">
      <a href="?logout=1">🔒 Déconnexion</a>
    </div>
  </div>

  <!-- MAIN -->
  <div class="admin-main">
    <div class="admin-header">
      <h1><?= strtoupper(str_replace('_',' ',$tab)) ?></h1>
      <div class="admin-header-user">👤 <?= htmlspecialchars($_SESSION['admin_user']) ?></div>
    </div>
    <div class="admin-content">

      <?php if($success): ?>
      <div class="success">✅ <?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <!-- ============ DASHBOARD ============ -->
      <?php if($tab === 'dashboard'): ?>
      <div class="dash-stats">
        <div class="dash-stat">
          <div class="dash-stat-num"><?= $nbJoueurs ?></div>
          <div class="dash-stat-label">Joueurs</div>
        </div>
        <div class="dash-stat">
          <div class="dash-stat-num"><?= $nbMatchsProg ?></div>
          <div class="dash-stat-label">Matchs programmés</div>
        </div>
        <div class="dash-stat">
          <div class="dash-stat-num"><?= $nbMatchsTerm ?></div>
          <div class="dash-stat-label">Résultats récents</div>
        </div>
      </div>
      <div class="block">
        <div class="block-title">PROCHAINS MATCHS</div>
        <table class="admin-table">
          <tr><th>Compétition</th><th>Adversaire</th><th>Date</th><th>Lieu</th><th>D/E</th></tr>
          <?php foreach($matchsProg as $m): ?>
          <tr>
            <td><span class="badge badge-prog"><?= htmlspecialchars($m['competition']) ?></span></td>
            <td><?= htmlspecialchars($m['adversaire']) ?></td>
            <td><?= date('d M Y H:i', strtotime($m['date_match'])) ?></td>
            <td style="color:var(--gray);font-size:0.8rem"><?= htmlspecialchars($m['lieu']) ?></td>
            <td><?= $m['domicile'] ? '🏠' : '✈️' ?></td>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>

      <!-- ============ JOUEURS ============ -->
      <?php elseif($tab === 'joueurs'): ?>

      <?php if($editJoueur): ?>
      <div class="block">
        <div class="block-title">✏️ MODIFIER : <?= htmlspecialchars($editJoueur['prenom'].' '.$editJoueur['nom']) ?></div>
        <form method="POST" enctype="multipart/form-data">
          <input type="hidden" name="action" value="edit_joueur">
          <input type="hidden" name="id" value="<?= $editJoueur['id'] ?>">
          <input type="hidden" name="image_existing" value="<?= htmlspecialchars($editJoueur['image']) ?>">
          <div class="form-grid">
            <div class="form-group"><label>Numéro</label><input type="number" name="numero" value="<?= $editJoueur['numero'] ?>" required></div>
            <div class="form-group"><label>Prénom</label><input type="text" name="prenom" value="<?= htmlspecialchars($editJoueur['prenom']) ?>"></div>
            <div class="form-group"><label>Nom *</label><input type="text" name="nom" value="<?= htmlspecialchars($editJoueur['nom']) ?>" required></div>
            <div class="form-group"><label>Poste</label><input type="text" name="poste" value="<?= htmlspecialchars($editJoueur['poste']) ?>"></div>
            <div class="form-group"><label>Catégorie</label>
              <select name="categorie">
                <?php foreach(['Gardien','Défenseur','Milieu','Attaquant'] as $c): ?>
                <option <?= $editJoueur['categorie']===$c?'selected':'' ?>><?= $c ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group"><label>Nationalité (emoji)</label><input type="text" name="nationalite" value="<?= htmlspecialchars($editJoueur['nationalite']) ?>"></div>
            <div class="form-group"><label>Buts</label><input type="number" name="buts" value="<?= $editJoueur['buts'] ?>"></div>
            <div class="form-group"><label>Passes décisives</label><input type="number" name="passes" value="<?= $editJoueur['passes'] ?>"></div>
            <div class="form-group"><label>Matchs joués</label><input type="number" name="matchs" value="<?= $editJoueur['matchs'] ?>"></div>
            <div class="form-group"><label>Photo (laisser vide = garder)</label><input type="file" name="image" accept="image/*"></div>
            <div class="form-group form-full"><label>Description</label><textarea name="description"><?= htmlspecialchars($editJoueur['description']) ?></textarea></div>
          </div>
          <button type="submit" class="btn btn-gold">💾 ENREGISTRER</button>
          <a href="?tab=joueurs" class="btn" style="background:rgba(255,255,255,0.05);margin-left:8px;">ANNULER</a>
        </form>
      </div>
      <?php endif; ?>

      <table class="admin-table">
        <tr><th>Photo</th><th>#</th><th>Nom</th><th>Poste</th><th>Cat.</th><th>Buts</th><th>Passes</th><th>Matchs</th><th>Actions</th></tr>
        <?php foreach($joueurs as $j): ?>
        <tr>
          <td>
            <?php if($j['image']): ?>
            <img src="../images/<?= htmlspecialchars($j['image']) ?>" class="player-thumb" onerror="this.style.display='none'">
            <?php else: ?><span style="color:var(--gray)">—</span><?php endif; ?>
          </td>
          <td class="pos-num"><?= $j['numero'] ?></td>
          <td><strong><?= htmlspecialchars($j['prenom'].' '.$j['nom']) ?></strong><br><span style="color:var(--gray);font-size:0.75rem"><?= $j['nationalite'] ?></span></td>
          <td style="color:var(--gray);font-size:0.85rem"><?= htmlspecialchars($j['poste']) ?></td>
          <td><span class="badge badge-prog"><?= $j['categorie'] ?></span></td>
          <td><?= $j['buts'] ?></td>
          <td><?= $j['passes'] ?></td>
          <td><?= $j['matchs'] ?></td>
          <td style="display:flex;gap:6px;flex-wrap:wrap">
            <a href="?tab=joueurs&edit_joueur=<?= $j['id'] ?>" class="btn btn-blue btn-sm">✏️</a>
            <a href="?tab=joueurs&action=delete_joueur&id=<?= $j['id'] ?>" class="btn btn-red btn-sm" onclick="return confirm('Supprimer <?= htmlspecialchars($j['nom']) ?> ?')">🗑️</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </table>

      <!-- ============ MATCHS ============ -->
      <?php elseif($tab === 'matchs'): ?>

      <?php if($editMatch): ?>
      <div class="block">
        <div class="block-title">✏️ MODIFIER LE MATCH</div>
        <form method="POST">
          <input type="hidden" name="action" value="edit_match">
          <input type="hidden" name="id" value="<?= $editMatch['id'] ?>">
          <div class="form-grid">
            <div class="form-group"><label>Compétition</label><input type="text" name="competition" value="<?= htmlspecialchars($editMatch['competition']) ?>" required></div>
            <div class="form-group"><label>Adversaire</label><input type="text" name="adversaire" value="<?= htmlspecialchars($editMatch['adversaire']) ?>" required></div>
            <div class="form-group"><label>Date & heure</label><input type="datetime-local" name="date_match" value="<?= date('Y-m-d\TH:i', strtotime($editMatch['date_match'])) ?>" required></div>
            <div class="form-group"><label>Lieu</label><input type="text" name="lieu" value="<?= htmlspecialchars($editMatch['lieu']) ?>"></div>
            <div class="form-group"><label>Domicile / Extérieur</label>
              <select name="domicile"><option value="1" <?= $editMatch['domicile']?'selected':'' ?>>🏠 Domicile</option><option value="0" <?= !$editMatch['domicile']?'selected':'' ?>>✈️ Extérieur</option></select>
            </div>
            <div class="form-group"><label>Statut</label>
              <select name="statut">
                <?php foreach(['programme','termine','annule'] as $s): ?>
                <option <?= $editMatch['statut']===$s?'selected':'' ?>><?= $s ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group"><label>Score Real Madrid</label><input type="number" name="score_rm" value="<?= $editMatch['score_rm'] ?>" placeholder="—"></div>
            <div class="form-group"><label>Score Adversaire</label><input type="number" name="score_adv" value="<?= $editMatch['score_adv'] ?>" placeholder="—"></div>
          </div>
          <button type="submit" class="btn btn-gold">💾 ENREGISTRER</button>
          <a href="?tab=matchs" class="btn" style="background:rgba(255,255,255,0.05);margin-left:8px;">ANNULER</a>
        </form>
      </div>
      <?php endif; ?>

      <div class="block">
        <div class="block-title">📅 MATCHS PROGRAMMÉS</div>
        <table class="admin-table">
          <tr><th>Compétition</th><th>Adversaire</th><th>Date</th><th>D/E</th><th>Actions</th></tr>
          <?php foreach($matchsProg as $m): ?>
          <tr>
            <td><span class="badge badge-prog"><?= htmlspecialchars($m['competition']) ?></span></td>
            <td><?= htmlspecialchars($m['adversaire']) ?></td>
            <td><?= date('d M Y · H:i', strtotime($m['date_match'])) ?></td>
            <td><?= $m['domicile']?'🏠 Dom':'✈️ Ext' ?></td>
            <td style="display:flex;gap:6px">
              <a href="?tab=matchs&edit_match=<?= $m['id'] ?>" class="btn btn-blue btn-sm">✏️</a>
              <a href="?tab=matchs&action=delete_match&id=<?= $m['id'] ?>" class="btn btn-red btn-sm" onclick="return confirm('Supprimer ce match ?')">🗑️</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>

      <div class="block">
        <div class="block-title">🏁 RÉSULTATS RÉCENTS</div>
        <table class="admin-table">
          <tr><th>Compétition</th><th>Match</th><th>Score</th><th>Résultat</th><th>Actions</th></tr>
          <?php foreach($matchsTerm as $m):
            $rm = $m['score_rm']; $adv = $m['score_adv'];
            $res = $rm>$adv?'W':($rm<$adv?'L':'D');
            $badge = $res==='W'?'badge-w':($res==='L'?'badge-l':'badge-d');
          ?>
          <tr>
            <td><span style="font-size:0.75rem;color:var(--gray)"><?= htmlspecialchars($m['competition']) ?></span></td>
            <td>Real Madrid vs <?= htmlspecialchars($m['adversaire']) ?></td>
            <td class="result-score"><?= $m['domicile'] ? "{$rm} — {$adv}" : "{$adv} — {$rm}" ?></td>
            <td><span class="badge <?= $badge ?>"><?= $res==='W'?'VICTOIRE':($res==='L'?'DÉFAITE':'NUL') ?></span></td>
            <td style="display:flex;gap:6px">
              <a href="?tab=matchs&edit_match=<?= $m['id'] ?>" class="btn btn-blue btn-sm">✏️</a>
              <a href="?tab=matchs&action=delete_match&id=<?= $m['id'] ?>" class="btn btn-red btn-sm" onclick="return confirm('Supprimer ?')">🗑️</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>

      <!-- ============ AJOUTER JOUEUR ============ -->
      <?php elseif($tab === 'ajouter_joueur'): ?>
      <div class="block">
        <div class="block-title">➕ NOUVEAU JOUEUR</div>
        <form method="POST" enctype="multipart/form-data">
          <input type="hidden" name="action" value="add_joueur">
          <div class="form-grid">
            <div class="form-group"><label>Numéro *</label><input type="number" name="numero" required></div>
            <div class="form-group"><label>Prénom</label><input type="text" name="prenom"></div>
            <div class="form-group"><label>Nom *</label><input type="text" name="nom" required></div>
            <div class="form-group"><label>Poste</label><input type="text" name="poste" placeholder="Attaquant, Milieu..."></div>
            <div class="form-group"><label>Catégorie</label>
              <select name="categorie"><option>Gardien</option><option>Défenseur</option><option>Milieu</option><option>Attaquant</option></select>
            </div>
            <div class="form-group"><label>Nationalité (emoji 🇫🇷)</label><input type="text" name="nationalite"></div>
            <div class="form-group"><label>Buts</label><input type="number" name="buts" value="0"></div>
            <div class="form-group"><label>Passes décisives</label><input type="number" name="passes" value="0"></div>
            <div class="form-group"><label>Matchs joués</label><input type="number" name="matchs" value="0"></div>
            <div class="form-group"><label>Photo du joueur</label><input type="file" name="image" accept="image/*"></div>
            <div class="form-group form-full"><label>Description</label><textarea name="description" placeholder="Description du joueur..."></textarea></div>
          </div>
          <button type="submit" class="btn btn-gold">➕ AJOUTER LE JOUEUR</button>
        </form>
      </div>

      <!-- ============ AJOUTER MATCH ============ -->
      <?php elseif($tab === 'ajouter_match'): ?>
      <div class="block">
        <div class="block-title">📅 NOUVEAU MATCH</div>
        <form method="POST">
          <input type="hidden" name="action" value="add_match">
          <div class="form-grid">
            <div class="form-group"><label>Compétition *</label>
              <select name="competition">
                <option>LaLiga</option><option>Ligue des Champions</option>
                <option>Copa del Rey</option><option>Supercoupe d'Espagne</option>
                <option>Coupe du Monde des Clubs</option><option>Autre</option>
              </select>
            </div>
            <div class="form-group"><label>Adversaire *</label><input type="text" name="adversaire" required placeholder="FC Barcelone..."></div>
            <div class="form-group"><label>Date & heure *</label><input type="datetime-local" name="date_match" required></div>
            <div class="form-group"><label>Lieu</label><input type="text" name="lieu" placeholder="Santiago Bernabéu..."></div>
            <div class="form-group"><label>Domicile / Extérieur</label>
              <select name="domicile"><option value="1">🏠 Domicile</option><option value="0">✈️ Extérieur</option></select>
            </div>
            <div class="form-group"><label>Statut</label>
              <select name="statut"><option value="programme">Programmé</option><option value="termine">Terminé</option><option value="annule">Annulé</option></select>
            </div>
            <div class="form-group"><label>Score Real Madrid (si terminé)</label><input type="number" name="score_rm" placeholder="—"></div>
            <div class="form-group"><label>Score Adversaire (si terminé)</label><input type="number" name="score_adv" placeholder="—"></div>
          </div>
          <button type="submit" class="btn btn-gold">➕ AJOUTER LE MATCH</button>
        </form>
      </div>

      <?php endif; ?>
    </div><!-- /admin-content -->
  </div><!-- /admin-main -->
</div><!-- /admin-layout -->
<?php endif; ?>
</body>
</html>
