// ================================================
// REAL MADRID V2 — ANIMATIONS ULTRA FLUIDES
// Glitch · Parallax · 3D Tilt · Cursor · Scroll Reveal
// ================================================

(function() {
'use strict';

// ------------------------------------------------
// CURSEUR CUSTOM
// ------------------------------------------------
const cursor   = document.getElementById('cursor');
const follower = document.getElementById('cursorFollower');
let mx = 0, my = 0, fx = 0, fy = 0;

document.addEventListener('mousemove', e => {
  mx = e.clientX; my = e.clientY;
  if(cursor) {
    cursor.style.left = mx + 'px';
    cursor.style.top  = my + 'px';
  }
});

// Follower avec lag
function animateCursor() {
  fx += (mx - fx) * 0.12;
  fy += (my - fy) * 0.12;
  if(follower) {
    follower.style.left = fx + 'px';
    follower.style.top  = fy + 'px';
  }
  requestAnimationFrame(animateCursor);
}
animateCursor();

// Hover sur liens
document.querySelectorAll('a, button, .player-card, .trophy-item, .match-row, .gallery__item').forEach(el => {
  el.addEventListener('mouseenter', () => {
    if(cursor)   { cursor.style.width='16px'; cursor.style.height='16px'; }
    if(follower) { follower.style.width='50px'; follower.style.height='50px'; follower.style.opacity='0.4'; }
  });
  el.addEventListener('mouseleave', () => {
    if(cursor)   { cursor.style.width='10px'; cursor.style.height='10px'; }
    if(follower) { follower.style.width='32px'; follower.style.height='32px'; follower.style.opacity='1'; }
  });
});

// ------------------------------------------------
// HEADER — scroll + progress bar
// ------------------------------------------------
const header   = document.getElementById('header');
const progress = document.getElementById('readProgress');

window.addEventListener('scroll', () => {
  if(!header) return;
  header.classList.toggle('scrolled', window.scrollY > 60);
  // Barre de progression
  if(progress) {
    const total = document.body.scrollHeight - window.innerHeight;
    const pct   = total > 0 ? (window.scrollY / total) * 100 : 0;
    progress.style.width = pct + '%';
  }
}, { passive: true });

// ------------------------------------------------
// BURGER MENU
// ------------------------------------------------
const burger = document.getElementById('burger');
const nav    = document.getElementById('nav');
if(burger && nav) {
  burger.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    burger.setAttribute('aria-expanded', open);
    // Animate burger → X
    const spans = burger.querySelectorAll('span');
    if(open) {
      spans[0].style.transform = 'translateY(6.5px) rotate(45deg)';
      spans[1].style.opacity   = '0';
      spans[2].style.transform = 'translateY(-6.5px) rotate(-45deg)';
    } else {
      spans[0].style.transform = '';
      spans[1].style.opacity   = '';
      spans[2].style.transform = '';
    }
  });
}

// ------------------------------------------------
// SCROLL REVEAL — Intersection Observer
// ------------------------------------------------
const revealEls = document.querySelectorAll('.reveal');
const revealObs = new IntersectionObserver((entries) => {
  entries.forEach((e, i) => {
    if(e.isIntersecting) {
      // Délai en cascade
      const delay = parseInt(e.target.dataset.delay || 0);
      setTimeout(() => {
        e.target.classList.add('visible');
      }, delay);
      revealObs.unobserve(e.target);
    }
  });
}, { threshold: 0.08, rootMargin: '0px 0px -60px 0px' });

revealEls.forEach((el, i) => {
  el.dataset.delay = (i % 6) * 80;
  revealObs.observe(el);
});

// ------------------------------------------------
// PARALLAX — hero bg + player
// ------------------------------------------------
const heroBgImg  = document.querySelector('.hero__bg-img');
const heroPlayer = document.querySelector('.hero__player');
const heroGrid   = document.querySelector('.hero__grid');

window.addEventListener('scroll', () => {
  const sy = window.scrollY;
  if(heroBgImg)  heroBgImg.style.transform  = `scale(1.1) translateY(${sy * 0.15}px)`;
  if(heroPlayer) heroPlayer.style.transform = `translateY(${sy * 0.2}px)`;
  if(heroGrid)   heroGrid.style.transform   = `translateY(${sy * 0.05}px)`;
}, { passive: true });

