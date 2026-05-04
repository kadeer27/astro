<?php
/* ============================================================
   5 GENERATIONS OF ASTROLOGY — generations.php
   Scoped prefix: ak-gen-
   Enhanced: No void space, rich layout, particles, timeline
   connector line, glowing orbs, scroll reveal, hover fx
============================================================ */
$generations = [
    ["img" => "images/gen1.jpeg", "title" => "1st Generation", "year" => "1890s", "desc" => "The founding sage who first decoded the celestial patterns and established the family's sacred lineage of cosmic wisdom."],
    ["img" => "images/gen2.jpeg", "title" => "2nd Generation", "year" => "1920s", "desc" => "Expanded the teachings across regions, bringing astrological counsel to thousands of seekers in their time of need."],
    ["img" => "images/gen3.jpeg", "title" => "3rd Generation", "year" => "1955s", "desc" => "Bridged ancient Vedic methods with new astronomical discoveries, deepening the depth and precision of readings."],
    ["img" => "images/gen4.jpeg", "title" => "4th Generation", "year" => "1985s", "desc" => "Pioneered outreach across India, bringing generational wisdom to urban communities and a new global audience."],
];
?>

<section class="ak-gen-section">

    <!-- Background elements -->
    <div class="ak-gen-bg-orb ak-gen-bg-orb--1" aria-hidden="true"></div>
    <div class="ak-gen-bg-orb ak-gen-bg-orb--2" aria-hidden="true"></div>
    <div class="ak-gen-bg-orb ak-gen-bg-orb--3" aria-hidden="true"></div>
    <canvas class="ak-gen-canvas" aria-hidden="true"></canvas>

    <!-- ── SECTION HEADER ── -->
    <div class="ak-gen-header">
        <span class="ak-gen-eyebrow">A Sacred Legacy</span>
        <h2 class="ak-gen-title">Our 5 Generations of Astrology</h2>
        <p class="ak-gen-lead">
            Five generations of divine wisdom, passed from master to student within one blessed family —
            each era deepening the cosmic connection that guides thousands toward clarity today.
        </p>
        <div class="ak-gen-divider" aria-hidden="true">
            <span></span><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#e85d04" stroke-width="1.6"><path d="M12 2l2.4 7.4H22l-6.2 4.5 2.4 7.4L12 17l-6.2 4.3 2.4-7.4L2 9.4h7.6z"/></svg><span></span>
        </div>
    </div>

    <!-- ── CURRENT GENERATION (5th) HERO BLOCK ── -->
    <div class="ak-gen-hero">

        <div class="ak-gen-hero-img-wrap">
            <!-- Decorative rings -->
            <div class="ak-gen-ring ak-gen-ring--1" aria-hidden="true"></div>
            <div class="ak-gen-ring ak-gen-ring--2" aria-hidden="true"></div>
            <div class="ak-gen-ring ak-gen-ring--3" aria-hidden="true"></div>
            <!-- Zodiac wheel -->
            <div class="ak-gen-zodiac-wrap" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" width="200" height="200">
                    <circle cx="100" cy="100" r="96" fill="none" stroke="#e85d04" stroke-width="0.8" opacity="0.4"/>
                    <circle cx="100" cy="100" r="78" fill="none" stroke="#e85d04" stroke-width="0.6" opacity="0.3"/>
                    <circle cx="100" cy="100" r="58" fill="none" stroke="#e85d04" stroke-width="0.5" opacity="0.25"/>
                    <g stroke="#e85d04" stroke-width="0.5" opacity="0.3">
                        <line x1="100" y1="4" x2="100" y2="196"/>
                        <line x1="4" y1="100" x2="196" y2="100"/>
                        <line x1="28" y1="28" x2="172" y2="172"/>
                        <line x1="172" y1="28" x2="28" y2="172"/>
                    </g>
                    <g fill="#e85d04" font-family="Georgia,serif" font-size="11" text-anchor="middle" opacity="0.5">
                        <text x="100" y="14">♈</text><text x="148" y="27">♉</text>
                        <text x="182" y="60">♊</text><text x="194" y="103">♋</text>
                        <text x="182" y="146">♌</text><text x="148" y="178">♍</text>
                        <text x="100" y="192">♎</text><text x="52" y="178">♏</text>
                        <text x="18" y="146">♐</text><text x="6" y="103">♑</text>
                        <text x="18" y="60">♒</text><text x="52" y="27">♓</text>
                    </g>
                </svg>
            </div>
            <div class="ak-gen-hero-img">
                <img src="https://i.pinimg.com/736x/fd/4c/05/fd4c057c03afcabc9de3c5f0377d2c9e.jpg"
                     alt="5th Generation Astrologer" loading="lazy" decoding="async">
            </div>
            <div class="ak-gen-gen-badge">5<sup>th</sup> Gen</div>
        </div>

        <div class="ak-gen-hero-content">
            <div class="ak-gen-hero-tag">Current Generation</div>
            <h3 class="ak-gen-hero-title">5th Generation Astrologer</h3>
            <p class="ak-gen-hero-desc">
                Carrying forward a legacy that spans over a century of divine knowledge,
                this generation blends traditional Vedic astrology with modern insights
                to guide you toward clarity, purpose, and lasting success.
            </p>

            <!-- Stats row — fills space meaningfully -->
            <div class="ak-gen-stats">
                <div class="ak-gen-stat">
                    <span class="ak-gen-stat-num">22+</span>
                    <span class="ak-gen-stat-label">Years Active</span>
                </div>
                <div class="ak-gen-stat-divider"></div>
                <div class="ak-gen-stat">
                    <span class="ak-gen-stat-num">10K+</span>
                    <span class="ak-gen-stat-label">Lives Guided</span>
                </div>
                <div class="ak-gen-stat-divider"></div>
                <div class="ak-gen-stat">
                    <span class="ak-gen-stat-num">100%</span>
                    <span class="ak-gen-stat-label">Satisfaction</span>
                </div>
            </div>

            <!-- Traits pills -->
            <div class="ak-gen-traits">
                <span>Vedic Astrology</span>
                <span>Kundali Reading</span>
                <span>Vastu Shastra</span>
                <span>Numerology</span>
                <span>Gemstone Therapy</span>
            </div>
        </div>

    </div>

    <!-- ── SECTION DIVIDER ── -->
    <div class="ak-gen-section-sep" aria-hidden="true">
        <span class="ak-gen-sep-line"></span>
        <span class="ak-gen-sep-label">The Lineage Before</span>
        <span class="ak-gen-sep-line"></span>
    </div>

    <!-- ── TIMELINE: 1st–4th Generation ── -->
    <div class="ak-gen-timeline">

        <!-- Connector line behind cards -->
        <div class="ak-gen-connector" aria-hidden="true"></div>

        <?php foreach ($generations as $i => $g): ?>
        <div class="ak-gen-item" data-index="<?= $i ?>">

            <!-- Number badge on timeline dot -->
            <div class="ak-gen-item-dot">
                <span><?= $i + 1 ?></span>
            </div>

            <div class="ak-gen-item-card">
                <div class="ak-gen-item-img-wrap">
                    <img src="<?= htmlspecialchars($g['img']) ?>"
                         alt="<?= htmlspecialchars($g['title']) ?>"
                         loading="lazy" decoding="async">
                    <div class="ak-gen-item-glow"></div>
                </div>

                <div class="ak-gen-item-body">
                    <span class="ak-gen-item-year"><?= htmlspecialchars($g['year']) ?></span>
                    <h4 class="ak-gen-item-title"><?= htmlspecialchars($g['title']) ?></h4>
                    <p class="ak-gen-item-desc"><?= htmlspecialchars($g['desc']) ?></p>
                </div>

                <!-- Mini decorative corner star -->
                <svg class="ak-gen-item-star" viewBox="0 0 24 24" width="16" height="16" fill="#e85d04" aria-hidden="true">
                    <path d="M12 2l2.4 7.4H22l-6.2 4.5 2.4 7.4L12 17l-6.2 4.3 2.4-7.4L2 9.4h7.6z"/>
                </svg>
            </div>

        </div>
        <?php endforeach; ?>

    </div>

    <!-- ── BOTTOM CTA STRIP ── -->
    <div class="ak-gen-cta-strip">
        <p>Experience the wisdom of five generations — <strong>book your consultation today.</strong></p>
        <a href="#contact" class="ak-gen-cta-btn">Get Your Reading</a>
    </div>

