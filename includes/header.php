<?php // includes/header.php ?>
<header class="header" id="header">
  <div class="header__inner">
    <a href="<?= defined('ROOT') ? ROOT : '' ?>index.php" class="header__logo">
      <?php echo getLogoImg(44); ?>
      <div class="header__logo-text">
        <span class="header__logo-main">REAL MADRID</span>
        <span class="header__logo-sub">CLUB DE FÚTBOL</span>
      </div>
    </a>
    <nav class="header__nav" id="nav">
      <?php
      $root = defined('ROOT') ? ROOT : '';
      $navItems = [
        ['href'=>$root.'index.php',          'label'=>'Accueil',   'id'=>'accueil'],
        ['href'=>$root.'pages/equipe.php',   'label'=>'Équipe',    'id'=>'equipe'],
        ['href'=>$root.'pages/palmares.php', 'label'=>'Palmarès',  'id'=>'palmares'],
        ['href'=>$root.'pages/stade.php',    'label'=>'Stade',     'id'=>'stade'],
        ['href'=>$root.'pages/live.php',     'label'=>'🔴 Live',   'id'=>'live'],
        ['href'=>$root.'pages/contact.php',  'label'=>'Contact',   'id'=>'contact'],
      ];
      foreach($navItems as $item):
        $active = (isset($currentPage) && $currentPage===$item['id']) ? ' active' : '';
      ?>
      <a href="<?=$item['href']?>" class="header__nav-link<?=$active?>">
        <span class="nav-link__text"><?=$item['label']?></span>
        <span class="nav-link__line"></span>
      </a>
      <?php endforeach; ?>
    </nav>
    <div class="header__right">
      <a href="<?= defined('ROOT') ? ROOT : '' ?>pages/contact.php" class="header__cta">REJOINDRE</a>
      <button class="header__burger" id="burger" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
  <!-- Ligne or animée -->
  <div class="header__progress" id="readProgress"></div>
</header>
