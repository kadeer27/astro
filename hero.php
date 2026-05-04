<?php
/**
 * HERO SECTION — Enhanced Premium Animated Carousel
 * Transitions: Wipe | Zoom-Fade | Diagonal Slice
 * Features: Particle burst, Ken Burns, Progress bar, Swipe, Auto-pause on hover
 */
?>
<section id="pm-hero" aria-label="Hero image carousel">
  <div class="pm-hero__viewport" aria-live="polite">

    <!-- SLIDE 1 — Wipe transition -->
    <article class="pm-hero__slide pm-hero__slide--active" data-tx="wipe">
      <img
        src="images/hero1.jpeg"
        alt="Astrology hero banner 1"
        loading="eager"
        fetchpriority="high"
        decoding="async"
        width="1920"
        height="1080">
      <div class="pm-hero__fx-flash"></div>
    </article>

    <!-- SLIDE 2 — Zoom-fade transition -->
    <article class="pm-hero__slide" data-tx="zoom">
      <img
        src="images/hero2.jpeg"
        alt="Astrology hero banner 2"
        loading="lazy"
        fetchpriority="low"
        decoding="async"
        width="1920"
        height="1080">
      <div class="pm-hero__fx-flash"></div>
    </article>

    <!-- SLIDE 3 — Diagonal slice transition -->
    <article class="pm-hero__slide" data-tx="slice">
      <img
        src="images/hero3.jpeg"
        alt="Astrology hero banner 3"
        loading="lazy"
        fetchpriority="low"
        decoding="async"
        width="1920"
        height="1080">
      <div class="pm-hero__fx-flash"></div>
    </article>

    <!-- Particle burst canvas -->
    <canvas id="pm-hero-particles"></canvas>

    <!-- Slide counter -->

    <!-- Nav buttons -->
    <button class="pm-hero__btn pm-hero__btn--prev" type="button" aria-label="Previous slide">
      <span aria-hidden="true">&#10094;</span>
    </button>
    <button class="pm-hero__btn pm-hero__btn--next" type="button" aria-label="Next slide">
      <span aria-hidden="true">&#10095;</span>
    </button>

    <!-- Dots -->
    <div class="pm-hero__dots" aria-label="Carousel pagination"></div>

    <!-- Progress bar -->
    <div class="pm-hero__progress"></div>

  </div>
</section>

<style>
/* ─── VARIABLES ─────────────────────────────────────────────── */
section#pm-hero {
  --pm-accent:   #ff8f1f;
  --pm-accent2:  #ffb347;
  --pm-dark:     #050d1a;
  --pm-border:   rgba(255, 143, 31, .35);
  width: 100%;
  margin-top: -145px;
  position: relative;
  z-index: 0;
  background: var(--pm-dark);
  isolation: isolate;
}

/* ─── VIEWPORT ───────────────────────────────────────────────── */
section#pm-hero .pm-hero__viewport {
  position: relative;
  width: 100%;
  height: 100vh;
  min-height: 600px;
  overflow: hidden;
  background: var(--pm-dark);
  contain: layout paint size;
}

/* ─── SLIDES ─────────────────────────────────────────────────── */
section#pm-hero .pm-hero__slide {
  position: absolute;
  inset: 0;
  opacity: 0;
  pointer-events: none;
  z-index: 0;
  background: var(--pm-dark);
}

section#pm-hero .pm-hero__slide--active {
  opacity: 1;
  pointer-events: auto;
  z-index: 1;
}

/* ─── IMAGES — no bottom gap ─────────────────────────────────── */
section#pm-hero .pm-hero__slide img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  object-position: center center;
  background: var(--pm-dark);
  display: block;          /* kills inline baseline gap */
  vertical-align: bottom;  /* belt & suspenders */
  user-select: none;
  -webkit-user-drag: none;
  will-change: transform;
  transition: transform 8000ms linear;
}

/* Ken Burns: grow while active */
section#pm-hero .pm-hero__slide--active img {
  transform: scale(1.04);
}
section#pm-hero .pm-hero__slide:not(.pm-hero__slide--active) img {
  transform: scale(1);
}