</section>

<!-- CSS -->
<link rel="stylesheet" href="css/generations.css">

<!-- JS: scroll reveal + canvas particles -->
<script>
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {

        /* ── 1. SCROLL REVEAL ── */
        var items   = document.querySelectorAll('.ak-gen-item');
        var hero    = document.querySelector('.ak-gen-hero');
        var header  = document.querySelector('.ak-gen-header');
        var all     = [];
        if (header)  all.push(header);
        if (hero)    all.push(hero);
        items.forEach(function(i){ all.push(i); });

        if ('IntersectionObserver' in window) {
            var obs = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (e.isIntersecting) {
                        e.target.classList.add('ak-gen-show');
                        obs.unobserve(e.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
            all.forEach(function(el){ obs.observe(el); });
        } else {
            all.forEach(function(el){ el.classList.add('ak-gen-show'); });
        }

        /* ── 2. CANVAS PARTICLES ── */
        var section = document.querySelector('.ak-gen-section');
        var canvas  = section ? section.querySelector('.ak-gen-canvas') : null;
        if (!canvas) return;
        var ctx = canvas.getContext('2d');

        function resize() {
            canvas.width  = section.offsetWidth;
            canvas.height = section.offsetHeight;
        }
        resize();
        window.addEventListener('resize', resize);

        var COUNT = 45;
        var dots  = [];

        function rand(a, b) { return a + Math.random() * (b - a); }

        for (var i = 0; i < COUNT; i++) {
            dots.push({
                x:     rand(0, canvas.width),
                y:     rand(0, canvas.height),
                r:     rand(1, 2.8),
                alpha: rand(0.05, 0.18),
                speed: rand(0.15, 0.45),
                drift: rand(-0.12, 0.12),
                hue:   rand(22, 40)
            });
        }

        function frame() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            dots.forEach(function (d) {
                ctx.save();
                ctx.globalAlpha = d.alpha;
                ctx.fillStyle   = 'hsl(' + d.hue + ',85%,54%)';
                ctx.beginPath();
                ctx.arc(d.x, d.y, d.r, 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();
                d.y -= d.speed;
                d.x += d.drift;
                if (d.y < -4 || d.x < -4 || d.x > canvas.width + 4) {
                    d.y = canvas.height + 4;
                    d.x = rand(0, canvas.width);
                }
            });
            requestAnimationFrame(frame);
        }
        frame();

        /* ── 3. COUNT-UP ANIMATION for stats ── */
        var statNums = document.querySelectorAll('.ak-gen-stat-num');
        var counted  = false;

        function countUp() {
            if (counted) return;
            counted = true;
            statNums.forEach(function (el) {
                var text   = el.textContent;
                var suffix = text.replace(/[\d.]/g, '');
                var target = parseFloat(text);
                var start  = 0;
                var dur    = 1600;
                var t0     = null;

                function step(ts) {
                    if (!t0) t0 = ts;
                    var prog = Math.min((ts - t0) / dur, 1);
                    var ease = 1 - Math.pow(1 - prog, 3);
                    var val  = Math.round(start + (target - start) * ease);
                    el.textContent = val + suffix;
                    if (prog < 1) requestAnimationFrame(step);
                }
                requestAnimationFrame(step);
            });
        }

        if (hero) {
            var statsObs = new IntersectionObserver(function (entries) {
                if (entries[0].isIntersecting) { countUp(); statsObs.disconnect(); }
            }, { threshold: 0.5 });
            statsObs.observe(hero);
        }

    });
}());
</script>