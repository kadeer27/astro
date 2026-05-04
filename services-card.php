<?php
/* ============================================================
   AK SERVICES SECTION — v4 FINAL
   - ak-chakra-wrap wrapper so orange circle stays static
   - Purple illustrated zodiac icons matching reference
   - Stronger heading
============================================================ */

function ak_zodiac_wheel() {
    ob_start(); ?>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 340" width="340" height="340" aria-hidden="true" focusable="false">

    <!-- ── Rings ── -->
    <circle cx="170" cy="170" r="166" fill="none" stroke="#d4621a" stroke-width="1.6" opacity="0.70"/>
    <circle cx="170" cy="170" r="138" fill="none" stroke="#d4621a" stroke-width="1.2" opacity="0.55"/>
    <circle cx="170" cy="170" r="110" fill="none" stroke="#d4621a" stroke-width="1.0" opacity="0.45"/>
    <circle cx="170" cy="170" r="82"  fill="none" stroke="#d4621a" stroke-width="0.8" opacity="0.35"/>
    <circle cx="170" cy="170" r="10"  fill="#d4621a" opacity="0.40"/>

    <!-- ── 12 Spokes every 30° ── -->
    <g stroke="#d4621a" stroke-width="1" opacity="0.45">
        <!-- 0/180 -->   <line x1="170" y1="4"   x2="170" y2="336"/>
        <!-- 30/210 -->  <line x1="253" y1="87"  x2="87"  y2="253"/>
        <!-- 60/240 -->  <line x1="336" y1="170" x2="4"   y2="170"/>
        <!-- 90/270 -->  <line x1="253" y1="253" x2="87"  y2="87"/>
        <!-- 120/300 --> <line x1="259" y1="47"  x2="81"  y2="293"/>
        <!-- 150/330 --> <line x1="293" y1="81"  x2="47"  y2="259"/>
    </g>

    <!-- ── Subtle segment tint ── -->
    <g fill="rgba(212,98,26,0.03)">
        <path d="M170,170 L170,4    A166,166 0 0,1 253,87   Z"/>
        <path d="M170,170 L253,87   A166,166 0 0,1 336,170  Z"/>
        <path d="M170,170 L336,170  A166,166 0 0,1 253,253  Z"/>
        <path d="M170,170 L253,253  A166,166 0 0,1 170,336  Z"/>
        <path d="M170,170 L170,336  A166,166 0 0,1 87,253   Z"/>
        <path d="M170,170 L87,253   A166,166 0 0,1 4,170    Z"/>
        <path d="M170,170 L4,170    A166,166 0 0,1 87,87    Z"/>
        <path d="M170,170 L87,87    A166,166 0 0,1 170,4    Z"/>
    </g>

    <!-- ── Zodiac icons in purple rounded-square chips (matching reference) ── -->
    <!-- Each icon: rounded rect background + Unicode glyph -->
    <g font-family="Georgia,serif" font-size="15" text-anchor="middle" dominant-baseline="central">

        <!-- ♈ Aries  0° r=152 -->
        <rect x="155" y="6"   width="30" height="30" rx="7" fill="#7c3aed" opacity="0.85"/>
        <text x="170" y="21" fill="white">♈</text>

        <!-- ♉ Taurus 30° -->
        <rect x="230" y="58"  width="30" height="30" rx="7" fill="#7c3aed" opacity="0.85"/>
        <text x="245" y="73" fill="white">♉</text>

        <!-- ♊ Gemini 60° -->
        <rect x="288" y="114" width="30" height="30" rx="7" fill="#7c3aed" opacity="0.85"/>
        <text x="303" y="129" fill="white">♊</text>

        <!-- ♋ Cancer 90° -->
        <rect x="308" y="155" width="30" height="30" rx="7" fill="#7c3aed" opacity="0.85"/>
        <text x="323" y="170" fill="white">♋</text>

        <!-- ♌ Leo 120° -->
        <rect x="288" y="196" width="30" height="30" rx="7" fill="#7c3aed" opacity="0.85"/>
        <text x="303" y="211" fill="white">♌</text>

        <!-- ♍ Virgo 150° -->
        <rect x="230" y="252" width="30" height="30" rx="7" fill="#7c3aed" opacity="0.85"/>
        <text x="245" y="267" fill="white">♍</text>

        <!-- ♎ Libra 180° -->
        <rect x="155" y="304" width="30" height="30" rx="7" fill="#7c3aed" opacity="0.85"/>
        <text x="170" y="319" fill="white">♎</text>

        <!-- ♏ Scorpio 210° -->
        <rect x="80"  y="252" width="30" height="30" rx="7" fill="#7c3aed" opacity="0.85"/>
        <text x="95"  y="267" fill="white">♏</text>

        <!-- ♐ Sagittarius 240° -->
        <rect x="22"  y="196" width="30" height="30" rx="7" fill="#7c3aed" opacity="0.85"/>
        <text x="37"  y="211" fill="white">♐</text>

        <!-- ♑ Capricorn 270° -->
        <rect x="2"   y="155" width="30" height="30" rx="7" fill="#7c3aed" opacity="0.85"/>
        <text x="17"  y="170" fill="white">♑</text>

        <!-- ♒ Aquarius 300° -->
        <rect x="22"  y="114" width="30" height="30" rx="7" fill="#7c3aed" opacity="0.85"/>
        <text x="37"  y="129" fill="white">♒</text>

        <!-- ♓ Pisces 330° -->
        <rect x="80"  y="58"  width="30" height="30" rx="7" fill="#7c3aed" opacity="0.85"/>
        <text x="95"  y="73"  fill="white">♓</text>

    </g>

    <!-- ── Curved sign Master Shankar ji s on mid arc r=124 ── -->
    <defs>
        <path id="zv4-a" d="M 170,46  A 124,124 0 0,1 277,109"/>
        <path id="zv4-b" d="M 277,109 A 124,124 0 0,1 294,231"/>
        <path id="zv4-c" d="M 294,231 A 124,124 0 0,1 218,308"/>
        <path id="zv4-d" d="M 218,310 A 124,124 0 0,1 46,231"/>
        <path id="zv4-e" d="M 46,231  A 124,124 0 0,1 63,109"/>
        <path id="zv4-f" d="M 63,109  A 124,124 0 0,1 170,46"/>
    </defs>
    <g fill="#c05010" font-family="Georgia,serif" font-size="8.5" font-style="italic" opacity="0.8">
        <text><textPath href="#zv4-a" startOffset="10%">Aries · Taurus</textPath></text>
        <text><textPath href="#zv4-b" startOffset="8%">Gemini · Cancer</textPath></text>
        <text><textPath href="#zv4-c" startOffset="10%">Leo · Virgo</textPath></text>
        <text><textPath href="#zv4-d" startOffset="8%">Libra · Scorpio</textPath></text>
        <text><textPath href="#zv4-e" startOffset="5%">Sagittarius · Capricorn</textPath></text>
        <text><textPath href="#zv4-f" startOffset="8%">Aquarius · Pisces</textPath></text>
    </g>

</svg>
    <?php return ob_get_clean();
}