/* ─── DUAL GRADIENT OVERLAY ──────────────────────────────────── */
section#pm-hero .pm-hero__slide::after {
  content: "";
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 2;
  background:
    linear-gradient(to right,
      rgba(5,13,26,.75) 0%,
      rgba(5,13,26,.08) 40%,
      rgba(5,13,26,.08) 60%,
      rgba(5,13,26,.65) 100%),
    linear-gradient(to bottom,
      rgba(5,13,26,.50) 0%,
      transparent 20%,
      transparent 78%,
      rgba(5,13,26,.95) 100%);
}

/* ─── FLASH LAYER ────────────────────────────────────────────── */
section#pm-hero .pm-hero__fx-flash {
  position: absolute;
  inset: 0;
  z-index: 3;
  pointer-events: none;
  opacity: 0;
  background: radial-gradient(circle at center, rgba(255,143,31,.22) 0%, transparent 70%);
  transition: opacity 400ms;
}

/* ─── PARTICLE CANVAS ────────────────────────────────────────── */
#pm-hero-particles {
  position: absolute;
  inset: 0;
  z-index: 4;
  pointer-events: none;
  width: 100%;
  height: 100%;
}

/* ─── SLIDE COUNTER ──────────────────────────────────────────── */
section#pm-hero .pm-hero__count {
  position: absolute;
  top: 20px;
  right: 24px;
  z-index: 10;
  font-size: 13px;
  color: rgba(255,255,255,.45);
  letter-spacing: .1em;
  font-family: monospace;
}
section#pm-hero .pm-hero__count span {
  color: var(--pm-accent);
  font-weight: bold;
}

/* ─── NAV BUTTONS ────────────────────────────────────────────── */
section#pm-hero .pm-hero__btn {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  width: 52px;
  height: 52px;
  border-radius: 50%;
  border: 1px solid var(--pm-border);
  background: rgba(255, 143, 31, .12);
  color: #fff;
  font-size: 18px;
  cursor: pointer;
  z-index: 10;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background 200ms, border-color 200ms, transform 200ms;
  backdrop-filter: blur(6px);
  -webkit-backdrop-filter: blur(6px);
}
section#pm-hero .pm-hero__btn:hover {
  background: rgba(255, 143, 31, .32);
  border-color: rgba(255, 143, 31, .8);
  transform: translateY(-50%) scale(1.08);
}
section#pm-hero .pm-hero__btn--prev { left: 20px; }
section#pm-hero .pm-hero__btn--next { right: 20px; }

/* ─── DOTS ───────────────────────────────────────────────────── */
section#pm-hero .pm-hero__dots {
  position: absolute;
  bottom: 18px;
  left: 50%;
  transform: translateX(-50%);
  display: flex;
  gap: 10px;
  z-index: 10;
}
section#pm-hero .pm-hero__dots button {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  border: 1.5px solid rgba(255,255,255,.45);
  background: transparent;
  cursor: pointer;
  transition: all 280ms ease;
  padding: 0;
}
section#pm-hero .pm-hero__dots button.active {
  background: var(--pm-accent);
  border-color: var(--pm-accent);
  transform: scale(1.3);
  box-shadow: 0 0 8px rgba(255,143,31,.7);
}

/* ─── PROGRESS BAR ───────────────────────────────────────────── */
section#pm-hero .pm-hero__progress {
  position: absolute;
  bottom: 0;
  left: 0;
  height: 3px;
  width: 0%;
  background: linear-gradient(to right, var(--pm-accent), var(--pm-accent2));
  z-index: 10;
  box-shadow: 0 0 8px rgba(255,143,31,.6);
}

/* ─── TRANSITION ANIMATIONS ──────────────────────────────────── */

/* Wipe from left */
.pm-tx-wipe-in  { animation: pmWipeIn  700ms cubic-bezier(.77,0,.18,1) both; }
.pm-tx-wipe-out { animation: pmWipeOut 700ms cubic-bezier(.77,0,.18,1) both; }
@keyframes pmWipeIn  { from { clip-path: inset(0 100% 0 0); } to { clip-path: inset(0 0% 0 0); } }
@keyframes pmWipeOut { from { clip-path: inset(0 0% 0 0); }  to { clip-path: inset(0 0 0 100%); } }

