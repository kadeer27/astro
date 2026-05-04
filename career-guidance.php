<?php
include 'astrologer-data.php';

/* ================= SEO VARIABLES ================= */
$pageTitle = "Career Guidance Specialist – Choose Right Career Path | " . $astrologer['brand'];

$metaDescription = "Get expert career guidance and future direction with " . $astrologer['brand'] . ". With " . $astrologer['experience'] . " experience, receive accurate advice for job, business, and career success.";

$canonicalURL = $astrologer['website'] . "/career-guidance.php";

/* IMAGE PATH */
$imagePath = "images/career-guidence.jpg";
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo $pageTitle; ?></title>

<meta name="description" content="<?php echo $metaDescription; ?>">
<meta name="robots" content="index, follow">
<meta name="author" content="<?php echo $astrologer['brand']; ?>">

<link rel="canonical" href="<?php echo $canonicalURL; ?>">

<!-- OPEN GRAPH -->
<meta property="og:title" content="<?php echo $pageTitle; ?>">
<meta property="og:description" content="<?php echo $metaDescription; ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $canonicalURL; ?>">
<meta property="og:image" content="<?php echo $imagePath; ?>">

<!-- TWITTER -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo $pageTitle; ?>">
<meta name="twitter:description" content="<?php echo $metaDescription; ?>">
<meta name="twitter:image" content="<?php echo $imagePath; ?>">

<link rel="stylesheet" href="css/common-services.css">

</head>

<body>

<?php include 'header.php'; ?>

<section class="akpro">
<div class="akpro-container">

<!-- HERO -->
<div class="akpro-about">

<div class="akpro-img">
<img src="<?php echo $imagePath; ?>" alt="Career Guidance Expert <?php echo $astrologer['brand']; ?>">
</div>

<div class="akpro-content">
<h1>Career Guidance Specialist – Choose the Right Path for Success</h1>
<span class="akpro-line"></span>

<p>
Are you confused about your career path, job decisions, or future goals? <?php echo $astrologer['brand']; ?> is a trusted <strong>career guidance specialist</strong> with over <?php echo $astrologer['experience']; ?> of experience in helping individuals choose the right career direction and achieve success.
</p>

<p>
Choosing the right career is one of the most important decisions in life. Our <strong>career astrology guidance</strong> helps you understand your strengths, opportunities, and future potential based on your horoscope and planetary positions.
</p>

<p>
Whether you are a student, job seeker, or professional looking for growth, our expert guidance helps you make confident decisions and achieve long-term success.
</p>

<a href="tel:<?php echo $astrologer['phone_raw']; ?>" class="akpro-btn">
Call Now <?php echo $astrologer['phone_display']; ?>
</a>

</div>

</div>

<!-- SEO CONTENT -->
<div class="akpro-extra">

<h2>Accurate Career Guidance for Job, Business & Future Planning</h2>

<p>
Our <strong>career guidance services</strong> provide detailed insights into your future career path, job opportunities, business success, and financial growth. Using <strong>vedic astrology, horoscope analysis, and intuitive guidance</strong>, we help you make the right career decisions at the right time.
</p>

<p>
If you are facing obstacles in your career, our 
<a href="career-problem.php">career problem solutions</a> help remove challenges and improve growth.
</p>

<p>
If personal life is affecting your career decisions, our 
<a href="marriage-problem.php">marriage problem solutions</a> help restore balance.
</p>

<p>
For deeper clarity about your future, our 
<a href="psychic-reading.php">psychic reading services</a> provide accurate insights and direction.
</p>

<p>
With years of experience and accurate predictions, <?php echo $astrologer['brand']; ?> is known as a reliable <strong>career guidance expert</strong>. Our goal is to help you achieve success, stability, and confidence in your professional life.
</p>

</div>

<!-- SERVICES -->
<div class="akpro-services">

<h2>Related Astrology Services</h2>

<div class="akpro-grid">

<a href="love-back.php" class="akpro-card">
<h3>Love Back Solution</h3>
<p>Restore love and emotional connection.</p>
</a>

<a href="black-magic-removal.php" class="akpro-card">
<h3>Black Magic Removal</h3>
<p>Remove negative energy affecting your life.</p>
</a>

<a href="marriage-problem.php" class="akpro-card">
<h3>Marriage Problem Solution</h3>
<p>Resolve relationship conflicts.</p>
</a>

<a href="career-problem.php" class="akpro-card">
<h3>Career Problem Solution</h3>
<p>Fix job and career issues.</p>
</a>

<a href="spiritual-healing.php" class="akpro-card">
<h3>Spiritual Healing</h3>
<p>Restore balance and positivity.</p>
</a>

<a href="psychic-reading.php" class="akpro-card">
<h3>Psychic Reading</h3>
<p>Get insights about your future.</p>
</a>

</div>
</div>

<!-- FAQ -->
<div class="akpro-faq">

<h2>Frequently Asked Questions – Career Guidance</h2>

<div class="akpro-faq-item">
<h3>How can astrology help in career guidance?</h3>
<p>Astrology helps identify your strengths, suitable career paths, and timing for success.</p>
</div>

<div class="akpro-faq-item">
<h3>Can I choose the right career with astrology?</h3>
<p>Yes, astrology provides accurate direction based on your horoscope and planetary positions.</p>
</div>

<div class="akpro-faq-item">
<h3>Is career guidance accurate?</h3>
<p>Yes, with expert analysis, it provides valuable insights for making the right decisions.</p>
</div>

</div>

</div>
</section>

<?php include 'cta.php'; ?>
<?php include 'footer.php'; ?>

<script src="js/services.js"></script>

<!-- FAQ SCHEMA -->
<script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@type": "FAQPage",
 "mainEntity": [
  {
   "@type": "Question",
   "name": "How can astrology help in career guidance?",
   "acceptedAnswer": {
     "@type": "Answer",
     "text": "Astrology helps identify career path and success timing."
   }
  },
  {
   "@type": "Question",
   "name": "Can I choose the right career?",
   "acceptedAnswer": {
     "@type": "Answer",
     "text": "Yes, astrology provides direction based on horoscope."
   }
  }
 ]
}
</script>

<!-- SERVICE SCHEMA -->
<script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@type": "Service",
 "name": "Career Guidance",
 "provider": {
   "@type": "Person",
   "name": "<?php echo $astrologer['brand']; ?>"
 },
 "description": "Career guidance service to choose the right path and achieve success.",
 "areaServed": "Worldwide"
}
</script>

</body>
</html>