/* Card data */
$services = [
    ['href'=>'love-back.php',           'img'=>'love-back.jpg',          'alt'=>'Get Your Ex Love Back',   'sub'=>'Get Your Ex',   'title'=>'Love Back',          'desc'=>'Powerful astrology solutions to reunite with your lost love and rebuild your relationship.'],
    ['href'=>'psychic-reading.php',     'img'=>'psychic-reading.jpg',    'alt'=>'Psychic Reading',         'sub'=>'Psychic',       'title'=>'Reading',            'desc'=>'Get accurate insights about your past, present, and future through expert psychic reading.'],
    ['href'=>'spiritual-healing.php',   'img'=>'spiritual-healing.jpg',  'alt'=>'Spiritual Healing',       'sub'=>'Spiritual',     'title'=>'Healing',            'desc'=>'Balance your energy, remove negativity, and restore inner peace through spiritual healing.'],
    ['href'=>'marriage-problem.php',    'img'=>'love-marriage.jpg',      'alt'=>'Love Marriage Problem',   'sub'=>'Love',          'title'=>'Marriage Problem',   'desc'=>'Resolve love and marriage issues with expert astrological guidance and remedies.'],
    ['href'=>'black-magic-removal.php', 'img'=>'black-magic-removal.jpg','alt'=>'Black Magic Removal',     'sub'=>'Black Magic',   'title'=>'Removal',            'desc'=>'Remove negative energy and black magic effects with powerful spiritual protection methods.'],
    ['href'=>'career-guidance.php',     'img'=>'career-guidence.jpg',    'alt'=>'Career Guidance',         'sub'=>'Career',        'title'=>'Guidance',           'desc'=>'Get expert career advice and unlock growth opportunities with astrology-based insights.'],
    ['href'=>'family-problems.php',     'img'=>'family-problems.jpg',    'alt'=>'Family Problems',         'sub'=>'Family',        'title'=>'Problems',           'desc'=>'Restore harmony and solve family conflicts with effective astrological solutions.'],
    ['href'=>'business-growth.php',     'img'=>'business-growth.jpg',    'alt'=>'Business Growth',         'sub'=>'Business',      'title'=>'Growth',             'desc'=>'Boost your business success with strategic astrology guidance and financial insights.'],
    ['href'=>'health-solutions.php',    'img'=>'health-solutions.jpg',   'alt'=>'Health Solutions',        'sub'=>'Health',        'title'=>'Solutions',          'desc'=>'Improve your physical and mental well-being through holistic astrology healing solutions.'],
];
?>

<section class="ak-services-section">

    <div class="akf-heading">
        <h2>Transforming Lives Through<br>Ancient Spiritual Wisdom</h2>
        <p>Powerful remedies and trusted solutions for love, career, and life —
           backed by generations of astrological expertise.</p>
    </div>

    <div class="ak-services-container">

        <?php foreach ($services as $s): ?>
        <a href="<?= $s['href'] ?>" class="ak-service-card">

            <!-- Pill image -->
            <div class="ak-img-box">
                <img src="images/<?= $s['img'] ?>"
                     alt="<?= $s['alt'] ?>"
                     width="220" height="360"
                     loading="lazy" decoding="async">
                <div class="ak-hover-content">
                    <p><?= $s['desc'] ?></p>
                </div>
            </div>

            <!-- Wheel + orange circle wrapper -->
            <div class="ak-chakra-wrap">
                <!-- Rotating wheel only -->
                <div class="ak-chakra-bg">
                    <?php echo ak_zodiac_wheel(); ?>
                </div>
                <!-- Static orange circle — sits centered in wrapper, does NOT rotate -->
                <div class="ak-service-overlay">
                    <span><?= $s['sub'] ?></span>
                    <h3><?= $s['title'] ?></h3>
                </div>
            </div>

        </a>
        <?php endforeach; ?>

    </div>

</section>

<link rel="stylesheet" href="css/services-card.css">
<script src="js/services-card.js" defer></script>