// Parallax sur mousemove dans le hero
const heroSection = document.querySelector('.hero');
if(heroSection) {
  heroSection.addEventListener('mousemove', e => {
    const rect = heroSection.getBoundingClientRect();
    const cx   = (e.clientX - rect.left) / rect.width  - 0.5;
    const cy   = (e.clientY - rect.top)  / rect.height - 0.5;
    if(heroPlayer) {
      heroPlayer.style.transform = `translateX(${cx * 20}px) translateY(${cy * 10}px)`;
    }
    if(heroBgImg) {
      heroBgImg.style.transform = `scale(1.1) translate(${cx * -10}px, ${cy * -5}px)`;
    }
  });
  heroSection.addEventListener('mouseleave', () => {
    if(heroPlayer) heroPlayer.style.transform = '';
    if(heroBgImg)  heroBgImg.style.transform  = '';
  });
}

// ------------------------------------------------
// EFFET GLITCH sur le titre hero
// ------------------------------------------------
const glitchTargets = document.querySelectorAll('.hero__title-l2, .hero__title-l3');
function glitchOnce(el) {
  el.style.textShadow = `${Math.random()*10-5}px 0 #C9A227, ${Math.random()*-10+5}px 0 rgba(255,255,255,0.3)`;
  el.style.transform  = `skewX(${Math.random()*4-2}deg) translateX(${Math.random()*6-3}px)`;
  setTimeout(() => {
    el.style.textShadow = '';
    el.style.transform  = '';
  }, 80);
}
function scheduleGlitch() {
  const delay = 3000 + Math.random() * 5000;
  setTimeout(() => {
    glitchTargets.forEach(el => glitchOnce(el));
    // Double glitch
    setTimeout(() => glitchTargets.forEach(el => glitchOnce(el)), 120);
    scheduleGlitch();
  }, delay);
}
if(glitchTargets.length) scheduleGlitch();

// ------------------------------------------------
// 3D TILT sur les cartes joueurs
// ------------------------------------------------
document.querySelectorAll('.player-card, .player-full').forEach(card => {
  card.addEventListener('mousemove', e => {
    const rect = card.getBoundingClientRect();
    const cx   = (e.clientX - rect.left) / rect.width  - 0.5;
    const cy   = (e.clientY - rect.top)  / rect.height - 0.5;
    card.style.transform = `perspective(800px) rotateY(${cx * 12}deg) rotateX(${cy * -8}deg) scale(1.02)`;
    // Lumière dynamique
    const light = `radial-gradient(circle at ${(cx+0.5)*100}% ${(cy+0.5)*100}%, rgba(201,162,39,0.12) 0%, transparent 60%)`;
    card.style.background = `${light}, var(--dark2, #0e0e0e)`;
  });
  card.addEventListener('mouseleave', () => {
    card.style.transform  = '';
    card.style.background = '';
  });
});

// ------------------------------------------------
// 3D TILT sur les trophées
// ------------------------------------------------
document.querySelectorAll('.trophy-item').forEach(item => {
  item.addEventListener('mousemove', e => {
    const rect = item.getBoundingClientRect();
    const cx   = (e.clientX - rect.left) / rect.width  - 0.5;
    const cy   = (e.clientY - rect.top)  / rect.height - 0.5;
    item.style.transform = `perspective(600px) rotateY(${cx * 8}deg) rotateX(${cy * -6}deg)`;
  });
  item.addEventListener('mouseleave', () => { item.style.transform = ''; });
});

// ------------------------------------------------
// TICKER — duplication pour boucle infinie
// ------------------------------------------------
const tickerTrack = document.querySelector('.ticker__track');
if(tickerTrack) {
  tickerTrack.innerHTML += tickerTrack.innerHTML;
}

// ------------------------------------------------
// COMPTEUR ANIMÉ — chiffres qui défilent
// ------------------------------------------------
function animateCounter(el) {
  const target = parseFloat(el.dataset.target || el.textContent);
  const suffix = el.dataset.suffix || '';
  const prefix = el.dataset.prefix || '';
  const duration = 1600;
  const start    = performance.now();
  function step(now) {
    const p = Math.min((now - start) / duration, 1);
    // Easing out expo
    const eased = p === 1 ? 1 : 1 - Math.pow(2, -10 * p);
    const val   = Math.round(eased * target);
    el.textContent = prefix + val + suffix;
    if(p < 1) requestAnimationFrame(step);
  }
  requestAnimationFrame(step);
}

const counterObs = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if(e.isIntersecting) {
      animateCounter(e.target);
      counterObs.unobserve(e.target);
    }
  });
}, { threshold: 0.5 });

document.querySelectorAll('[data-target]').forEach(el => counterObs.observe(el));

// ------------------------------------------------
// FILTRES JOUEURS (page équipe)
// ------------------------------------------------
document.querySelectorAll('.filter-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const pos = btn.dataset.pos;
    document.querySelectorAll('.player-full').forEach(card => {
      const show = !pos || pos === 'all' || card.dataset.pos === pos;
      card.style.opacity   = '0';
      card.style.transform = 'scale(0.9)';
      setTimeout(() => {
        card.style.display = show ? '' : 'none';
        if(show) {
          setTimeout(() => {
            card.style.opacity   = '1';
            card.style.transform = '';
          }, 20);
        }
      }, 150);
    });
  });
});

