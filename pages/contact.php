<?php
require_once '../includes/config.php';
define('ROOT','../');
$pageTitle   = "Contact — Real Madrid CF";
$currentPage = "contact";
$sent = false;
if($_SERVER['REQUEST_METHOD']==='POST') {
  $nom   = htmlspecialchars(trim($_POST['nom']   ?? ''));
  $email = filter_input(INPUT_POST,'email',FILTER_VALIDATE_EMAIL);
  $sujet = htmlspecialchars(trim($_POST['sujet'] ?? ''));
  $msg   = htmlspecialchars(trim($_POST['message'] ?? ''));
  $sent  = ($nom && $email && $sujet && $msg);
}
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
    <p class="page-hero__eyebrow">Nous écrire</p>
    <h1 class="page-hero__title reveal">Contactez<br>le <span>Club</span></h1>
  </div>
</section>

<section class="contact-page">
  <div class="container">
    <div class="contact-layout">
      <!-- Infos -->
      <div class="contact-text reveal">
        <p>Pour toute demande, suggestion ou information, notre équipe vous répond dans les meilleurs délais.</p>
        <div class="cinfo">
          <div class="cinfo__icon">📍</div>
          <div class="cinfo__text">
            <strong>Adresse</strong>
            <span>Av. Concha Espina, 1 · 28036 Madrid, Espagne</span>
          </div>
        </div>
        <div class="cinfo">
          <div class="cinfo__icon">📞</div>
          <div class="cinfo__text">
            <strong>Téléphone</strong>
            <span>+34 91 398 43 00</span>
          </div>
        </div>
        <div class="cinfo">
          <div class="cinfo__icon">✉</div>
          <div class="cinfo__text">
            <strong>Email</strong>
            <span>info@realmadrid.com</span>
          </div>
        </div>
        <div class="cinfo">
          <div class="cinfo__icon">🕐</div>
          <div class="cinfo__text">
            <strong>Horaires</strong>
            <span>Lun–Ven 9h–18h · Sam 9h–14h</span>
          </div>
        </div>

        <!-- Mini carte stylisée -->
        <div style="margin-top:40px;border:1px solid rgba(255,255,255,0.06);padding:32px;background:var(--dark2);">
          <svg viewBox="0 0 400 220" xmlns="http://www.w3.org/2000/svg" style="width:100%;">
            <rect width="400" height="220" fill="#0a0a0a"/>
            <line x1="0" y1="110" x2="400" y2="110" stroke="#1a1a1a" stroke-width="6"/>
            <line x1="200" y1="0" x2="200" y2="220" stroke="#1a1a1a" stroke-width="4"/>
            <line x1="0" y1="55" x2="400" y2="165" stroke="#1a1a1a" stroke-width="2"/>
            <rect x="145" y="82" width="110" height="56" rx="4" fill="#0f1f3d" stroke="rgba(201,162,39,0.3)" stroke-width="1"/>
            <text x="200" y="103" font-family="Barlow Condensed,sans-serif" font-size="9" font-weight="700" text-anchor="middle" fill="rgba(255,255,255,0.7)" letter-spacing="1">SANTIAGO</text>
            <text x="200" y="116" font-family="Barlow Condensed,sans-serif" font-size="9" font-weight="700" text-anchor="middle" fill="rgba(255,255,255,0.7)" letter-spacing="1">BERNABÉU</text>
            <text x="200" y="129" font-family="Space Mono,monospace" font-size="6" text-anchor="middle" fill="#c9a227">REAL MADRID CF</text>
            <polygon points="200,70 205,82 195,82" fill="#c9a227"/>
            <circle cx="200" cy="68" r="6" fill="#c9a227"/>
            <text x="200" y="72" font-family="Arial" font-size="7" text-anchor="middle" fill="#000" font-weight="bold">✦</text>
          </svg>
        </div>
      </div>

      <!-- Formulaire -->
      <div class="contact-form-wrap reveal" style="transition-delay:150ms">
        <h3>ENVOYER UN MESSAGE</h3>
        <?php if($sent): ?>
        <div class="form-ok" style="display:block">
          ✦ MESSAGE ENVOYÉ — Nous vous répondrons rapidement.
        </div>
        <?php endif; ?>
        <form method="POST" id="contactForm">
          <div class="fgroup">
            <label>Nom complet</label>
            <input type="text" name="nom" placeholder="Votre nom" required>
          </div>
          <div class="fgroup">
            <label>Adresse email</label>
            <input type="email" name="email" placeholder="votre@email.com" required>
          </div>
          <div class="fgroup">
            <label>Sujet</label>
            <select name="sujet" required>
              <option value="">Choisir un sujet</option>
              <option>Billetterie</option>
              <option>Visite du Bernabéu</option>
              <option>Boutique officielle</option>
              <option>Accréditation presse</option>
              <option>Partenariat</option>
              <option>Autre</option>
            </select>
          </div>
          <div class="fgroup">
            <label>Message</label>
            <textarea name="message" placeholder="Votre message..." required></textarea>
          </div>
          <button type="submit" class="btn-gold" style="width:100%;justify-content:center;cursor:none;">
            ENVOYER LE MESSAGE
          </button>
          <div class="form-ok" id="formOk">✦ MESSAGE ENVOYÉ AVEC SUCCÈS</div>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include '../includes/footer.php'; ?>
<script src="../assets/js/main.js"></script>
</body></html>
