/* ============================================================
   AK SERVICES SECTION — services-card.js  v5
   Safe scroll reveal:
   - Elements are VISIBLE by default (no CSS opacity:0)
   - JS adds .ak-sc-hidden ONLY if IntersectionObserver works
   - Then observer removes it by adding .ak-sc-visible
   - If JS fails for any reason → everything stays visible
============================================================ */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', init);

    function init() {
        var section = document.querySelector('.ak-services-section');
        if (!section) return;

        var heading = section.querySelector('.akf-heading');
        var cards   = section.querySelectorAll('.ak-service-card');
        if (!cards.length) return;

        var isTouchDevice = ('ontouchstart' in window) || (navigator.maxTouchPoints > 0);

        /* ── Safe scroll reveal ──────────────────────────── */
        if ('IntersectionObserver' in window) {

            /* Step 1: hide elements NOW (before paint if possible) */
            if (heading) heading.classList.add('ak-sc-hidden');
            cards.forEach(function(c) { c.classList.add('ak-sc-hidden'); });

            /* Step 2: observe and reveal on scroll */
            var obs = new IntersectionObserver(function(entries) {
                entries.forEach(function(e) {
                    if (e.isIntersecting) {
                        e.target.classList.add('ak-sc-visible');
                        obs.unobserve(e.target);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -40px 0px'
            });

            if (heading) obs.observe(heading);
            cards.forEach(function(c) { obs.observe(c); });

            /* Safety net: if anything still hidden after 3s, force show */
            setTimeout(function() {
                if (heading) {
                    heading.classList.add('ak-sc-visible');
                }
                cards.forEach(function(c) { c.classList.add('ak-sc-visible'); });
            }, 3000);
        }
        /* If no IntersectionObserver → elements stay visible, no animation */

        /* ── Cursor glow (desktop only) ──────────────────── */
        if (!isTouchDevice) {
            cards.forEach(function(card) {
                card.addEventListener('mousemove', function(e) {
                    var r = card.getBoundingClientRect();
                    card.style.setProperty('--ak-gx', ((e.clientX - r.left) / r.width  * 100).toFixed(1) + '%');
                    card.style.setProperty('--ak-gy', ((e.clientY - r.top)  / r.height * 100).toFixed(1) + '%');
                }, { passive: true });
            });
        }

        /* ── Mobile touch ────────────────────────────────── */
        if (isTouchDevice) {
            cards.forEach(function(card) {
                card.addEventListener('touchstart', function(e) {
                    if (card.classList.contains('ak-sc-touch')) return;
                    e.preventDefault();
                    cards.forEach(function(c) { c.classList.remove('ak-sc-touch'); });
                    card.classList.add('ak-sc-touch');
                }, { passive: false });
            });

            document.addEventListener('touchstart', function(e) {
                var inside = false;
                cards.forEach(function(c) { if (c.contains(e.target)) inside = true; });
                if (!inside) cards.forEach(function(c) { c.classList.remove('ak-sc-touch'); });
            }, { passive: true });
        }
    }

}());