/* Zoom fade */
.pm-tx-zoom-in  { animation: pmZoomIn  750ms cubic-bezier(.22,1,.36,1) both; }
.pm-tx-zoom-out { animation: pmZoomOut 600ms ease-in both; }
@keyframes pmZoomIn  { from { opacity:0; transform:scale(1.12); } to { opacity:1; transform:scale(1); } }
@keyframes pmZoomOut { from { opacity:1; transform:scale(1);    } to { opacity:0; transform:scale(.92); } }

/* Diagonal slice */
.pm-tx-slice-in  { animation: pmSliceIn  750ms cubic-bezier(.4,0,.2,1) both; }
.pm-tx-slice-out { animation: pmSliceOut 600ms cubic-bezier(.4,0,1,1) both; }
@keyframes pmSliceIn  { from { clip-path: polygon(0 0,0 0,0 100%,0 100%); } to { clip-path: polygon(0 0,100% 0,100% 100%,0 100%); } }
@keyframes pmSliceOut { from { clip-path: polygon(0 0,100% 0,100% 100%,0 100%); } to { clip-path: polygon(100% 0,100% 0,100% 100%,100% 100%); } }

/* ─── MOBILE ─────────────────────────────────────────────────── */
@media (max-width: 768px) {
  section#pm-hero {
    margin-top: -70px;
  }
  section#pm-hero .pm-hero__viewport {
    height: auto;
    min-height: unset;
    aspect-ratio: 16 / 9;   /* no empty space below */
  }
  section#pm-hero .pm-hero__slide img {
    object-fit: contain;
  }
  section#pm-hero .pm-hero__btn {
    display: none !important;
  }
}
</style>

