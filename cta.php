<?php include 'astrologer-data.php'; ?>

<?php
// Prepare WhatsApp link (remove + and spaces just in case)
$whatsapp_number = preg_replace('/[^0-9]/', '', $astrologer['phone_raw']);
$whatsapp_message = urlencode("Hello " . $astrologer['brand'] . ", I would like to get a consultation.");
$whatsapp_link = "https://wa.me/" . $whatsapp_number . "?text=" . $whatsapp_message;
?>

<section class="akcta-section">

    <div class="akcta-container">

        <!-- CTA 1 (WhatsApp) -->
        <div class="akcta-card">
            <div class="akcta-left">
                <div class="akcta-icon">💬</div>
                <div>
                    <p>Chat on WhatsApp with <?php echo $astrologer['brand']; ?></p>
                    <h4><?php echo $astrologer['phone_display']; ?></h4>
                </div>
            </div>

            <a href="<?php echo $whatsapp_link; ?>" target="_blank" class="akcta-btn">
                Chat Now
            </a>
        </div>

        <!-- CTA 2 (Call) -->
        <div class="akcta-card">
            <div class="akcta-left">
                <div class="akcta-icon">📞</div>
                <div>
                    <p>Call <?php echo $astrologer['brand']; ?></p>
                    <h4><?php echo $astrologer['phone_display']; ?></h4>
                </div>
            </div>

            <a href="tel:<?php echo $astrologer['phone_raw']; ?>" class="akcta-btn">
                Call Now
            </a>
        </div>

    </div>

</section>

<link rel="stylesheet" href="css/cta.css">