<?php
$testimonials = [
    [
        "name" => "Devon Manning",
        "text" => "I was struggling to secure employment until I consulted Master Shankar ji. His remedies helped me land a great job.",
        "img" => "https://randomuser.me/api/portraits/men/32.jpg"
    ],
    [
        "name" => "Tara Mishra",
        "text" => "I was going through a breakup and found emotional healing and guidance that helped me move forward.",
        "img" => "https://randomuser.me/api/portraits/women/44.jpg"
    ],
    [
        "name" => "Rahul Verma",
        "text" => "My business improved drastically after following the remedies. Truly life-changing experience.",
        "img" => "https://randomuser.me/api/portraits/men/45.jpg"
    ],
];
?>

<section class="atk-testimonials">

    <div class="atk-heading">
        <h2>Real Experiences & Transformations</h2>
        <p>See how people found clarity, healing, and success through our astrology guidance.</p>
    </div>

    <div class="atk-wrapper">

        <button class="atk-btn atk-left">&#10094;</button>

        <div class="atk-track" id="atkTrack">
            <?php foreach($testimonials as $t): ?>
                <div class="atk-card">

                    <div class="atk-avatar">
                        <img src="<?= $t['img'] ?>" alt="<?= $t['name'] ?>">
                        <h4><?= $t['name'] ?></h4>
                        <div class="atk-stars">★★★★★</div>
                    </div>

                    <div class="atk-content">
                        <p><?= $t['text'] ?></p>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>

        <button class="atk-btn atk-right">&#10095;</button>

    </div>

</section>

<link rel="stylesheet" href="css/testimonials.css">
<script src="js/testimonials.js"></script>