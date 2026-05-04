<!-- ✅ GOOGLE FONTS -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
/* ─── CSS VARIABLES ───────────────────────────────────────── */
:root {
    --gold-primary:   #D4AF37;
    --gold-secondary: #FFD700;
    --gold-gradient:  linear-gradient(135deg, #bf953f, #fcf6ba, #b38728, #fbf5b7, #aa771c);
    --dark-bg:        #0a0a0a;
}

body { font-family: 'Poppins', sans-serif; }

/* ══════════════════════════════════════════════════════════
   FOOTER
══════════════════════════════════════════════════════════ */
.astro-footer {
    background-color: var(--dark-bg);
    color: #fff;
    padding: 130px 20px 30px;
    position: relative;
    overflow: hidden;
}

/* ── Ambient glow orbs ── */
.astro-footer::before {
    content: '';
    position: absolute;
    top: -100px; left: -100px;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(212,175,55,0.07) 0%, transparent 70%);
    pointer-events: none;
    animation: astro-ft-orb1 14s ease-in-out infinite alternate;
    will-change: transform;
}

.astro-footer::after {
    content: '';
    position: absolute;
    bottom: 80px; right: -80px;
    width: 380px; height: 380px;
    background: radial-gradient(circle, rgba(212,175,55,0.05) 0%, transparent 70%);
    pointer-events: none;
    animation: astro-ft-orb2 18s ease-in-out infinite alternate-reverse;
    will-change: transform;
}

@keyframes astro-ft-orb1 {
    from { transform: translate(0, 0) scale(1); }
    to   { transform: translate(40px, 30px) scale(1.1); }
}
@keyframes astro-ft-orb2 {
    from { transform: translate(0, 0) scale(1); }
    to   { transform: translate(-30px, -20px) scale(1.08); }
}

