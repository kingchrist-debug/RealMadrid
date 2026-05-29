<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

// Données depuis la BDD
$players  = $pdo->query("SELECT * FROM joueurs WHERE actif=1 ORDER BY ordre,numero LIMIT 4")->fetchAll();
$matches  = $pdo->query("SELECT * FROM matchs WHERE statut='programme' ORDER BY date_match ASC LIMIT 3")->fetchAll();
$trophies = $pdo->query("SELECT * FROM trophees ORDER BY ordre")->fetchAll();
$newsItems = ["Real Madrid leader de LaLiga","Mbappé — Hat-trick ce week-end","Bernabéu sold out pour El Clásico","Bellingham de retour à l'entraînement","Vinicius Jr élu meilleur joueur UEFA"];
$pageTitle  = "Real Madrid CF — Hala Madrid";
$currentPage = "accueil";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,300;0,700;0,900;1,700&family=Cormorant+Garamond:ital,wght@0,300;0,600;1,300&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

<?php include 'includes/header.php'; ?>

<!-- ================================================
     HERO
     ================================================ -->
<section class="hero">
  <div class="hero__bg">
    <!-- 📸 IMAGE DE FOND → images/hero-bg.jpg -->
    <?php echo img('hero-bg.jpg', 'Santiago Bernabéu', 'hero__bg-img'); ?>
  </div>
  <div class="hero__overlay"></div>
  <div class="hero__grid"></div>
  <div class="hero__scanlines"></div>

  <!-- 📸 JOUEUR HERO → images/hero-player.png (PNG fond transparent recommandé) -->
  <?php echo img('hero-player.png', 'Joueur Real Madrid', 'hero__player'); ?>

  <div class="hero__content">
    <div class="hero__eyebrow">Saison 2024 · 2025</div>
    <h1 class="hero__title">
      <span class="hero__title-l1">REAL MADRID</span>
      <span class="hero__title-l2">HALA</span>
      <span class="hero__title-l3">MADRID</span>
    </h1>
    <p class="hero__sub">14 fois Champions d'Europe · La Casa Blanca</p>
    <div class="hero__ctas">
      <a href="pages/equipe.php" class="btn-gold">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        L'Équipe
      </a>
      <a href="pages/palmares.php" class="btn-ghost">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
        Palmarès
      </a>
    </div>
    <div class="hero__stats">
      <div class="hstat">
        <span class="hstat-num" data-target="14" data-suffix="×">14×</span>
        <span class="hstat-label">Champions d'Europe</span>
      </div>
      <div class="hstat">
        <span class="hstat-num" data-target="36" data-suffix="×">36×</span>
        <span class="hstat-label">LaLiga</span>
      </div>
      <div class="hstat">
        <span class="hstat-num" data-target="1902">1902</span>
        <span class="hstat-label">Fondation</span>
      </div>
    </div>
  </div>
  <div class="hero__scroll">
    <span>SCROLL</span>
    <div class="hero__scroll-line"></div>
  </div>
</section>

<!-- TICKER -->
<div class="ticker">
  <div class="ticker__track">
    <?php foreach($news as $n): ?>
      <span><?= htmlspecialchars($n) ?></span>
      <span class="sep">◆</span>
    <?php endforeach; ?>
  </div>
</div>

<!-- ================================================
     PROCHAINS MATCHS
     ================================================ -->
<section class="matches section">
  <div class="container">
    <div class="reveal">
      <p class="section-eyebrow">Calendrier</p>
      <h2 class="section-title">Prochains <span>Matchs</span></h2>
    </div>
    <div class="matches__list">
      <?php foreach($matches as $i => $m): ?>
      <div class="match-row reveal" style="transition-delay:<?= $i*120 ?>ms">
        <!-- Équipe domicile -->
        <div class="match-team">
          <div class="match-team-badge">
            <?php if(($m['domicile']==1)): ?>
              <?php echo getLogoImg(40); ?>
            <?php else: ?>
              <div style="font-family:var(--ff-display);font-size:1.1rem;font-weight:900;color:rgba(255,255,255,0.3);">
                <?= strtoupper(substr($m['adversaire'],0,2)) ?>
              </div>
            <?php endif; ?>
          </div>
          <div>
            <?php if(($m['domicile']==1)): ?>
              <div class="match-team-name">Real Madrid</div>
              <div class="match-meta"><?= htmlspecialchars($m['lieu']) ?></div>
            <?php else: ?>
              <div class="match-team-name"><?= htmlspecialchars($m['adversaire']) ?></div>
              <div class="match-meta"><?= htmlspecialchars($m['lieu']) ?></div>
            <?php endif; ?>
          </div>
        </div>
        <!-- Centre -->
        <div style="text-align:center;">
          <div class="match-comp"><?= htmlspecialchars($m['competition']) ?></div>
          <?php if(($m['domicile']==1)): ?><div class="match-home">DOMICILE</div><?php endif; ?>
          <div class="match-vs" style="margin-top:8px;">VS</div>
          <div class="match-meta" style="margin-top:6px;"><?= htmlspecialchars(date('D d M Y', strtotime($m['date_match']))) ?></div>
        </div>
        <!-- Équipe adverse -->
        <div class="match-team match-team--opp">
          <div>
            <?php if(($m['domicile']==1)): ?>
              <div class="match-team-name"><?= htmlspecialchars($m['adversaire']) ?></div>
            <?php else: ?>
              <div class="match-team-name">Real Madrid</div>
            <?php endif; ?>
          </div>
          <div class="match-team-badge">
            <?php if(!($m['domicile']==1)): ?>
              <?php echo getLogoImg(40); ?>
            <?php else: ?>
              <div style="font-family:var(--ff-display);font-size:1.1rem;font-weight:900;color:rgba(255,255,255,0.3);">
                <?= strtoupper(substr($m['adversaire'],0,2)) ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================================================
     JOUEURS STARS
     ================================================ -->
