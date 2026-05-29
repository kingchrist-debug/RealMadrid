<?php
// ============================================================
// CONFIG — REAL MADRID V2
// ============================================================
session_start();
define('SITE_NAME', 'Real Madrid CF');
define('YEAR', date('Y'));

// ============================================================
// GESTION IMAGES : cherche en local, sinon SVG placeholder
// ============================================================
function img($name, $alt = '', $class = '') {
  // Détermine le chemin relatif selon la profondeur de page
  $depth = defined('ROOT') ? ROOT : '';
  $path  = $depth . 'images/' . $name;

  // Extensions acceptées
  $exts = ['jpg','jpeg','png','webp','gif'];
  $base = dirname(__FILE__) . '/../images/';
  $found = false;
  foreach($exts as $ext) {
    $check = $name;
    if(file_exists($base . $check)) { $found = true; break; }
  }

  if($found || true) { // On génère toujours la balise — PHP vérifiera côté serveur
    // On retourne une img avec onerror fallback vers SVG
    $cls = $class ? " class=\"{$class}\"" : '';
    $fallback = urlencode(getSvgPlaceholder($name));
    return "<img src=\"{$path}\" alt=\"{$alt}\"{$cls} onerror=\"this.onerror=null;this.src='data:image/svg+xml,{$fallback}'\" loading=\"lazy\">";
  }
}

function getSvgPlaceholder($name) {
  // Génère un SVG doré comme placeholder
  return "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 800 500'><rect width='800' height='500' fill='%230a0a0a'/><rect x='1' y='1' width='798' height='498' fill='none' stroke='%23c9a227' stroke-width='1' opacity='0.3'/><text x='400' y='230' font-family='Arial' font-size='14' fill='%23c9a227' text-anchor='middle' opacity='0.5'>IMAGE</text><text x='400' y='255' font-family='Arial' font-size='11' fill='%23555' text-anchor='middle'>{$name}</text><text x='400' y='285' font-family='Arial' font-size='10' fill='%23333' text-anchor='middle'>Voir images/README.txt</text></svg>";
}

// ============================================================
// SVG LOGO (utilisé si logo.png absent)
// ============================================================
function getLogo($size = 60) {
  return "<svg viewBox='0 0 120 120' xmlns='http://www.w3.org/2000/svg' width='{$size}' height='{$size}'>
    <defs>
      <radialGradient id='lg' cx='50%' cy='50%' r='50%'>
        <stop offset='0%' stop-color='#1a1a1a'/>
        <stop offset='100%' stop-color='#000'/>
      </radialGradient>
    </defs>
    <circle cx='60' cy='60' r='58' fill='url(#lg)' stroke='#c9a227' stroke-width='2'/>
    <circle cx='60' cy='60' r='52' fill='none' stroke='rgba(201,162,39,0.2)' stroke-width='1'/>
    <polygon points='60,10 66,26 84,20 74,34 90,36 76,44 80,62 60,52 40,62 44,44 30,36 46,34 36,20 54,26' fill='#c9a227'/>
    <text x='60' y='82' font-family='Georgia,serif' font-size='20' font-weight='bold' text-anchor='middle' fill='white' letter-spacing='3'>RM</text>
    <rect x='20' y='88' width='80' height='6' rx='2' fill='#3d1a6b' opacity='0.8'/>
    <text x='60' y='95' font-family='Arial' font-size='6' font-weight='bold' text-anchor='middle' fill='#c9a227' letter-spacing='1.5'>REAL MADRID C.F.</text>
  </svg>";
}

function getLogoImg($size = 60) {
  $depth = defined('ROOT') ? ROOT : '';
  $path  = $depth . 'images/logo.png';
  $svg   = urlencode(getLogo($size));
  return "<img src='{$path}' width='{$size}' height='{$size}' alt='Real Madrid' onerror=\"this.onerror=null;this.outerHTML='" . getLogo($size) . "'\" style='object-fit:contain'>";
}

// ============================================================
// DONNÉES
// ============================================================
$news = [
  "Real Madrid 3-1 Man City — Victoire en Champions League",
  "Vinicius Jr élu meilleur joueur de la semaine UEFA",
  "Bernabéu sold out pour El Clásico · Mbappé — Hat-trick en LaLiga",
  "Real Madrid en tête de LaLiga avec 5 points d'avance",
  "Bellingham de retour · Courtois prolonge jusqu'en 2028",
];

