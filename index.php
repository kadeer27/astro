<?php
$pageTitle = "Best Astrologer | Love, Marriage & Career Solutions";
$metaDescription = "Get accurate astrology solutions for love, marriage, career, and life problems. Trusted astrologer with proven remedies and guidance.";
?>
<!DOCTYPE html>
<html lang="en">
<head>

    <!-- BASIC -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO -->
    <title><?php echo $pageTitle; ?></title>
    <meta name="description" content="<?php echo $metaDescription; ?>">
    <meta name="robots" content="index, follow">

    <!-- OPEN GRAPH -->
    <meta property="og:title" content="<?php echo $pageTitle; ?>">
    <meta property="og:description" content="<?php echo $metaDescription; ?>">
    <meta property="og:type" content="website">

    <!-- FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- 🔥 GLOBAL SCROLL FIX CSS -->
    <style>
        html, body {
            margin: 0;
            padding: 0;
            max-width: 100%;
            overflow-x: hidden; /* 🔥 MAIN FIX */
        }

        /* Prevent any element from breaking layout */
        * {
            box-sizing: border-box;
        }

        /* Sections safety */
        section {
            max-width: 100%;
            overflow-x: hidden;
        }
    </style>

    <!-- PRELOAD -->
    <link rel="preload" as="image" href="images/chakra.png">

</head>

<body>

<?php include 'header.php'; ?>
<?php include 'hero.php'; ?>
<?php include 'about-astrologer.php'; ?>
<?php include 'services-card.php'; ?>
<?php include 'generations.php'; ?>
<?php include 'why-us.php'; ?>
<?php include 'location-section.php'; ?>
<?php include 'cta.php'; ?>
<?php include 'testimonials.php'; ?>
<?php include 'footer.php'; ?>

</body>
</html>