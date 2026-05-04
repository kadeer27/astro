/* about-astrologer.js — Enhanced with starfield, scroll reveals, live counter, countdown */

document.addEventListener("DOMContentLoaded", function () {

    /* ══════════════════════════════════════════
       STARFIELD CANVAS
    ══════════════════════════════════════════ */
    const canvas = document.getElementById('ak-stars');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        let W, H, stars = [];

        function resize() {
            const rect = canvas.parentElement.getBoundingClientRect();
W = canvas.width  = rect.width;
H = canvas.height = rect.height;
        }

        function makeStars(n) {
            stars = [];
            for (let i = 0; i < n; i++) {
                stars.push({
                    x:     Math.random() * W,
                    y:     Math.random() * H,
                    r:     Math.random() * 1.4 + 0.2,
                    alpha: Math.random() * 0.6 + 0.1,
                    da:    (Math.random() * 0.004 + 0.001) * (Math.random() < .5 ? 1 : -1),
                    dx:    (Math.random() - .5) * 0.08,
                    dy:    (Math.random() - .5) * 0.08,
                });
            }
        }

        function drawStars() {
            ctx.clearRect(0, 0, W, H);
            stars.forEach(s => {
                s.alpha += s.da;
                if (s.alpha <= 0.05 || s.alpha >= 0.85) s.da *= -1;
                s.x = (s.x + s.dx + W) % W;
                s.y = (s.y + s.dy + H) % H;
                ctx.beginPath();
                ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(255,230,180,${s.alpha})`;
                ctx.fill();
            });
            requestAnimationFrame(drawStars);
        }

        resize();
        makeStars(180);
        drawStars();

        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => { resize(); makeStars(180); }, 200);
        });
    }

    /* ══════════════════════════════════════════
       SCROLL REVEAL
    ══════════════════════════════════════════ */
    const reveals = document.querySelectorAll('.ak-reveal');

    const revealObs = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = parseInt(entry.target.dataset.delay || 0, 10);
                setTimeout(() => {
                    entry.target.classList.add('ak-visible');
                }, delay);
                revealObs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    reveals.forEach(el => revealObs.observe(el));

    /* ══════════════════════════════════════════
       LIVE VIEWER COUNT
    ══════════════════════════════════════════ */
    const userEl = document.getElementById('ak-users');
    if (userEl) {
        let current = 128;
        function updateViewers() {
            const delta = Math.floor(Math.random() * 7) - 3;
            current = Math.max(110, Math.min(160, current + delta));
            userEl.textContent = current;
        }
        setInterval(updateViewers, 4500);
    }

    /* ══════════════════════════════════════════
       COUNTDOWN TIMER
    ══════════════════════════════════════════ */
    const countEl = document.getElementById('ak-countdown');
    if (countEl) {
        let secs = 5 * 60;
        function tick() {
            secs--;
            if (secs < 0) secs = 5 * 60;
            const m = String(Math.floor(secs / 60)).padStart(2, '0');
            const s = String(secs % 60).padStart(2, '0');
            countEl.textContent = `${m}:${s}`;
            if (secs <= 30) countEl.style.color = '#ff4444';
            else            countEl.style.color = '';
        }
        setInterval(tick, 1000);
    }

    /* ══════════════════════════════════════════
       SERVICE ITEM STAGGER ON SCROLL
    ══════════════════════════════════════════ */
    const items = document.querySelectorAll('.ak-service-item');
    items.forEach((item, i) => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px)';
        item.style.transition = `opacity .5s ease ${i * 80}ms, transform .5s ease ${i * 80}ms`;
    });

    const itemObs = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                items.forEach(item => {
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                });
                itemObs.disconnect();
            }
        });
    }, { threshold: 0.2 });

    if (items.length) itemObs.observe(items[0]);

    /* ══════════════════════════════════════════
       TRUST LIST HOVER STAGGER
    ══════════════════════════════════════════ */
    const trustItems = document.querySelectorAll('.ak-trust-list li');
    trustItems.forEach((li, i) => {
        li.style.opacity = '0';
        li.style.transform = 'translateX(-20px)';
        li.style.transition = `opacity .5s ease ${i * 100}ms, transform .5s ease ${i * 100}ms, color .25s, transform .25s`;
    });

    const trustObs = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                trustItems.forEach(li => {
                    li.style.opacity = '1';
                    li.style.transform = 'translateX(0)';
                });
                trustObs.disconnect();
            }
        });
    }, { threshold: 0.15 });

    if (trustItems.length) trustObs.observe(trustItems[0]);

    /* ══════════════════════════════════════════
       CAROUSEL (if present on page)
    ══════════════════════════════════════════ */
    const track = document.getElementById('atkTrack');
    if (track) {
        const leftBtn  = document.querySelector('.atk-left');
        const rightBtn = document.querySelector('.atk-right');
        if (!leftBtn || !rightBtn) return;

        let cards = Array.from(document.querySelectorAll('.atk-card'));
        let index = 0;
        const totalCards = cards.length;

        cards.forEach(card => track.appendChild(card.cloneNode(true)));

        function getCardWidth() {
            return cards[0].offsetWidth + 40;
        }

        function updateSlide(animate) {
            track.style.transition = animate ? 'transform 0.6s ease' : 'none';
            track.style.transform  = `translateX(-${index * getCardWidth()}px)`;
        }

        function nextSlide() {
            index++;
            if (index >= totalCards) {
                index = 0;
                track.style.transition = 'none';
                updateSlide(false);
                setTimeout(() => updateSlide(true), 50);
            } else {
                updateSlide(true);
            }
        }

        function prevSlide() {
            index--;
            if (index < 0) {
                index = totalCards - 1;
                track.style.transition = 'none';
                updateSlide(false);
                setTimeout(() => updateSlide(true), 50);
            } else {
                updateSlide(true);
            }
        }

        rightBtn.addEventListener('click', nextSlide);
        leftBtn.addEventListener('click', prevSlide);

        let auto = setInterval(nextSlide, 3000);
        track.addEventListener('mouseenter', () => clearInterval(auto));
        track.addEventListener('mouseleave', () => { auto = setInterval(nextSlide, 3000); });
    }

});