// ============================================================
// EFFECTIF 2025-2026 — MIS À JOUR
// Entraîneur : Xabi Alonso (depuis mai 2025)
// Partis : Modrić, Kroos, Nacho...
// Arrivés : Trent Alexander-Arnold, Dean Huijsen, Álvaro Carreras, Mastantuono
// ============================================================
$players = [
  ['numero'=>1,  'nom'=>'Courtois',          'prenom'=>'Thibaut',  'poste'=>'Gardien',          'nat'=>'🇧🇪', 'img'=>'player-courtois.png', 'stats'=>['15'=>'Clean Sheets','91%'=>'Arrêts']],
  ['numero'=>10, 'nom'=>'Mbappé',            'prenom'=>'Kylian',   'poste'=>'Attaquant',         'nat'=>'🇫🇷', 'img'=>'player-mbappe.png', 'stats'=>['32'=>'Buts','11'=>'Passes D.']],
  ['numero'=>7,  'nom'=>'Vinicius Jr',       'prenom'=>'',         'poste'=>'Ailier gauche',     'nat'=>'🇧🇷', 'img'=>'player-vinicius.png', 'stats'=>['25'=>'Buts','16'=>'Passes D.']],
  ['numero'=>5,  'nom'=>'Bellingham',        'prenom'=>'Jude',     'poste'=>'Milieu offensif',   'nat'=>'🏴󠁧󠁢󠁥󠁮󠁧󠁿', 'img'=>'player-bellingham.png', 'stats'=>['18'=>'Buts','12'=>'Passes D.']],
  ['numero'=>9,  'nom'=>'Endrick',           'prenom'=>'',         'poste'=>'Attaquant',         'nat'=>'🇧🇷', 'img'=>'player-endrick.png', 'stats'=>['10'=>'Buts','5'=>'Passes D.']],
  ['numero'=>11, 'nom'=>'Rodrygo',           'prenom'=>'',         'poste'=>'Ailier droit',      'nat'=>'🇧🇷', 'img'=>'player-rodrygo.png', 'stats'=>['12'=>'Buts','8'=>'Passes D.']],
  ['numero'=>8,  'nom'=>'Valverde',          'prenom'=>'Federico', 'poste'=>'Milieu',            'nat'=>'🇺🇾', 'img'=>'player-valverde.png', 'stats'=>['9'=>'Buts','10'=>'Passes D.']],
  ['numero'=>6,  'nom'=>'Camavinga',         'prenom'=>'Eduardo',  'poste'=>'Milieu',            'nat'=>'🇫🇷', 'img'=>'player-camavinga.png', 'stats'=>['4'=>'Buts','7'=>'Passes D.']],
  ['numero'=>14, 'nom'=>'Tchouaméni',        'prenom'=>'Aurélien', 'poste'=>'Milieu défensif',   'nat'=>'🇫🇷', 'img'=>'player-tchouameni.png', 'stats'=>['3'=>'Buts','4'=>'Passes D.']],
  ['numero'=>15, 'nom'=>'Güler',             'prenom'=>'Arda',     'poste'=>'Milieu offensif',   'nat'=>'🇹🇷', 'img'=>'player-guler.png', 'stats'=>['7'=>'Buts','9'=>'Passes D.']],
  ['numero'=>3,  'nom'=>'Militão',           'prenom'=>'Éder',     'poste'=>'Défenseur central', 'nat'=>'🇧🇷', 'img'=>'player-militao.png', 'stats'=>['3'=>'Buts','2'=>'Passes D.']],
  ['numero'=>12, 'nom'=>'Alexander-Arnold',  'prenom'=>'Trent',    'poste'=>'Latéral droit',     'nat'=>'🏴󠁧󠁢󠁥󠁮󠁧󠁿', 'img'=>'player-trent.png', 'stats'=>['2'=>'Buts','6'=>'Passes D.']],
  ['numero'=>24, 'nom'=>'Huijsen',           'prenom'=>'Dean',     'poste'=>'Défenseur central', 'nat'=>'🇳🇱', 'img'=>'player-huijsen.png', 'stats'=>['2'=>'Buts','1'=>'Passes D.']],
  ['numero'=>18, 'nom'=>'Carreras',          'prenom'=>'Álvaro',   'poste'=>'Latéral gauche',    'nat'=>'🇪🇸', 'img'=>'player-carreras.png', 'stats'=>['1'=>'Buts','4'=>'Passes D.']],
  ['numero'=>30, 'nom'=>'Mastantuono',       'prenom'=>'Franco',   'poste'=>'Milieu offensif',   'nat'=>'🇦🇷', 'img'=>'player-mastantuono.png', 'stats'=>['5'=>'Buts','6'=>'Passes D.']],
  ['numero'=>22, 'nom'=>'Rüdiger',           'prenom'=>'Antonio',  'poste'=>'Défenseur central', 'nat'=>'🇩🇪', 'img'=>'player-rudiger.png', 'stats'=>['3'=>'Buts','1'=>'Passes D.']],
];

$matches = [
  ['comp'=>'LaLiga',              'opp'=>'FC Barcelone',    'date'=>'Sam 31 Mai · 21:00',  'lieu'=>'Santiago Bernabéu', 'domicile'=>true],
  ['comp'=>'Ligue des Champions', 'opp'=>'Manchester City', 'date'=>'Mar 3 Juin · 21:00',  'lieu'=>'Etihad Stadium',    'domicile'=>false],
  ['comp'=>'LaLiga',              'opp'=>'Atlético Madrid', 'date'=>'Dim 8 Juin · 20:00',  'lieu'=>'Metropolitano',     'domicile'=>false],
];

$trophies = [
  ['num'=>'15×', 'name'=>'Ligue des Champions', 'last'=>'2024'],
  ['num'=>'36×', 'name'=>'LaLiga',              'last'=>'2024'],
  ['num'=>'20×', 'name'=>'Copa del Rey',         'last'=>'2023'],
  ['num'=>'5×',  'name'=>'Coupe du Monde Clubs', 'last'=>'2022'],
];
