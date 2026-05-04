<?php
/* IMPORT DATA */
include 'locations-data.php';
include 'astrologer-data.php';

/* GET LOCATION */
$location = $_GET['location'] ?? 'ontario';
$location = strtolower($location);

/* LOCATION DATA */
$current = $locations[$location] ?? [
    "name" => "Canada",
    "img" => "images/default.jpg"
];

/* SEO */
$pageTitle = "Best Astrologer in ".$current['name']." | ".$astrologer['brand'];
$metaDescription = "Get expert astrology services in ".$current['name'].". Call ".$astrologer['phone_display']." for solutions.";
$canonicalURL = "https://yourdomain.com/states.php?location=".$location;
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= $pageTitle ?></title>
<meta name="description" content="<?= $metaDescription ?>">
<link rel="canonical" href="<?= $canonicalURL ?>">

<link rel="stylesheet" href="css/common-services.css">

</head>

<body>

<?php include 'header.php'; ?>

<section class="akpro">

    <div class="akpro-container">

        <!-- ABOUT -->
        <div class="akpro-about">

            <div class="akpro-img">
                <!-- LOCATION IMAGE -->
                <img src="<?= $current['img']; ?>" alt="<?= $current['name']; ?>">
            </div>

            <div class="akpro-content">

                <h1>
                    Best Astrologer in <?= $current['name']; ?>
                </h1>

                <span class="akpro-line"></span>

                <p>
                    <strong><?= $astrologer['brand']; ?></strong> provides trusted astrology services in 
                    <strong><?= $current['name']; ?></strong> for love, marriage, career, and life problems.
                </p>

                <p>
                    With <?= $astrologer['experience']; ?> of experience, we provide accurate predictions 
                    and effective solutions.
                </p>

                <p>
                    📍 <?= $astrologer['address']['street']; ?>, 
                    <?= $astrologer['address']['city']; ?>, 
                    <?= $astrologer['address']['state']; ?> 
                    <?= $astrologer['address']['postal']; ?>
                </p>

                <a href="tel:<?= $astrologer['phone_raw']; ?>" class="akpro-btn">
                    Call Now: <?= $astrologer['phone_display']; ?>
                </a>

            </div>

        </div>

        <!-- EXTRA -->
        <div class="akpro-extra">

            <h2>Astrology Services in <?= $current['name']; ?></h2>

            <p>
            <?= $astrologer['description']; ?> in <?= $current['name']; ?>.
            </p>

        </div>

        <!-- SERVICES -->
        <div class="akpro-services">

            <h2>Our Services</h2>

            <div class="akpro-grid">

                <a href="love-back.php" class="akpro-card">
                    <h3>Love Problem Solution</h3>
                </a>

                <a href="black-magic-removal.php" class="akpro-card">
                    <h3>Black Magic Removal</h3>
                </a>

                <a href="marriage-problem.php" class="akpro-card">
                    <h3>Marriage Solution</h3>
                </a>

                <a href="career-problem.php" class="akpro-card">
                    <h3>Career Guidance</h3>
                </a>

            </div>

        </div>

        <!-- FAQ -->
        <div class="akpro-faq">

            <h2>FAQ - <?= $current['name']; ?></h2>

            <div class="akpro-faq-item">
                <h3>How to contact astrologer in <?= $current['name']; ?>?</h3>
                <p>Call <?= $astrologer['phone_display']; ?> for instant consultation.</p>
            </div>

            <div class="akpro-faq-item">
                <h3>Is astrology effective?</h3>
                <p>Yes, astrology helps solve life problems with accurate predictions.</p>
            </div>

        </div>

    </div>

</section>

<?php include 'cta.php'; ?>
<?php include 'footer.php'; ?>

</body>
</html>