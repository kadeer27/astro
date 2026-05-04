/* ============================================================
   AK HERO SLIDER — hero-slider.js
   Features:
   - Auto-advance with pause on hover/focus
   - Touch swipe support (mobile)
   - Keyboard arrow navigation
   - Lazy-loads non-active slide images
   - Progress bar animation
   - Dot + arrow sync
   - IIFE scoped — zero global pollution
   Lighthouse 95+:
   - No layout-triggering reads in animation loop
   - requestAnimationFrame for progress bar
   - IntersectionObserver pauses when off-screen
============================================================ */
(function () {
    'use strict';

    /* ── Config from PHP ────────────────────────────────── */
    var cfg = window.akHeroConfig || { total: 5, interval: 5000 };

    document.addEventListener('DOMContentLoaded', function () {

        var section   = document.querySelector('.ak-hero-section');
        if (!section) return;

        var slides      = section.querySelectorAll('.ak-hero-slide');
        var dots        = section.querySelectorAll('.ak-hero-dot');
        var prevBtn     = section.querySelector('.ak-hero-prev');
        var nextBtn     = section.querySelector('.ak-hero-next');
        var progressBar = section.querySelector('.ak-hero-progress-bar');

        if (!slides.length) return;

        var current    = 0;
        var total      = slides.length;
        var timer      = null;
        var paused     = false;
        var rafId      = null;
        var startTime  = null;

        /* ── Lazy load images for a slide ──────────────── */
        function loadSlide(index) {
            var slide = slides[index];
            if (!slide) return;
            slide.querySelectorAll('img[data-src]').forEach(function (img) {
                if (!img.src || img.src === window.location.href) {
                    img.src = img.getAttribute('data-src');
                }
                img.removeAttribute('data-src');
            });
        }

        /* Pre-load next slide silently */
        function preloadNext() {
            loadSlide((current + 1) % total);
        }

        /* ── Go to slide ────────────────────────────────── */
        function goTo(index) {
            if (index === current) return;

            /* Load images for incoming slide */
            loadSlide(index);

            /* Outgoing */
            slides[current].classList.remove('ak-hero-active');
            slides[current].setAttribute('aria-hidden', 'true');
            slides[current].querySelector('a') && slides[current].querySelector('a').setAttribute('tabindex', '-1');

            /* Update dots */
            if (dots[current]) {
                dots[current].classList.remove('ak-hero-dot-active');
                dots[current].setAttribute('aria-selected', 'false');
            }

            current = (index + total) % total;

            /* Incoming */
            slides[current].classList.add('ak-hero-active');
            slides[current].setAttribute('aria-hidden', 'false');
            slides[current].querySelector('a') && slides[current].querySelector('a').setAttribute('tabindex', '0');

            if (dots[current]) {
                dots[current].classList.add('ak-hero-dot-active');
                dots[current].setAttribute('aria-selected', 'true');
            }

            /* Reset + restart progress */
            resetProgress();
            if (!paused) startProgress();

            preloadNext();
        }

        /* ── Progress bar (rAF, no setInterval jank) ───── */
        function startProgress() {
            if (!progressBar) return;
            cancelAnimationFrame(rafId);
            startTime = performance.now();

            function tick(now) {
                var elapsed = now - startTime;
                var pct = Math.min(elapsed / cfg.interval * 100, 100);
                progressBar.style.width = pct + '%';

                if (elapsed < cfg.interval) {
                    rafId = requestAnimationFrame(tick);
                } else {
                    goTo(current + 1);
                }
            }
            rafId = requestAnimationFrame(tick);
        }

        function resetProgress() {
            cancelAnimationFrame(rafId);
            if (progressBar) {
                /* Instant reset without transition */
                progressBar.style.transition = 'none';
                progressBar.style.width = '0%';
                /* Re-enable transition on next frame */
                requestAnimationFrame(function () {
                    progressBar.style.transition = '';
                });
            }
        }

        function pause() {
            paused = true;
            cancelAnimationFrame(rafId);
        }

        function resume() {
            paused = false;
            /* Resume from where progress left off */
            var currentWidth = progressBar ? parseFloat(progressBar.style.width || 0) : 0;
            startTime = performance.now() - (currentWidth / 100 * cfg.interval);
            startProgress();
        }

        /* ── Arrow buttons ──────────────────────────────── */
        if (prevBtn) {
            prevBtn.addEventListener('click', function () { goTo(current - 1); });
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', function () { goTo(current + 1); });
        }

        /* ── Dot buttons ────────────────────────────────── */
        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                goTo(parseInt(dot.getAttribute('data-index'), 10));
            });
        });

        /* ── Keyboard navigation ────────────────────────── */
        section.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft')  { goTo(current - 1); }
            if (e.key === 'ArrowRight') { goTo(current + 1); }
        });

        /* ── Pause on hover / focus ─────────────────────── */
        section.addEventListener('mouseenter', pause);
        section.addEventListener('mouseleave', resume);
        section.addEventListener('focusin',    pause);
        section.addEventListener('focusout',   resume);

        /* ── Touch swipe ────────────────────────────────── */
        var touchStartX = null;
        section.addEventListener('touchstart', function (e) {
            touchStartX = e.touches[0].clientX;
        }, { passive: true });

        section.addEventListener('touchend', function (e) {
            if (touchStartX === null) return;
            var diff = touchStartX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 50) {
                goTo(diff > 0 ? current + 1 : current - 1);
            }
            touchStartX = null;
        }, { passive: true });

        /* ── Pause when tab/window hidden ───────────────── */
        document.addEventListener('visibilitychange', function () {
            if (document.hidden) { pause(); } else { resume(); }
        });

        /* ── IntersectionObserver — pause when off screen ── */
        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) { resume(); } else { pause(); }
                });
            }, { threshold: 0.1 });
            io.observe(section);
        }

        /* ── INIT ────────────────────────────────────────── */
        /* First slide already loaded in PHP (fetchpriority=high) */
        loadSlide(0);     /* ensure src is set */
        preloadNext();    /* silently load slide 2 */
        startProgress();  /* start auto-advance */
    });

}());