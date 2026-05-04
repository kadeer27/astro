<?php include 'astrologer-data.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($astrologer['brand']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Lato:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/about-astrologer.css">
</head>
<body>

<section class="ak-section" aria-label="About Astrologer">

    <!-- Animated starfield canvas -->
    <canvas id="ak-stars"></canvas>

    <!-- Floating orbs -->
    <div class="ak-orb ak-orb--1" aria-hidden="true"></div>
    <div class="ak-orb ak-orb--2" aria-hidden="true"></div>
    <div class="ak-orb ak-orb--3" aria-hidden="true"></div>

    <!-- Mandala ring decoration -->
    <div class="ak-mandala" aria-hidden="true">
        <svg viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="200" cy="200" r="190" stroke="rgba(255,140,0,0.12)" stroke-width="1"/>
            <circle cx="200" cy="200" r="160" stroke="rgba(255,140,0,0.08)" stroke-width="1" stroke-dasharray="6 6"/>
            <circle cx="200" cy="200" r="130" stroke="rgba(255,180,0,0.10)" stroke-width="1"/>
            <circle cx="200" cy="200" r="100" stroke="rgba(255,140,0,0.06)" stroke-width="1" stroke-dasharray="4 8"/>
        </svg>
    </div>

    <div class="ak-inner">

        <!-- ══ TOP STRIP: live badge + timer ══ -->
        <div class="ak-topstrip">
            <div class="ak-live-badge">
                <span class="ak-live-dot"></span>
                <span class="ak-live-text">🔥 <strong id="ak-users">128</strong> people viewing now</span>
            </div>
            <div class="ak-timer-pill">
                ⏱ Offer ends in <strong id="ak-countdown">05:00</strong>
            </div>
        </div>

        <!-- ══ MAIN GRID ══ -->
        <div class="ak-grid">

            <!-- LEFT -->
            <div class="ak-col ak-col--left ak-reveal" data-delay="0">
                <div class="ak-glass ak-left-card">

                    <div class="ak-badge-row">
                        <span class="ak-badge">⭐ 4.9 Rated</span>
                        <span class="ak-badge ak-badge--green">✅ Verified Expert</span>
                    </div>

                    <h2 class="ak-heading">
                        Get Immediate <span class="ak-gradient-text">Spiritual Guidance</span>
                        <br>from <?= htmlspecialchars($astrologer['brand']) ?>
                    </h2>

                    <p class="ak-subtext">
                        Solve love, relationship, career, and life problems instantly
                        with <?= htmlspecialchars($astrologer['experience']) ?> of trusted experience.
                    </p>

                    <ul class="ak-trust-list">
                        <li>
                            <span class="ak-check">✔</span>
                            <span>Trusted Across USA, Canada & UK</span>
                        </li>
                        <li>
                            <span class="ak-check">✔</span>
                            <span><?= htmlspecialchars($astrologer['experience']) ?> of Experience</span>
                        </li>
                        <li>
                            <span class="ak-check">✔</span>
                            <span>100% Confidential Consultation</span>
                        </li>
                        <li>
                            <span class="ak-check">✔</span>
                            <span>Results in 24–48 Hours Guaranteed</span>
                        </li>
                    </ul>

                    <!-- CTA inside left card -->
                    <div class="ak-inline-cta">
                        <a href="tel:<?= htmlspecialchars($astrologer['phone_raw']) ?>" class="ak-call-btn">
                            <span class="ak-call-ring"></span>
                            📞 Call Now — <?= htmlspecialchars($astrologer['phone_display']) ?>
                        </a>
                        <a href="about-us.php" class="ak-read-btn">Read More →</a>
                    </div>

                </div>
            </div>

            <!-- CENTER: floating image -->
            <div class="ak-col ak-col--center ak-reveal" data-delay="150">
                <div class="ak-center-wrap">
                    <!-- Spinning rings -->
                    <div class="ak-ring ak-ring--1" aria-hidden="true"></div>
                    <div class="ak-ring ak-ring--2" aria-hidden="true"></div>
                    <div class="ak-ring ak-ring--3" aria-hidden="true"></div>
                    <!-- Glow -->
                    <div class="ak-img-glow" aria-hidden="true"></div>
                    <!-- Image -->
                    <div class="ak-img-frame">
                        <img
                            src="<?= htmlspecialchars($astrologer['logo']) ?>"
                            alt="<?= htmlspecialchars($astrologer['brand']) ?>"
                            loading="eager">
                    </div>
                    <!-- Name plate -->
                    <div class="ak-nameplate">
                        <p class="ak-nameplate-title"><?= htmlspecialchars($astrologer['brand']) ?></p>
                        <p class="ak-nameplate-sub">Master Spiritual Healer</p>
                    </div>
                </div>
            </div>

            <!-- RIGHT: services card -->
            <div class="ak-col ak-col--right ak-reveal" data-delay="300">
                <div class="ak-glass ak-right-card">

                    <h3 class="ak-card-title">⚡ Top Services</h3>

                    <p class="ak-card-intro">
                        Powerful, result-driven spiritual solutions to transform your life
                        with clarity and lasting confidence.
                    </p>

                    <div class="ak-services-grid">
                        <div class="ak-service-item">
                            <div class="ak-service-icon">✨</div>
                            <p>Love &amp; Relationship Healing</p>
                        </div>
                        <div class="ak-service-item">
                            <div class="ak-service-icon">💰</div>
                            <p>Career &amp; Financial Growth</p>
                        </div>
                        <div class="ak-service-item">
                            <div class="ak-service-icon">💍</div>
                            <p>Marriage Problem Solutions</p>
                        </div>
                        <div class="ak-service-item">
                            <div class="ak-service-icon">🧿</div>
                            <p>Negative Energy Removal</p>
                        </div>
                        <div class="ak-service-item">
                            <div class="ak-service-icon">🪐</div>
                            <p>Kundli &amp; Birth Chart Reading</p>
                        </div>
                        <div class="ak-service-item">
                            <div class="ak-service-icon">🌙</div>
                            <p>Black Magic Removal</p>
                        </div>
                    </div>

                    <div class="ak-trust-chips">
                        <span>⭐ 4.9 Rating</span>
                        <span>🔒 Confidential</span>
                        <span>⚡ Instant Reply</span>
                    </div>

                    <p class="ak-urgency-text">
                        ⚡ Don't delay — every moment matters. Talk directly now.
                    </p>

                </div>
            </div>

        </div><!-- /ak-grid -->

    </div><!-- /ak-inner -->

</section>

<script src="js/about-astrologer.js"></script>
</body>
</html>