<section class="players section section--alt">
  <div class="container">
    <div class="reveal" style="margin-bottom:0">
      <p class="section-eyebrow">Effectif</p>
      <h2 class="section-title" style="margin-bottom:0">Nos <span>Stars</span></h2>
      <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-top:8px;">
        <p style="font-family:var(--ff-serif);font-style:italic;color:rgba(255,255,255,0.35);font-size:1rem;">
          Les meilleurs joueurs du monde
        </p>
        <a href="pages/equipe.php" class="btn-ghost" style="padding:10px 24px;font-size:0.75rem;">
          Voir tout →
        </a>
      </div>
    </div>
  </div>
  <div class="players__grid" style="margin-top:40px;">
    <?php foreach($players as $i => $p): ?>
    <div class="player-card reveal" style="transition-delay:<?= $i*100 ?>ms">
      <div class="player-card__num-bg"><?= $p['numero'] ?></div>
      <!-- 📸 IMAGE JOUEUR → images/<?= $p['image'] ?> -->
      <?php echo img($p['image'], $p['prenom'].' '.$p['nom'], 'player-card__img'); ?>
      <div class="player-card__overlay"></div>
      <div class="player-card__info">
        <div class="player-card__num">#<?= $p['numero'] ?> · <?= $p['nationalite'] ?></div>
        <div class="player-card__name"><?= strtoupper($p['nom']) ?></div>
        <span class="player-card__pos"><?= htmlspecialchars($p['poste']) ?></span>
        <div class="player-card__stats">
          <?php foreach($p['stats'] as $k => $v): ?>
          <div>
            <span class="pcstat-v"><?= $v ?></span>
            <span class="pcstat-k"><?= $k ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ================================================
     STADE PLEIN ÉCRAN
     ================================================ -->
<section class="stadium-section">
  <div class="stadium-section__bg">
    <!-- 📸 PHOTO STADE → images/stadium-1.jpg -->
    <?php echo img('stadium-1.jpg', 'Santiago Bernabéu', 'stadium-section__img'); ?>
  </div>
  <div class="stadium-section__overlay"></div>
  <div class="stadium-section__content">
    <p class="section-eyebrow reveal" style="color:var(--gold)">Notre Maison</p>
    <h2 class="stadium-section__title reveal">
      SANTIAGO
      <span>BERNABÉU</span>
    </h2>
    <div class="stadium-facts">
      <div class="reveal">
        <span class="sfact-num" data-target="81044" data-suffix="">81,044</span>
        <span class="sfact-label">Capacité</span>
      </div>
      <div class="reveal" style="transition-delay:100ms">
        <span class="sfact-num">1947</span>
        <span class="sfact-label">Inauguration</span>
      </div>
      <div class="reveal" style="transition-delay:200ms">
        <span class="sfact-num">5★</span>
        <span class="sfact-label">UEFA Elite</span>
      </div>
      <div class="reveal" style="transition-delay:300ms">
        <span class="sfact-num">~900M€</span>
        <span class="sfact-label">Rénovation</span>
      </div>
    </div>
    <div style="margin-top:40px;" class="reveal">
      <a href="pages/stade.php" class="btn-ghost">Découvrir le stade →</a>
    </div>
  </div>
</section>

<!-- ================================================
     GALERIE
     ================================================ -->
<section class="gallery">
  <div class="gallery__grid">
    <!-- 📸 GALERIE → images/gallery-1.jpg à gallery-3.jpg + stadium-2.jpg -->
    <div class="gallery__item"><?php echo img('gallery-1.jpg', 'Galerie Real Madrid'); ?></div>
    <div class="gallery__item"><?php echo img('gallery-2.jpg', 'Galerie Real Madrid'); ?></div>
    <div class="gallery__item"><?php echo img('stadium-2.jpg', 'Bernabéu'); ?></div>
    <div class="gallery__item"><?php echo img('gallery-3.jpg', 'Galerie Real Madrid'); ?></div>
  </div>
</section>

<!-- ================================================
     TROPHÉES
     ================================================ -->
<section class="trophies-section">
  <div class="container">
    <div class="reveal">
      <p class="section-eyebrow">Histoire</p>
      <h2 class="section-title">Palmarès <span>Légendaire</span></h2>
    </div>
    <div class="trophies__strip reveal" style="margin-top:60px">
      <?php foreach($trophies as $t): ?>
      <div class="trophy-item">
        <span class="trophy-num"><?= $t['nombre'].'×' ?></span>
        <span class="trophy-name"><?= htmlspecialchars($t['competition']) ?></span>
        <span class="trophy-last">Dernier : <?= $t['dernier'] ?></span>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:48px;" class="reveal">
      <a href="pages/palmares.php" class="btn-ghost">Palmarès complet →</a>
    </div>
  </div>
</section>

<!-- ================================================
     CITATION HYMNE
     ================================================ -->
<section class="quote-section">
  <div class="quote-mark reveal">"</div>
  <blockquote class="quote-text reveal">
    Hala Madrid y nada más,<br>
    un équipo de campeones...
  </blockquote>
  <p class="quote-attr reveal">— Himno del Real Madrid C.F.</p>
</section>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
