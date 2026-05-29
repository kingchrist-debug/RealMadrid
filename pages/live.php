<?php
require_once '../includes/config.php';
require_once '../api/football.php';
define('ROOT', '../');
$pageTitle   = "Live & Classement — Real Madrid CF";
$currentPage = "live";

// Récupération données API
$upcoming  = getUpcomingMatches(6);
$results   = getRecentResults(6);
$standings = getLaLigaStandings();
$live      = getLiveMatch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="refresh" content="120"> <!-- Auto-refresh toutes les 2 min -->
  <title><?= $pageTitle ?></title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/live.css">
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,300;0,700;0,900;1,700&family=Cormorant+Garamond:ital,wght@0,300;0,600;1,300&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include '../includes/header.php'; ?>

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <p class="page-hero__eyebrow">Données en temps réel · football-data.org</p>
    <h1 class="page-hero__title reveal">Live <span>&amp; Stats</span></h1>
    <p style="font-family:var(--ff-mono);font-size:0.65rem;color:rgba(255,255,255,0.2);letter-spacing:3px;margin-top:12px;">
      MISE À JOUR AUTO TOUTES LES 2 MIN · CACHE 5 MIN
    </p>
  </div>
</section>

<!-- ================================================
     MATCH EN COURS (si live)
     ================================================ -->
<?php if($live): ?>
<section class="live-banner">
  <div class="container">
    <div class="live-banner__inner">
      <div class="live-badge">
        <span class="live-dot"></span>
        EN DIRECT
      </div>
      <div class="live-banner__comp"><?= htmlspecialchars($live['competition']) ?></div>
      <div class="live-banner__score">
        <span class="live-team"><?= htmlspecialchars($live['home']) ?></span>
        <span class="live-score">
          <?= $live['home_score'] ?> — <?= $live['away_score'] ?>
        </span>
        <span class="live-team"><?= htmlspecialchars($live['away']) ?></span>
      </div>
      <div class="live-banner__min"><?= $live['minute'] ?>'</div>
    </div>
  </div>
</section>
<?php endif; ?>

