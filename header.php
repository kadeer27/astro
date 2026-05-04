<?php
if (!isset($astrologer)) {
    include 'astrologer-data.php';
}
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="css/header.css">

<div class="ak-header-scope">

<header class="ak-header" id="akHeader">

    <!-- TOP BAR -->
    <div class="ak-top">

        <!-- HAMBURGER -->
        <div class="ak-hamburger" id="akHamburger" aria-label="Open Menu">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <!-- LEFT PILL -->
        <div class="ak-pill ak-left-pill">
            <span class="ak-pill-icon">
                <i class="fa-solid fa-phone"></i>
            </span>
            <span class="ak-pill-text">
                Click To Call :&nbsp;
                <a href="tel:<?= htmlspecialchars($astrologer['phone_raw']); ?>">
                    <?= htmlspecialchars($astrologer['phone_display']); ?>
                </a>
            </span>
        </div>

        <!-- CENTER LOGO (TRIO) -->
        <div class="ak-logo">

            <img 
                src="https://i.pinimg.com/736x/54/dd/bd/54ddbde5dffe976de6a92defdf67c47f.jpg"
                alt="Vinayaka"
                class="ak-side-img"
            >

            <a href="index.php">
                <img
                    src="<?= htmlspecialchars($astrologer['logo']); ?>"
                    alt="<?= htmlspecialchars($astrologer['brand']); ?>"
                    class="ak-main-logo"
                >
            </a>

            <img 
                src="https://i.pinimg.com/1200x/bb/e5/85/bbe585e9515d84a10cce51eca8920d54.jpg"
                alt="Kalimata"
                class="ak-side-img"
            >

        </div>

        <!-- RIGHT GROUP -->
        <div class="ak-right-group">

            <img 
                src="images/all-religion.png"
                alt="All Religions"
                class="ak-religion-img"
            >

            <div class="ak-pill ak-right-pill">
                <span class="ak-pill-icon">
                    <i class="fa-solid fa-envelope"></i>
                </span>
                <span class="ak-pill-text">
                    <?= !empty($astrologer['email']) 
                        ? htmlspecialchars($astrologer['email']) 
                        : 'Contact Us'; ?>
                </span>
            </div>

        </div>

        <!-- MOBILE CALL BUTTON -->
        <a href="tel:<?= htmlspecialchars($astrologer['phone_raw']); ?>" class="ak-call-icon">
            Call Now
        </a>

    </div>

    <!-- DIVIDER -->
    <div class="ak-divider"></div>

    <!-- NAV -->
    <div class="ak-nav">

        <div class="ak-menu">
            <a href="index.php">Home</a>
            <a href="about-us.php">About Us</a>
            <a href="services.php">Service We Provide</a>
        </div>

        <div class="ak-menu">
            <a href="locations.php">Locations</a>
            <a href="contact.php">Contact Us</a>
            <a href="blog.php">Astrology Insights</a>

            <a href="blog.php" class="ak-icon-btn" aria-label="Astrology Insights">
                <i class="fa-solid fa-pen-to-square"></i>
            </a>
        </div>

    </div>

    <!-- MOBILE MENU -->
    <div class="ak-mobile-menu" id="akMenu">
        <a href="index.php">Home</a>
        <a href="about-us.php">About Us</a>
        <a href="services.php">Service We Provide</a>
        <a href="locations.php">Locations</a>
        <a href="contact.php">Contact Us</a>
        <a href="blog.php">Astrology Insights</a>
    </div>

    <div class="ak-overlay" id="akOverlay"></div>

</header>
</div>

<script src="js/header.js"></script>