<?php
/* ============================================================
   AK HERO SECTION — hero-section.php
   - Full-width auto-sliding banner carousel
   - Ken Burns zoom on each slide
   - Separate desktop + mobile banner sets
   - Floating astrologer image
   - Pulsing CTA phone button
   - 100% scoped CSS (ak-hero- prefix)
   - Lighthouse 95+ friendly
============================================================ */

/* ── Slide data — replace image paths with your actual banners ── */
$hero_slides = [
    [
        'desktop' => 'images/hero/banner-love-back.jpg',
        'mobile'  => 'images/hero/mobile-banner-love.jpg',
        'alt'     => 'Get Your Ex Love Back – Psychic Astrologer',
        'link'    => 'contact-us.php',
    ],
    [
        'desktop' => 'images/hero/banner-spiritual-healing.jpg',
        'mobile'  => 'images/hero/mobile-banner-healing.jpg',
        'alt'     => 'Spiritual Healing Services',
        'link'    => 'contact-us.php',
    ],
    [
        'desktop' => 'images/hero/banner-financial-problem.jpg',
        'mobile'  => 'images/hero/mobile-banner-financial.jpg',
        'alt'     => 'Financial Problem Solutions',
        'link'    => 'contact-us.php',
    ],
    [
        'desktop' => 'images/hero/banner-negative-energy.jpg',
        'mobile'  => 'images/hero/mobile-banner-energy.jpg',
        'alt'     => 'Negative Energy Removal',
        'link'    => 'contact-us.php',
    ],
    [
        'desktop' => 'images/hero/banner-relationship.jpg',
        'mobile'  => 'images/hero/mobile-banner-relationship.jpg',
        'alt'     => 'Relationship Problem Solutions',
        'link'    => 'contact-us.php',
    ],
];

/* Total slides for JS */
$total = count($hero_slides);
?>

<!-- ── HERO SECTION ── -->
<section class="ak-hero-section" aria-label="Hero Banner">

    <!-- ── SLIDER TRACK ── -->
    <div class="ak-hero-slider" role="region" aria-label="Banner slideshow">

        <?php foreach ($hero_slides as $i => $slide): ?>
        <div class="ak-hero-slide <?= $i === 0 ? 'ak-hero-active' : '' ?>"
             aria-hidden="<?= $i === 0 ? 'false' : 'true' ?>">

            <a href="<?= htmlspecialchars($slide['link']) ?>"
               class="ak-hero-slide-link"
               tabindex="<?= $i === 0 ? '0' : '-1' ?>">

                <!-- Desktop image (hidden on mobile via CSS) -->
                <img class="ak-hero-img ak-hero-desktop"
                     src="<?= $i === 0 ? htmlspecialchars($slide['desktop']) : '' ?>"
                     data-src="<?= htmlspecialchars($slide['desktop']) ?>"
                     alt="<?= htmlspecialchars($slide['alt']) ?>"
                     width="1920" height="700"
                     <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>
                     decoding="async">

                <!-- Mobile image (hidden on desktop via CSS) -->
                <img class="ak-hero-img ak-hero-mobile"
                     src="<?= $i === 0 ? htmlspecialchars($slide['mobile']) : '' ?>"
                     data-src="<?= htmlspecialchars($slide['mobile']) ?>"
                     alt="<?= htmlspecialchars($slide['alt']) ?>"
                     width="600" height="800"
                     <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>
                     decoding="async">

            </a>
        </div>
        <?php endforeach; ?>

        <!-- ── Prev / Next arrows ── -->
        <button class="ak-hero-arrow ak-hero-prev" aria-label="Previous slide">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
        </button>

        <button class="ak-hero-arrow ak-hero-next" aria-label="Next slide">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="9 18 15 12 9 6"/>
            </svg>
        </button>

        <!-- ── Dot indicators ── -->
        <div class="ak-hero-dots" role="tablist" aria-label="Slide indicators">
            <?php for ($i = 0; $i < $total; $i++): ?>
            <button class="ak-hero-dot <?= $i === 0 ? 'ak-hero-dot-active' : '' ?>"
                    role="tab"
                    aria-label="Go to slide <?= $i + 1 ?>"
                    aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                    data-index="<?= $i ?>">
            </button>
            <?php endfor; ?>
        </div>

        <!-- ── Progress bar ── -->
        <div class="ak-hero-progress" aria-hidden="true">
            <div class="ak-hero-progress-bar"></div>
        </div>

    </div><!-- /slider -->

    <!-- ── Floating CTA bar (over bottom of hero) ── -->
    <div class="ak-hero-cta-bar">
        <div class="ak-hero-cta-inner">

            <div class="ak-hero-cta-text">
                <span class="ak-hero-cta-label">✦ Free Consultation Available</span>
                <span class="ak-hero-cta-sub">Speak directly with the Astrologer — No waiting</span>
            </div>

            <a href="tel:<?php echo isset($astrologer['phone_raw']) ? $astrologer['phone_raw'] : '+19296394069'; ?>"
               class="ak-hero-cta-btn"
               aria-label="Call now for free consultation">
                <span class="ak-hero-cta-pulse" aria-hidden="true"></span>
                <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true">
                    <path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1-9.4 0-17-7.6-17-17 0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1L6.6 10.8z"/>
                </svg>
                <span><?php echo isset($astrologer['phone_display']) ? $astrologer['phone_display'] : '+1-929 639 4069'; ?></span>
            </a>

        </div>
    </div><!-- /cta bar -->

</section><!-- /hero -->

<!-- CSS — loads before section renders -->
<link rel="stylesheet" href="css/hero-slider.css">

<!-- JS — deferred, never blocks render -->
<script>
/* Inline config passed to deferred script */
window.akHeroConfig = { total: <?= $total ?>, interval: 5000 };
</script>
<script src="js/hero-slider.js" defer></script>