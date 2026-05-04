<?php
/* ============================================================
   WHY CHOOSE US SECTION — why-us.php
   Scoped CSS prefix: ak-why-
   Lighthouse 95+: inline SVG (no image requests),
   IntersectionObserver reveal, GPU-only animations
============================================================ */

/* ── Inline zodiac mini-wheel SVG ── */
function ak_why_wheel() {
    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 110 110" width="110" height="110" aria-hidden="true" focusable="false">
        <circle cx="55" cy="55" r="52" fill="none" stroke="#d4621a" stroke-width="1"/>
        <circle cx="55" cy="55" r="40" fill="none" stroke="#d4621a" stroke-width="0.8"/>
        <circle cx="55" cy="55" r="28" fill="none" stroke="#d4621a" stroke-width="0.6"/>
        <circle cx="55" cy="55" r="4"  fill="#d4621a"/>
        <g stroke="#d4621a" stroke-width="0.7">
            <line x1="55" y1="3"  x2="55" y2="107"/>
            <line x1="3"  y1="55" x2="107" y2="55"/>
            <line x1="18" y1="18" x2="92"  y2="92"/>
            <line x1="92" y1="18" x2="18"  y2="92"/>
            <line x1="55" y1="3"  x2="92"  y2="92"/>
            <line x1="92" y1="18" x2="18"  y2="92"/>
        </g>
        <g fill="#d4621a" font-family="Georgia,serif" font-size="7" text-anchor="middle" dominant-baseline="central">
            <text x="55" y="8">♈</text>  <text x="79" y="15">♉</text>
            <text x="97" y="35">♊</text> <text x="103" y="55">♋</text>
            <text x="97" y="75">♌</text> <text x="79" y="95">♍</text>
            <text x="55" y="102">♎</text><text x="31" y="95">♏</text>
            <text x="13" y="75">♐</text> <text x="7"  y="55">♑</text>
            <text x="13" y="35">♒</text> <text x="31" y="15">♓</text>
        </g>
    </svg>';
}

/* ── Feature rows data ── */
$features = [
    [
        'icon' => '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>',
        'title' => 'Best Service Everytime',
        'desc'  => 'Master Shankar ji ensures that his clients get the best possible outcome. He offers remedies that are tailored based on their needs.',
    ],
    [
        'icon' => '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 10-16 0"/><circle cx="17" cy="16" r="3"/><path d="M15.5 17.5L17 19l2-2"/></svg>',
        'title' => 'Customer Privacy Promised',
        'desc'  => 'Feel free to talk about the specific issues you are going through because your sessions with Master Shankar ji remain private.',
    ],
    [
        'icon' => '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 10-16 0"/><polygon points="12,14 13.5,17 17,17.5 14.5,20 15,23.5 12,22 9,23.5 9.5,20 7,17.5 10.5,17" transform="scale(0.55) translate(10,14)"/></svg>',
        'title' => 'Customer Satisfaction Priority',
        'desc'  => 'Master Shankar ji ensures that your issues are resolved from the root. You leave his sessions with long-lasting positive results.',
    ],
    [
        'icon' => '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2l2.4 7.4H22l-6.2 4.5 2.4 7.4L12 17l-6.2 4.3 2.4-7.4L2 9.4h7.6z"/><circle cx="12" cy="12" r="3" stroke-width="1.2"/></svg>',
        'title' => '22+ Years Of Experience',
        'desc'  => 'He has been helping people for decades. He brings vast expertise to your issues, regardless of how complex they may seem.',
    ],
];
?>

<section class="ak-why-section">
    <h2>Why Choose Master Shankar ji?</h2>

    <div class="ak-why-container">

        <!-- ── LEFT IMAGE ── -->
        <div class="ak-why-left">
            <img
                src="https://i.pinimg.com/1200x/9e/c0/3f/9ec03f1e048ada77f402971968767db2.jpg"
                alt="Spiritual Astrology Guidance by Master Shankar ji"
                loading="lazy"
                decoding="async"
                width="380"
                height="620"
            >
        </div>

        <!-- ── RIGHT FEATURES ── -->
        <div class="ak-why-right">

            <?php foreach ($features as $idx => $f): ?>
            <div class="ak-why-row">

                <!-- Icon area: strip + wheel + circle -->
                <div class="ak-why-icon-area" aria-hidden="true">
                    <!-- Orange strip bleeds left -->
                    <div class="ak-why-strip"></div>
                    <!-- Rotating zodiac wheel (inline SVG — no HTTP request) -->
                    <div class="ak-why-wheel-wrap">
                        <?php echo ak_why_wheel(); ?>
                    </div>
                    <!-- Dark icon circle -->
                    <div class="ak-why-icon-circle">
                        <?php echo $f['icon']; ?>
                    </div>
                </div>

                <!-- Content card -->
                <div class="ak-why-content">
                    <h3><?= htmlspecialchars($f['title']) ?></h3>
                    <p><?= htmlspecialchars($f['desc']) ?></p>
                </div>

            </div>
            <?php endforeach; ?>

        </div><!-- /right -->

    </div><!-- /container -->

</section>

<!-- CSS first — no render block -->
<link rel="stylesheet" href="css/why-us.css">

<script>
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {

        const rows = document.querySelectorAll('.ak-why-row');
        if (!rows.length) return;

        /* ─── Fallback for old browsers ───────────────────── */
        if (!('IntersectionObserver' in window)) {
            rows.forEach(el => el.classList.add('ak-why-show'));
            return;
        }

        /* ─── Step 1: Set initial hidden state ───────────── */
        rows.forEach((el, index) => {
            el.classList.add('ak-why-hidden');

            /* 🔥 Stagger delay dynamically (better than nth-child) */
            el.style.transitionDelay = (index * 0.15) + 's';
        });

        /* ─── Step 2: Create observer ────────────────────── */
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {

                if (entry.isIntersecting) {
                    const el = entry.target;

                    /* Add visible class */
                    el.classList.add('ak-why-show');

                    /* Optional: small delay for ultra smooth feel */
                    setTimeout(() => {
                        el.classList.remove('ak-why-hidden');
                    }, 50);

                    obs.unobserve(el);
                }
            });
        }, {
            threshold: 0.2,
            rootMargin: '0px 0px -50px 0px'
        });

        /* ─── Step 3: Observe elements ───────────────────── */
        rows.forEach(el => observer.observe(el));

        /* ─── Safety fallback (network slow / edge cases) ── */
        setTimeout(() => {
            rows.forEach(el => {
                el.classList.add('ak-why-show');
                el.classList.remove('ak-why-hidden');
            });
        }, 2500);

    });
})();
</script>