/* ── Wave divider ── */
.footer-divider {
    position: absolute;
    top: -1px; left: 0;
    width: 100%;
    z-index: 3;
    line-height: 0;
}
.footer-divider svg  { display: block; width: 100%; height: 70px; }
.footer-divider .shape-fill { fill: #ffffff; }

/* ── Starfield canvas ── */
.astro-ft-canvas {
    position: absolute;
    inset: 0;
    pointer-events: none;
    z-index: 1;
}

/* ── Grid ── */
.astro-footer-container {
    max-width: 1140px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1.6fr 1fr 1fr 1.25fr;
    gap: 56px 50px;
    position: relative;
    z-index: 5;
}

/* ── Scroll reveal base ── */
.astro-ft-reveal {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.7s ease, transform 0.7s ease;
}
.astro-ft-reveal.astro-ft-visible {
    opacity: 1;
    transform: translateY(0);
}
.astro-ft-reveal:nth-child(1) { transition-delay: 0.05s; }
.astro-ft-reveal:nth-child(2) { transition-delay: 0.15s; }
.astro-ft-reveal:nth-child(3) { transition-delay: 0.25s; }
.astro-ft-reveal:nth-child(4) { transition-delay: 0.35s; }

/* ── Brand ── */
.astro-logo-footer {
    font-family: 'Playfair Display', serif;
    font-size: 34px;
    font-weight: 700;
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    display: inline-block;
    margin-bottom: 20px;
}

.astro-footer-brand p {
    font-size: 14.5px;
    color: #aaa;
    line-height: 1.9;
    border-left: 2px solid var(--gold-primary);
    padding-left: 14px;
    margin-bottom: 14px;
}

/* Trust badges */
.astro-ft-trust {
    margin-top: 20px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.astro-ft-trust-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    color: #bbb;
}
.astro-ft-trust-item::before {
    content: '';
    display: inline-block;
    width: 18px; height: 18px;
    border-radius: 50%;
    background: linear-gradient(135deg, #bf953f, #fcf6ba);
    flex-shrink: 0;
}

/* Social icons */
.astro-ft-socials {
    display: flex;
    gap: 10px;
    margin-top: 22px;
    flex-wrap: wrap;
}
.astro-ft-social {
    width: 38px; height: 38px;
    border-radius: 50%;
    border: 1px solid rgba(212,175,55,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #D4AF37;
    font-size: 15px;
    text-decoration: none;
    transition: background 0.3s ease, transform 0.3s ease, border-color 0.3s ease;
    will-change: transform;
}
.astro-ft-social:hover {
    background: rgba(212,175,55,0.15);
    border-color: #D4AF37;
    transform: translateY(-3px) scale(1.1);
}

/* ── Column headings ── */
.astro-footer-column h4 {
    font-family: 'Playfair Display', serif;
    font-size: 19px;
    color: var(--gold-primary);
    margin-bottom: 22px;
    position: relative;
    padding-bottom: 12px;
}
.astro-footer-column h4::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0;
    width: 36px; height: 2px;
    background: var(--gold-gradient);
    border-radius: 1px;
    transition: width 0.4s ease;
}
.astro-footer-column:hover h4::after {
    width: 70px;
}

/* ── Links ── */
.astro-footer-column ul { list-style: none; margin: 0; padding: 0; }
.astro-footer-column ul li { margin-bottom: 11px; }
.astro-footer-column ul li a {
    color: #ccc;
    font-size: 14px;
    text-decoration: none;
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    transition: color 0.3s ease, gap 0.3s ease;
}
.astro-footer-column ul li a::before {
    content: '›';
    color: var(--gold-primary);
    font-size: 16px;
    line-height: 1;
    transition: transform 0.3s ease;
}
.astro-footer-column ul li a:hover {
    color: var(--gold-primary);
    gap: 10px;
}
.astro-footer-column ul li a:hover::before {
    transform: translateX(3px);
}

/* ── Helper text under link groups ── */
.astro-ft-col-note {
    margin-top: 18px;
    font-size: 12.5px;
    color: #777;
    line-height: 1.7;
    border-top: 1px solid rgba(255,255,255,0.06);
    padding-top: 14px;
}

/* ── Newsletter ── */
.astro-newsletter { position: relative; }
.astro-newsletter input {
    width: 100%;
    padding: 13px 16px;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 8px;
    color: #fff;
    font-size: 13.5px;
    font-family: 'Poppins', sans-serif;
    margin-bottom: 10px;
    outline: none;
    transition: border-color 0.3s ease, background 0.3s ease;
    box-sizing: border-box;
}
.astro-newsletter input:focus {
    border-color: rgba(212,175,55,0.45);
    background: rgba(212,175,55,0.04);
}
.astro-newsletter input::placeholder { color: #666; }
.astro-newsletter button {
    width: 100%;
    padding: 13px;
    background: var(--gold-gradient);
    border: none;
    border-radius: 8px;
    font-weight: 700;
    font-size: 13.5px;
    font-family: 'Poppins', sans-serif;
    cursor: pointer;
    color: #111;
    letter-spacing: 0.3px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    will-change: transform;
}
.astro-newsletter button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(212,175,55,0.30);
}

/* Phone */
.footer-phone {
    margin-top: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 16px;
    font-weight: 600;
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.astro-ft-urgency {
    margin-top: 10px;
    font-size: 12px;
    color: #666;
    line-height: 1.6;
    display: flex;
    align-items: flex-start;
    gap: 7px;
}
.astro-ft-urgency::before {
    content: '⚡';
    flex-shrink: 0;
    filter: grayscale(0.3);
}

/* ── Divider line ── */
.astro-ft-sep {
    max-width: 1140px;
    margin: 56px auto 0;
    border: none;
    border-top: 1px solid rgba(255,255,255,0.06);
    position: relative;
    z-index: 5;
}

/* ── Bottom bar ── */
.astro-footer-bottom {
    max-width: 1140px;
    margin: 22px auto 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12.5px;
    color: #555;
    position: relative;
    z-index: 5;
    flex-wrap: wrap;
    gap: 10px;
}
.astro-footer-bottom .gold-text {
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* ══════════════════════════════════════════════════════════
   FLOATING BUTTONS — match reference image exactly:
   Purple phone pill (top) + Green WhatsApp pill (bottom)
   Stacked vertically, fixed right side
══════════════════════════════════════════════════════════ */
.astro-float-group {
    position: fixed;
    right: 0;
    bottom: 120px;
    display: flex;
    flex-direction: column;
    gap: 0;
    z-index: 9999;
}

/* Base pill button */
.astro-float-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 56px;
    height: 56px;
    text-decoration: none;
    transition: width 0.35s cubic-bezier(0.34,1.56,0.64,1),
                transform 0.3s ease,
                box-shadow 0.3s ease;
    will-change: width, transform;
    overflow: hidden;
    position: relative;
}

/* Phone — purple */
.astro-float-call {
    background: #7b2d8b;
    border-radius: 12px 0 0 0;  /* top-left only */
}
/* WhatsApp — green */
.astro-float-wa {
    background: #25d366;
    border-radius: 0 0 0 12px;  /* bottom-left only */
}

/* Icon */
.astro-float-btn svg {
    width: 26px;
    height: 26px;
    fill: #fff;
    flex-shrink: 0;
    position: relative;
    z-index: 2;
    transition: transform 0.3s ease;
    will-change: transform;
}

/* Label — hidden, slides in on hover */
.astro-float-label {
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    max-width: 0;
    overflow: hidden;
    opacity: 0;
    transition: max-width 0.35s ease, opacity 0.3s ease, margin 0.3s ease;
    margin-left: 0;
    font-family: 'Poppins', sans-serif;
}

/* Hover — expand */
.astro-float-btn:hover {
    width: 160px;
    box-shadow: -6px 4px 24px rgba(0,0,0,0.25);
}
.astro-float-btn:hover .astro-float-label {
    max-width: 110px;
    opacity: 1;
    margin-left: 10px;
}
.astro-float-btn:hover svg {
    transform: scale(1.12);
}

/* Pulse rings on each button */
.astro-float-btn::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: inherit;
    opacity: 0;
    transition: opacity 0.3s;
}
.astro-float-call::before { background: rgba(123,45,139,0.3); }
.astro-float-wa::before   { background: rgba(37,211,102,0.3); }

/* Entry animation */
.astro-float-call {
    animation: astro-slide-in-right 0.6s cubic-bezier(0.22,1,0.36,1) 0.5s both;
}
.astro-float-wa {
    animation: astro-slide-in-right 0.6s cubic-bezier(0.22,1,0.36,1) 0.7s both;
}

@keyframes astro-slide-in-right {
    from { transform: translateX(100%); opacity: 0; }
    to   { transform: translateX(0);   opacity: 1; }
}

/* Subtle bounce idle animation */
.astro-float-group:not(:hover) .astro-float-call {
    animation: astro-slide-in-right 0.6s cubic-bezier(0.22,1,0.36,1) 0.5s both,
               astro-idle-bounce 3.5s ease-in-out 1.5s infinite;
}
.astro-float-group:not(:hover) .astro-float-wa {
    animation: astro-slide-in-right 0.6s cubic-bezier(0.22,1,0.36,1) 0.7s both,
               astro-idle-bounce 3.5s ease-in-out 2s infinite;
}

@keyframes astro-idle-bounce {
    0%, 100% { transform: translateX(0); }
    50%       { transform: translateX(-4px); }
}

@media (prefers-reduced-motion: reduce) {
    .astro-float-call,
    .astro-float-wa { animation: none !important; }
}

/* ── RESPONSIVE ── */
@media (max-width: 1024px) {
    .astro-footer-container { grid-template-columns: 1fr 1fr; gap: 40px 36px; }
}
@media (max-width: 768px) {
    .astro-footer { padding: 110px 20px 30px; }
    .astro-footer-container { grid-template-columns: 1fr 1fr; gap: 32px 24px; }
    .astro-logo-footer { font-size: 28px; }
    .astro-float-btn { width: 50px; height: 50px; }
}
@media (max-width: 480px) {
    .astro-footer-container { grid-template-columns: 1fr; }
    .astro-footer-bottom { flex-direction: column; text-align: center; }
    .astro-float-btn { width: 48px; height: 48px; }
    .astro-float-btn:hover { width: 48px; }
    .astro-float-btn:hover .astro-float-label { max-width: 0; opacity: 0; margin-left: 0; }
}
</style>

<!-- ════════════════════════════════════════════════════════
     FOOTER HTML
════════════════════════════════════════════════════════ -->
<footer class="astro-footer">

    <!-- Wave curve top -->
    <div class="footer-divider">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path class="shape-fill"
                d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z">
            </path>
        </svg>
    </div>

    <!-- Starfield canvas -->
    <canvas class="astro-ft-canvas"></canvas>

    <!-- Grid -->
    <div class="astro-footer-container">

        <!-- ── BRAND ── -->
        <div class="astro-footer-brand astro-ft-reveal">
            <span class="astro-logo-footer"><?php echo $astrologer['brand']; ?></span>

            <p>
                Discover clarity, remove obstacles, and attract success through ancient Vedic astrology.
                Trusted by thousands for accurate predictions in love, marriage, career, and financial growth.
            </p>

            <div class="astro-ft-trust">
                <div class="astro-ft-trust-item">100% Confidential Consultation</div>
                <div class="astro-ft-trust-item">Instant Solutions via Call / WhatsApp</div>
                <div class="astro-ft-trust-item">Results-driven Astrological Guidance</div>
            </div>

            <!-- Social icons -->
            <div class="astro-ft-socials">
                <a href="#" class="astro-ft-social" aria-label="Facebook">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                </a>
                <a href="#" class="astro-ft-social" aria-label="Instagram">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                </a>
                <a href="#" class="astro-ft-social" aria-label="YouTube">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46A2.78 2.78 0 001.46 6.42 29 29 0 001 12a29 29 0 00.46 5.58 2.78 2.78 0 001.95 1.96C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 001.95-1.96A29 29 0 0023 12a29 29 0 00-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" fill="#0a0a0a"/></svg>
                </a>
                <a href="#" class="astro-ft-social" aria-label="Twitter / X">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
            </div>
        </div>

        <!-- ── QUICK LINKS ── -->
        <div class="astro-footer-column astro-ft-reveal">
            <h4>Quick Access</h4>
            <ul>
                <li><a href="index.php">Home Sanctuary</a></li>
                <li><a href="about-us.php">The Astrologer</a></li>
                <li><a href="blog.php">Celestial Blog</a></li>
                <li><a href="contact.php">Direct Consult</a></li>
            </ul>
            <p class="astro-ft-col-note">
                Need immediate guidance? Connect directly with our expert astrologer now.
            </p>
        </div>

        <!-- ── SERVICES ── -->
        <div class="astro-footer-column astro-ft-reveal">
            <h4>Divine Services</h4>
            <ul>
                <li><a href="love-problem.php">Love &amp; Relationship Issues</a></li>
                <li><a href="marriage-problem.php">Marriage Solutions</a></li>
                <li><a href="career-guidance.php">Career &amp; Finance Growth</a></li>
                <li><a href="kundli-reading.php">Kundli Matching</a></li>
            </ul>
            <p class="astro-ft-col-note">
                Get personalized remedies tailored to your horoscope and life situation.
            </p>
        </div>

        <!-- ── NEWSLETTER ── -->
        <div class="astro-footer-column astro-ft-reveal">
            <h4>Join the Inner Circle</h4>
            <form class="astro-newsletter">
                <input type="email" placeholder="Your email for divine insights">
                <button type="submit">Get Guidance ✦</button>
            </form>

            <p class="footer-phone">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="#D4AF37" style="-webkit-text-fill-color:unset"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 014.14 11.5 19.79 19.79 0 011.07 2.88 2 2 0 013.07 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L7.09 8.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                <?php echo $astrologer['phone_raw']; ?>
            </p>

            <p class="astro-ft-urgency">
                Limited slots available daily. Book your consultation now before they fill up.
            </p>
        </div>

    </div><!-- /container -->

    <hr class="astro-ft-sep">

    <!-- Bottom bar -->
    <div class="astro-footer-bottom">
        <div>
            &copy; <?php echo date('Y'); ?>
            <span class="gold-text"><?php echo $astrologer['brand']; ?></span>.
            All Rights Reserved.
        </div>
        <div style="display:flex; gap:20px;">
            <a href="privacy.php" style="color:#555; text-decoration:none; transition:color 0.3s" onmouseover="this.style.color='#D4AF37'" onmouseout="this.style.color='#555'">Privacy Policy</a>
            <a href="terms.php"   style="color:#555; text-decoration:none; transition:color 0.3s" onmouseover="this.style.color='#D4AF37'" onmouseout="this.style.color='#555'">Terms of Use</a>
        </div>
        <div>Designed for <span class="gold-text">Spiritual Royalty</span></div>
    </div>

</footer>

<!-- ════════════════════════════════════════════════════════
     FLOATING BUTTONS — Purple Call + Green WhatsApp
     Stacked vertically, flush to right edge
════════════════════════════════════════════════════════ -->
<div class="astro-float-group" role="group" aria-label="Contact options">

    <!-- Purple — Phone call -->
    <a href="tel:<?php echo $astrologer['phone_raw']; ?>"
       class="astro-float-btn astro-float-call"
       aria-label="Call us">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 014.14 11.5 19.79 19.79 0 011.07 2.88 2 2 0 013.07 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L7.09 8.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/>
        </svg>
        <span class="astro-float-label">Call Now</span>
    </a>

    <!-- Green — WhatsApp -->
    <a href="https://wa.me/<?php echo $astrologer['phone_raw']; ?>"
       target="_blank"
       rel="noopener noreferrer"
       class="astro-float-btn astro-float-wa"
       aria-label="WhatsApp us">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
        <span class="astro-float-label">WhatsApp</span>
    </a>

</div>

<!-- JS: scroll reveal + starfield canvas -->
<script>
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {

        /* ── 1. SCROLL REVEAL for footer columns ── */
        var reveals = document.querySelectorAll('.astro-ft-reveal');
        if ('IntersectionObserver' in window && reveals.length) {
            var obs = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (e.isIntersecting) {
                        e.target.classList.add('astro-ft-visible');
                        obs.unobserve(e.target);
                    }
                });
            }, { threshold: 0.12 });
            reveals.forEach(function (el) { obs.observe(el); });
        } else {
            reveals.forEach(function (el) { el.classList.add('astro-ft-visible'); });
        }

        /* ── 2. STARFIELD CANVAS ── */
        var footer = document.querySelector('.astro-footer');
        var canvas = footer ? footer.querySelector('.astro-ft-canvas') : null;
        if (!canvas) return;

        var ctx = canvas.getContext('2d');

        function resize() {
            canvas.width  = footer.offsetWidth;
            canvas.height = footer.offsetHeight;
        }
        resize();
        window.addEventListener('resize', resize);

        var STARS = 60;
        var stars = [];

        function rand(a, b) { return a + Math.random() * (b - a); }

        for (var i = 0; i < STARS; i++) {
            stars.push({
                x:     rand(0, canvas.width),
                y:     rand(0, canvas.height),
                r:     rand(0.4, 1.8),
                alpha: rand(0.04, 0.22),
                speed: rand(0.08, 0.28),
                drift: rand(-0.08, 0.08),
                hue:   rand(40, 55)          /* gold tones */
            });
        }

        function drawFrame() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            stars.forEach(function (s) {
                ctx.save();
                ctx.globalAlpha = s.alpha;
                ctx.fillStyle   = 'hsl(' + s.hue + ', 90%, 65%)';
                ctx.beginPath();
                ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();
                s.y -= s.speed;
                s.x += s.drift;
                if (s.y < -2 || s.x < -2 || s.x > canvas.width + 2) {
                    s.y = canvas.height + 2;
                    s.x = rand(0, canvas.width);
                }
            });
            requestAnimationFrame(drawFrame);
        }
        drawFrame();

    });
}());
</script>