<?php
require_once '../includes/config.php';
define('ROOT','../');
$pageTitle   = "Santiago Bernabéu — Real Madrid CF";
$currentPage = "stade";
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

<!-- Hero stade plein écran -->
<section class="stadium-section" style="min-height:60vh;">
  <div class="stadium-section__bg">
    <?php echo img('stadium-1.jpg','Bernabéu','stadium-section__img'); ?>
  </div>
  <div class="stadium-section__overlay"></div>
  <div class="stadium-section__content" style="padding-top:160px;">
    <p class="section-eyebrow reveal" style="color:var(--gold)">Notre Maison</p>
    <h1 class="stadium-section__title reveal">
      SANTIAGO
      <span>BERNABÉU</span>
    </h1>
  </div>
</section>

<section class="stade-page">
  <div class="container">
    <div class="stade-layout">
      <div class="stade-img-wrap reveal">
        <?php echo img('stadium-1.jpg','Bernabéu extérieur','stade-img-main'); ?>
        <?php echo img('stadium-2.jpg','Bernabéu intérieur','stade-img-secondary'); ?>
      </div>
      <div class="stade-text reveal" style="transition-delay:150ms">
        <h3>Un Stade d'Exception</h3>
        <p>Le Stade Santiago Bernabéu, inauguré le 14 décembre 1947, est la demeure du Real Madrid depuis plus de 75 ans. Après une rénovation spectaculaire de 5 ans pour un coût de ~900 millions d'euros, il est aujourd'hui l'un des stades les plus modernes du monde.</p>
        <p>Avec son toit rétractable, sa façade en titane perforé et son anneau LED 360°, le Bernabéu redéfinit l'expérience footballistique.</p>
        <div class="stade-spec-list">
          <?php
          $specs = [
            'Capacité'           => '81 044 spectateurs',
            'Surface de jeu'     => '105 × 68 m',
            'Coût de rénovation' => '~900 millions €',
            'Inauguration'       => '14 décembre 1947',
            'Toit rétractable'   => 'Oui (2023)',
            'Anneau LED'         => '360° (2023)',
            'Statut UEFA'        => 'Stade 5 Étoiles ★★★★★',
            'Pelouse'            => 'Hybride (naturelle + synthétique)',
          ];
          foreach($specs as $l => $v):
          ?>
          <div class="stade-spec-row">
            <span><?= $l ?></span>
            <span><?= $v ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Matchs légendaires -->
    <div style="margin-top:100px;">
      <div class="reveal">
        <p class="section-eyebrow">Histoire</p>
        <h2 class="section-title">Matchs <span>Légendaires</span></h2>
      </div>
      <div style="margin-top:48px;">
        <?php
        $legendaires = [
          ['1960','Finale C1 : Real Madrid 7–3 Eintracht Francfort','Le match du siècle — Di Stéfano hat-trick'],
          ['1998','Finale C1 : Real Madrid 1–0 Juventus','La 7e Coupe d\'Europe'],
          ['2002','Finale C1 : Real Madrid 2–1 Bayer Leverkusen','La Volée de Zidane'],
          ['2014','Finale C1 : Real Madrid 4–1 Atlético Madrid','La Décima'],
          ['2017','Finale C1 : Real Madrid 4–1 Juventus','Cristiano Ronaldo roi'],
          ['2022','Finale C1 : Real Madrid 1–0 Liverpool','La Trezième'],
        ];
        foreach($legendaires as $i => $m):
        ?>
        <div class="reveal" style="transition-delay:<?= $i*80 ?>ms;display:flex;gap:32px;padding:24px 0;border-bottom:1px solid rgba(255,255,255,0.05);align-items:center;">
          <span style="font-family:var(--ff-display);font-weight:900;font-size:2rem;color:var(--gold);min-width:70px;"><?= $m[0] ?></span>
          <div>
            <div style="font-family:var(--ff-display);font-weight:700;font-size:1.2rem;color:var(--white);letter-spacing:1px;"><?= $m[1] ?></div>
            <div style="font-family:var(--ff-serif);font-style:italic;color:rgba(255,255,255,0.35);font-size:0.9rem;margin-top:4px;"><?= $m[2] ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php include '../includes/footer.php'; ?>
<script src="../assets/js/main.js"></script>
</body></html>