// ------------------------------------------------
// FORMULAIRE CONTACT
// ------------------------------------------------
const contactForm = document.getElementById('contactForm');
if(contactForm) {
  contactForm.addEventListener('submit', e => {
    e.preventDefault();
    const btn = contactForm.querySelector('button[type=submit]');
    btn.textContent = 'ENVOI EN COURS...';
    btn.disabled    = true;
    btn.style.opacity = '0.5';
    setTimeout(() => {
      const ok = document.getElementById('formOk');
      if(ok) { ok.style.display = 'block'; }
      contactForm.reset();
      btn.textContent  = 'ENVOYER';
      btn.disabled     = false;
      btn.style.opacity = '1';
      if(ok) setTimeout(() => { ok.style.display = 'none'; }, 5000);
    }, 1200);
  });
}

// ------------------------------------------------
// GALERIE — zoom cinématique au survol
// ------------------------------------------------
document.querySelectorAll('.gallery__item').forEach(item => {
  item.addEventListener('mouseenter', () => {
    document.querySelectorAll('.gallery__item').forEach(other => {
      if(other !== item) other.style.filter = 'brightness(0.5)';
    });
  });
  item.addEventListener('mouseleave', () => {
    document.querySelectorAll('.gallery__item').forEach(other => {
      other.style.filter = '';
    });
  });
});

// ------------------------------------------------
// MATCHS — effet de lumière qui suit la souris
// ------------------------------------------------
document.querySelectorAll('.match-row').forEach(row => {
  row.addEventListener('mousemove', e => {
    const rect = row.getBoundingClientRect();
    const x    = ((e.clientX - rect.left) / rect.width) * 100;
    const y    = ((e.clientY - rect.top)  / rect.height) * 100;
    row.style.background = `radial-gradient(circle at ${x}% ${y}%, rgba(201,162,39,0.06) 0%, transparent 60%)`;
  });
  row.addEventListener('mouseleave', () => { row.style.background = ''; });
});

// ------------------------------------------------
// TEXTE SPLIT ANIMATION — lettres une par une
// ------------------------------------------------
function splitText(selector) {
  document.querySelectorAll(selector).forEach(el => {
    const text = el.textContent;
    el.innerHTML = text.split('').map((ch, i) =>
      `<span style="display:inline-block;transition:transform 0.3s ${i*0.02}s,color 0.3s ${i*0.02}s">${ch === ' ' ? '&nbsp;' : ch}</span>`
    ).join('');
    el.addEventListener('mouseenter', () => {
      el.querySelectorAll('span').forEach((s, i) => {
        s.style.transform = `translateY(-4px)`;
        s.style.color     = '#C9A227';
      });
    });
    el.addEventListener('mouseleave', () => {
      el.querySelectorAll('span').forEach(s => {
        s.style.transform = '';
        s.style.color     = '';
      });
    });
  });
}
splitText('.header__logo-main');

// ------------------------------------------------
// PARTICLES HERO (petites étincelles or)
// ------------------------------------------------
(function createParticles() {
  const hero = document.querySelector('.hero');
  if(!hero) return;
  for(let i = 0; i < 30; i++) {
    const p = document.createElement('div');
    const size = Math.random() * 3 + 1;
    Object.assign(p.style, {
      position:        'absolute',
      left:            Math.random() * 100 + '%',
      top:             Math.random() * 100 + '%',
      width:           size + 'px',
      height:          size + 'px',
      borderRadius:    '50%',
      background:      i % 3 === 0 ? '#C9A227' : 'rgba(255,255,255,0.4)',
      opacity:         '0',
      pointerEvents:   'none',
      zIndex:          '4',
      animation:       `particleFly ${4 + Math.random()*6}s ease-in-out ${Math.random()*8}s infinite`,
    });
    hero.appendChild(p);
  }
  const style = document.createElement('style');
  style.textContent = `
    @keyframes particleFly {
      0%   { opacity:0; transform:translateY(0) scale(0); }
      20%  { opacity:0.8; transform:translateY(-20px) scale(1); }
      80%  { opacity:0.3; transform:translateY(-80px) scale(0.5); }
      100% { opacity:0; transform:translateY(-120px) scale(0); }
    }
  `;
  document.head.appendChild(style);
})();

// ------------------------------------------------
// SMOOTH ANCHOR SCROLL
// ------------------------------------------------
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const target = document.querySelector(a.getAttribute('href'));
    if(target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
});

})();
