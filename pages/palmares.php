<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
define('ROOT','../');
$trophies = $pdo->query("SELECT * FROM trophees ORDER BY ordre")->fetchAll();
$pageTitle   = "Palmarès — Real Madrid CF";
$currentPage = "palmares";
$palmares = [
  'Ligue des Champions'      => ['1956','1957','1958','1959','1960','1966','1998','2000','2002','2014','2016','2017','2018','2022'],
  'LaLiga'                   => ['1932','1933','1934','1936','1940','1941','1943','1944','1945','1946','1947','1948','1950','1951','1952','1953','1954','1955','1957','1958','1961','1962','1963','1964','1965','1967','1968','1969','1972','1975','1976','1978','1979','1980','1986','1987','1988','1989','1990','1995','1997','2001','2003','2007','2008','2012','2017','2020','2022','2024'],
  'Copa del Rey'             => ['1905','1906','1907','1908','1917','1934','1936','1946','1947','1962','1970','1974','1975','1980','1982','1989','1993','2011','2014','2023'],
  'Supercoupe UEFA'          => ['2002','2014','2016','2017','2018','2022'],
  'Coupe du Monde des Clubs' => ['2014','2016','2017','2018','2022','2023','2024','2025'],
  'Supercoupe d\'Espagne'    => ['1988','1989','1990','1993','1997','2001','2003','2008','2012','2017','2020','2022'],
];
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
    <p class="page-hero__eyebrow">Histoire Légendaire</p>
    <h1 class="page-hero__title reveal">Palmarès <span>Complet</span></h1>
  </div>
</section>

<!-- Strip trophées -->
<section style="background:var(--dark2);padding:60px 0;border-top:1px solid rgba(255,255,255,0.04);">
  <div class="container">
    <div class="trophies__strip reveal">
      <?php foreach($trophies as $t): ?>
      <div class="trophy-item">
        <span class="trophy-num"><?= $t['nombre'].'×' ?></span>
        <span class="trophy-name"><?= htmlspecialchars($t['competition']) ?></span>
        <span class="trophy-last">Dernier : <?= $t['dernier'] ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Liste détaillée -->
<section class="palmares-section">
  <div class="container">
    <?php foreach($palmares as $comp => $years): ?>
    <div class="palm-comp reveal">
      <div class="palm-title">
        <?= htmlspecialchars($comp) ?>
        <span><?= count($years) ?>× TITRE<?= count($years)>1?'S':'' ?></span>
      </div>
      <div class="palm-years">
        <?php foreach($years as $y): ?>
        <span class="year-tag"><?= $y ?></span>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>

    <!-- Total -->
    <?php $total = array_sum(array_map('count', $palmares)); ?>
    <div class="reveal" style="text-align:center;padding:80px 0 20px;">
      <p style="font-family:var(--ff-mono);font-size:0.7rem;color:rgba(255,255,255,0.25);letter-spacing:4px;text-transform:uppercase;margin-bottom:16px;">TOTAL TITRES OFFICIELS</p>
      <div style="font-family:var(--ff-display);font-weight:900;font-size:clamp(6rem,18vw,14rem);color:var(--gold);line-height:1;" data-target="<?= $total ?>"><?= $total ?>+</div>
      <p style="font-family:var(--ff-serif);font-style:italic;color:rgba(255,255,255,0.3);font-size:1.2rem;margin-top:12px;">Le club le plus titré de l'histoire</p>
    </div>
  </div>
</section>

<?php include '../includes/footer.php'; ?>
<script src="../assets/js/main.js"></script>
</body></html>
