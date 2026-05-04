<?php
include 'astrologer-data.php';

/* ================= SEO ================= */
$pageTitle = "Astrology Blog – Love, Career & Spiritual Guidance | " . $astrologer['brand'];

$metaDescription = "Read expert astrology blogs by " . $astrologer['brand'] . " on love problems, career guidance, spiritual healing, and life solutions. Get tips, remedies, and insights.";

$canonicalURL = $astrologer['website'] . "/blog.php";

/* ================= BLOG DATA ================= */
$blogs = [
    [
        "title" => "How to Get Your Ex Love Back Fast",
        "desc" => "Learn powerful astrology tips and remedies to reconnect with your lost love and rebuild your relationship.",
        "image" => "images/love-back.jpg",
        "link" => "love-back.php"
    ],
    [
        "title" => "Signs of Negative Energy and How to Remove It",
        "desc" => "Discover common signs of black magic or negative energy and how astrology can help remove it safely.",
        "image" => "images/black-magic-removal.jpg",
        "link" => "black-magic-removal.php"
    ],
    [
        "title" => "Top Astrology Tips for Career Success",
        "desc" => "Struggling in your career? Learn how astrology can guide you toward job success and financial stability.",
        "image" => "images/career-guidence.jpg",
        "link" => "career-problem.php"
    ],
    [
        "title" => "How to Solve Marriage Problems Quickly",
        "desc" => "Understand the real causes of marriage conflicts and how to restore love and harmony.",
        "image" => "images/love-marriage.jpg",
        "link" => "marriage-problem.php"
    ],
    [
        "title" => "Spiritual Healing for Stress and Anxiety",
        "desc" => "Learn how spiritual healing helps reduce stress and bring peace into your life.",
        "image" => "images/spiritual-healing.jpg",
        "link" => "spiritual-healing.php"
    ],
    [
        "title" => "Psychic Reading: Know Your Future Clearly",
        "desc" => "Get insights into your future, love life, and career through accurate psychic reading.",
        "image" => "images/psychic-reading.jpg",
        "link" => "psychic-reading.php"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">   
<link href="css/blog.css" rel="stylesheet">

<title><?php echo $pageTitle; ?></title>
<meta name="description" content="<?php echo $metaDescription; ?>">
<meta name="robots" content="index, follow">

<link rel="canonical" href="<?php echo $canonicalURL; ?>">

<!-- OG -->
<meta property="og:title" content="<?php echo $pageTitle; ?>">
<meta property="og:description" content="<?php echo $metaDescription; ?>">
<meta property="og:image" content="<?php echo $astrologer['image']; ?>">

<link rel="stylesheet" href="css/blog.css">

</head>

<body>

<?php include 'header.php'; ?>

<!-- HERO -->
<section class="blog-hero">
    <h1>Astrology Blog & Insights</h1>
    <p>Expert guidance on love, career, spirituality, and life solutions by <?php echo $astrologer['brand']; ?></p>
</section>

<!-- BLOG GRID -->
<section class="blog-section">
<div class="blog-container">

<?php foreach($blogs as $blog): ?>
    <div class="blog-card">
        <img src="<?php echo $blog['image']; ?>" alt="<?php echo $blog['title']; ?>">
        <div class="blog-content">
            <h3><?php echo $blog['title']; ?></h3>
            <p><?php echo $blog['desc']; ?></p>
            <a href="<?php echo $blog['link']; ?>" class="blog-btn">Read More</a>
        </div>
    </div>
<?php endforeach; ?>

</div>
</section>

<?php include 'cta.php'; ?>
<?php include 'footer.php'; ?>

</body>
</html>