<script>
(() => {
  const root   = document.getElementById('pm-hero');
  if (!root) return;

  const slides  = Array.from(root.querySelectorAll('.pm-hero__slide'));
  const dotsWrap = root.querySelector('.pm-hero__dots');
  const progress = root.querySelector('.pm-hero__progress');
  const counter  = root.querySelector('.pm-hero__count span');
  const canvas   = document.getElementById('pm-hero-particles');
  const ctx      = canvas.getContext('2d');

  const SLIDE_DUR = 5000;   // ms between auto-advances
  const TX_DUR    = 750;    // ms transition duration (match CSS @keyframes)

  let current     = 0;
  let autoTimer   = null;
  let isAnimating = false;
  let particles   = [];
  let particleRaf = null;
  const total = slides.length;

  /* ── DOTS ── */
  const dots = slides.map((_, i) => {
    const b = document.createElement('button');
    b.className = i === 0 ? 'active' : '';
    b.setAttribute('aria-label', `Go to slide ${i + 1}`);
    b.onclick = () => goTo(i);
    dotsWrap.appendChild(b);
    return b;
  });

  /* ── CANVAS RESIZE ── */
  function resizeCanvas() {
    canvas.width  = root.offsetWidth;
    canvas.height = root.offsetHeight;
  }
  resizeCanvas();
  window.addEventListener('resize', resizeCanvas);

  /* ── PARTICLES ── */
  function spawnBurst() {
    const cx = canvas.width  / 2;
    const cy = canvas.height / 2;
    for (let i = 0; i < 30; i++) {
      const angle = (Math.PI * 2 * i / 30) + Math.random() * 0.3;
      const speed = 1.5 + Math.random() * 3.5;
      particles.push({
        x: cx, y: cy,
        vx: Math.cos(angle) * speed,
        vy: Math.sin(angle) * speed,
        life: 1,
        decay: 0.018 + Math.random() * 0.022,
        size: 1.5 + Math.random() * 3,
        hue: 20 + Math.random() * 30
      });
    }
    if (!particleRaf) runParticles();
  }

  function runParticles() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    particles = particles.filter(p => p.life > 0);
    if (!particles.length) { particleRaf = null; return; }
    particles.forEach(p => {
      p.x  += p.vx;
      p.y  += p.vy;
      p.vy += 0.06;
      p.vx *= 0.97;
      p.life -= p.decay;
      ctx.beginPath();
      ctx.arc(p.x, p.y, Math.max(0, p.size * p.life), 0, Math.PI * 2);
      ctx.fillStyle = `hsla(${p.hue},100%,65%,${p.life})`;
      ctx.fill();
    });
    particleRaf = requestAnimationFrame(runParticles);
  }

  /* ── PROGRESS BAR ── */
  function startProgress() {
    progress.style.transition = 'none';
    progress.style.width = '0%';
    void progress.offsetWidth; // reflow
    progress.style.transition = `width ${SLIDE_DUR}ms linear`;
    progress.style.width = '100%';
  }
  function resetProgress() {
    progress.style.transition = 'none';
    progress.style.width = '0%';
  }

  /* ── UI UPDATE ── */
  function updateUI(idx) {
    dots.forEach((d, i) => d.className = i === idx ? 'active' : '');
    if (counter) counter.textContent = String(idx + 1).padStart(2, '0');
  }

  /* ── GO TO SLIDE ── */
  function goTo(next) {
    if (isAnimating || next === current) return;
    isAnimating = true;
    clearTimeout(autoTimer);
    resetProgress();

    const outEl = slides[current];
    const inEl  = slides[next];
    const txType = inEl.dataset.tx || 'zoom';

    /* clear stale animation classes from all slides */
    slides.forEach(s => s.classList.remove(
      'pm-tx-wipe-in','pm-tx-wipe-out',
      'pm-tx-zoom-in','pm-tx-zoom-out',
      'pm-tx-slice-in','pm-tx-slice-out'
    ));

    /* flash the outgoing slide */
    const flash = outEl.querySelector('.pm-hero__fx-flash');
    if (flash) {
      flash.style.opacity = '1';
      setTimeout(() => { flash.style.opacity = '0'; }, 220);
    }

    /* layer incoming on top */
    inEl.classList.add('pm-hero__slide--active');
    inEl.style.zIndex  = '2';
    outEl.style.zIndex = '1';

    /* apply transition pair */
    if (txType === 'wipe') {
      inEl.classList.add('pm-tx-wipe-in');
      outEl.classList.add('pm-tx-wipe-out');
    } else if (txType === 'zoom') {
      inEl.classList.add('pm-tx-zoom-in');
      outEl.classList.add('pm-tx-zoom-out');
    } else if (txType === 'slice') {
      inEl.classList.add('pm-tx-slice-in');
      outEl.classList.add('pm-tx-slice-out');
    }

    /* particle burst at center */
    spawnBurst();

    /* cleanup after transition */
    setTimeout(() => {
      outEl.classList.remove('pm-hero__slide--active');
      outEl.style.zIndex = '';
      inEl.style.zIndex  = '';
      ['wipe','zoom','slice'].forEach(t => {
        outEl.classList.remove(`pm-tx-${t}-in`, `pm-tx-${t}-out`);
        inEl.classList.remove(`pm-tx-${t}-in`, `pm-tx-${t}-out`);
      });
      current     = next;
      isAnimating = false;
      updateUI(current);
      startAutoPlay();
      startProgress();
    }, TX_DUR);
  }

  /* ── AUTO-PLAY ── */
  function startAutoPlay() {
    clearTimeout(autoTimer);
    autoTimer = setTimeout(() => goTo((current + 1) % total), SLIDE_DUR);
  }

  /* ── NAV BUTTONS ── */
  root.querySelector('.pm-hero__btn--prev').onclick = () => goTo((current - 1 + total) % total);
  root.querySelector('.pm-hero__btn--next').onclick = () => goTo((current + 1) % total);

  /* ── SWIPE SUPPORT ── */
  let touchStartX = null;
  const vp = root.querySelector('.pm-hero__viewport');
  vp.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
  vp.addEventListener('touchend', e => {
    if (touchStartX === null) return;
    const dx = e.changedTouches[0].clientX - touchStartX;
    if (Math.abs(dx) > 40) {
      dx < 0
        ? goTo((current + 1) % total)
        : goTo((current - 1 + total) % total);
    }
    touchStartX = null;
  }, { passive: true });

  /* ── PAUSE ON HOVER ── */
  vp.addEventListener('mouseenter', () => { clearTimeout(autoTimer); resetProgress(); });
  vp.addEventListener('mouseleave', () => { startAutoPlay(); startProgress(); });

  /* ── INIT ── */
  updateUI(0);
  startAutoPlay();
  startProgress();
})();
</script>