<div class="container live-layout">

  <!-- COLONNE GAUCHE -->
  <div class="live-col">

    <!-- PROCHAINS MATCHS -->
    <div class="live-block reveal">
      <div class="live-block__header">
        <p class="section-eyebrow" style="margin-bottom:0">Calendrier</p>
        <h2 class="live-block__title">Prochains Matchs</h2>
      </div>
      <?php if(empty($upcoming)): ?>
        <div class="api-empty">Aucun match programmé pour le moment.</div>
      <?php else: ?>
        <?php foreach($upcoming as $i => $m): ?>
        <div class="match-live-card reveal" style="transition-delay:<?= $i*80 ?>ms">
          <div class="mlc-comp"><?= htmlspecialchars($m['competition']) ?></div>
          <div class="mlc-teams">
            <div class="mlc-team">
              <?php if($m['home_crest']): ?>
                <img src="<?= htmlspecialchars($m['home_crest']) ?>" alt="" class="mlc-crest" onerror="this.style.display='none'">
              <?php endif; ?>
              <span class="mlc-name <?= strpos($m['home'],'Real Madrid')!==false ? 'mlc-name--rm' : '' ?>">
                <?= htmlspecialchars($m['home']) ?>
              </span>
            </div>
            <div class="mlc-vs">VS</div>
            <div class="mlc-team mlc-team--right">
              <span class="mlc-name <?= strpos($m['away'],'Real Madrid')!==false ? 'mlc-name--rm' : '' ?>">
                <?= htmlspecialchars($m['away']) ?>
              </span>
              <?php if($m['away_crest']): ?>
                <img src="<?= htmlspecialchars($m['away_crest']) ?>" alt="" class="mlc-crest" onerror="this.style.display='none'">
              <?php endif; ?>
            </div>
          </div>
          <div class="mlc-meta">
            <span>📅 <?= htmlspecialchars($m['date']) ?></span>
            <span>🕐 <?= htmlspecialchars($m['time']) ?></span>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- RÉSULTATS RÉCENTS -->
    <div class="live-block reveal" style="margin-top:40px">
      <div class="live-block__header">
        <p class="section-eyebrow" style="margin-bottom:0">Résultats</p>
        <h2 class="live-block__title">Derniers Matchs</h2>
      </div>
      <?php if(empty($results)): ?>
        <div class="api-empty">Aucun résultat disponible.</div>
      <?php else: ?>
        <?php foreach($results as $i => $r): ?>
        <div class="result-card reveal" style="transition-delay:<?= $i*60 ?>ms">
          <div class="rc-result rc-result--<?= strtolower($r['result']) ?>">
            <?= $r['result'] ?>
          </div>
          <div class="rc-info">
            <div class="rc-comp"><?= htmlspecialchars($r['competition']) ?></div>
            <div class="rc-match">
              Real Madrid
              <?php if($r['home']): ?>
                <strong class="rc-score"><?= $r['rm_goals'] ?> — <?= $r['opp_goals'] ?></strong>
                <?= htmlspecialchars($r['opponent']) ?>
              <?php else: ?>
                <strong class="rc-score"><?= $r['opp_goals'] ?> — <?= $r['rm_goals'] ?></strong>
                <?= htmlspecialchars($r['opponent']) ?>
              <?php endif; ?>
            </div>
            <div class="rc-date"><?= htmlspecialchars($r['date']) ?></div>
          </div>
          <?php if($r['opp_crest']): ?>
            <img src="<?= htmlspecialchars($r['opp_crest']) ?>" alt="" class="rc-crest" onerror="this.style.display='none'">
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div><!-- /live-col -->

  <!-- COLONNE DROITE : CLASSEMENT LALIGA -->
  <div class="live-col live-col--standings">
    <div class="live-block reveal">
      <div class="live-block__header">
        <p class="section-eyebrow" style="margin-bottom:0">Espagne</p>
        <h2 class="live-block__title">Classement LaLiga</h2>
      </div>
      <?php if(empty($standings)): ?>
        <div class="api-empty">Classement indisponible.</div>
      <?php else: ?>
      <div class="standings-table">
        <div class="st-header">
          <span class="st-pos">#</span>
          <span class="st-team">Équipe</span>
          <span class="st-pts">Pts</span>
          <span class="st-played">J</span>
          <span class="st-gd">DB</span>
          <span class="st-form">Forme</span>
        </div>
        <?php foreach($standings as $i => $row): ?>
        <div class="st-row reveal <?= $row['rm'] ? 'st-row--rm' : '' ?>" style="transition-delay:<?= $i*30 ?>ms">
          <span class="st-pos <?= $row['pos']<=4 ? 'st-pos--ucl' : ($row['pos']<=6 ? 'st-pos--el' : '') ?>">
            <?= $row['pos'] ?>
          </span>
          <span class="st-team">
            <?php if($row['crest']): ?>
              <img src="<?= htmlspecialchars($row['crest']) ?>" alt="" class="st-crest" onerror="this.style.display='none'">
            <?php endif; ?>
            <?= htmlspecialchars($row['team']) ?>
          </span>
          <span class="st-pts"><?= $row['pts'] ?></span>
          <span class="st-played"><?= $row['played'] ?></span>
          <span class="st-gd <?= $row['gd']>0?'st-gd--pos':($row['gd']<0?'st-gd--neg':'') ?>">
            <?= $row['gd']>0 ? '+'.$row['gd'] : $row['gd'] ?>
          </span>
          <span class="st-form">
            <?php
            $form = explode(',', $row['form'] ?? '');
            foreach(array_slice($form,-5) as $f):
              $cls = $f==='W'?'form-w':($f==='L'?'form-l':'form-d');
            ?>
              <span class="form-dot <?= $cls ?>"><?= $f ?></span>
            <?php endforeach; ?>
          </span>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="standings-legend">
        <span><span class="st-pos--ucl leg-dot"></span> Ligue des Champions</span>
        <span><span class="st-pos--el leg-dot"></span> Europa League</span>
      </div>
      <?php endif; ?>
    </div>
  </div>

</div><!-- /live-layout -->

<!-- REFRESH INFO -->
<div class="container" style="text-align:center;padding:40px 0 80px;">
  <p style="font-family:var(--ff-mono);font-size:0.65rem;color:rgba(255,255,255,0.15);letter-spacing:3px;">
    DONNÉES : FOOTBALL-DATA.ORG · CACHE : 5 MIN · AUTO-REFRESH : 2 MIN
  </p>
  <p style="font-family:var(--ff-mono);font-size:0.6rem;color:rgba(255,255,255,0.1);letter-spacing:2px;margin-top:8px;">
    DERNIÈRE MAJ : <?= date('H:i:s') ?>
  </p>
</div>

<?php include '../includes/footer.php'; ?>
<script src="../assets/js/main.js"></script>
</body>
</html>
