<?php
// pages/equipe.php
require_once '../includes/config.php';
require_once '../includes/db.php';
define('ROOT','../');
$allPlayers = $pdo->query("SELECT * FROM joueurs WHERE actif=1 ORDER BY categorie, ordre, numero")->fetchAll();
$pageTitle   = "Équipe — Real Madrid CF";
$currentPage = "equipe";


?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title><?= $pageTitle ?></title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,300;0,700;0,900;1,700&family=Cormorant+Garamond:ital,wght@0,300;0,600;1,300&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include '../includes/header.php'; ?>

<section class="page-hero">
  <div class="container">
    <p class="page-hero__eyebrow">Saison 2024–2025</p>
    <h1 class="page-hero__title reveal">Notre <span>Équipe</span></h1>
  </div>
</section>

<section class="section" style="padding-top:60px;">
  <div class="container">
    <div class="filters reveal">
      <button class="filter-btn active" data-pos="all">Tous</button>
      <button class="filter-btn" data-pos="Gardien">Gardiens</button>
      <button class="filter-btn" data-pos="Défenseur">Défenseurs</button>
      <button class="filter-btn" data-pos="Milieu">Milieux</button>
      <button class="filter-btn" data-pos="Attaquant">Attaquants</button>
    </div>
    <div class="players-grid-full" style="gap:2px;">
      <?php foreach($allPlayers as $i => $p): ?>
      <div class="player-full reveal" data-pos="<?= htmlspecialchars($p['categorie']) ?>" style="transition-delay:<?= $i*60 ?>ms;transition:opacity 0.6s,transform 0.6s,filter 0.5s;">
        <?php echo img($p['image'], $p['prenom'].' '.$p['nom'], 'player-full__img'); ?>
        <div class="player-full__overlay"></div>
        <div class="player-full__info">
          <div class="player-full__num">#<?= $p['numero'] ?> <?= $p['nationalite'] ?></div>
          <div class="player-full__name"><?= strtoupper($p['nom']) ?></div>
          <span class="player-full__pos"><?= htmlspecialchars($p['poste']) ?></span>
          <div class="player-full__stats">
            <div><span class="pcstat-v"><?= $p['buts'] ?></span><span class="pcstat-k">Buts</span></div>
            <div><span class="pcstat-v"><?= $p['passes'] ?></span><span class="pcstat-k">Passes D.</span></div>
            <div><span class="pcstat-v"><?= $p['matchs'] ?></span><span class="pcstat-k">Matchs</span></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include '../includes/footer.php'; ?>
<script src="../assets/js/main.js"></script>
</body></html>
