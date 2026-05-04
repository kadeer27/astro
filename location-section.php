<section class="akl-location-section">

    <div class="akl-heading">
        <h2>Spiritual Guidance & Astrology Services Across Canada</h2>
        <p>Click on your location to get personalized astrology guidance.</p>
    </div>

    <div class="akl-carousel">

        <!-- LEFT ARROW -->
        <button class="akl-arrow akl-left">&#10094;</button>

        <!-- TRACK -->
        <div class="akl-track" id="aklTrack">

            <!-- PROVINCES -->
            <a href="states.php?location=ontario" class="akl-item">
                <div class="akl-pin"><img src="images/ontario.webp"></div>
                <span>Ontario</span>
            </a>

            <a href="states.php?location=britishcolumbia" class="akl-item">
                <div class="akl-pin"><img src="images/british-columbia.webp"></div>
                <span>British Columbia</span>
            </a>

            <a href="states.php?location=alberta" class="akl-item">
                <div class="akl-pin"><img src="images/alberta.webp"></div>
                <span>Alberta</span>
            </a>

            <a href="states.php?location=quebec" class="akl-item">
                <div class="akl-pin"><img src="images/quebec.webp"></div>
                <span>Quebec</span>
            </a>

            <a href="states.php?location=manitoba" class="akl-item">
                <div class="akl-pin"><img src="images/manitoba.webp"></div>
                <span>Manitoba</span>
            </a>

            <a href="states.php?location=saskatchewan" class="akl-item">
                <div class="akl-pin"><img src="images/saskatchewan.webp"></div>
                <span>Saskatchewan</span>
            </a>

            <!-- CITIES -->
            <a href="states.php?location=toronto" class="akl-item">
                <div class="akl-pin"><img src="images/toronto.webp"></div>
                <span>Toronto</span>
            </a>

            <a href="states.php?location=vancouver" class="akl-item">
                <div class="akl-pin"><img src="images/vancouver.webp"></div>
                <span>Vancouver</span>
            </a>

            <a href="states.php?location=montreal" class="akl-item">
                <div class="akl-pin"><img src="images/montreal.webp"></div>
                <span>Montreal</span>
            </a>

            <a href="states.php?location=calgary" class="akl-item">
                <div class="akl-pin"><img src="images/calgary.webp"></div>
                <span>Calgary</span>
            </a>

            <a href="states.php?location=ottawa" class="akl-item">
                <div class="akl-pin"><img src="images/ottawa.webp"></div>
                <span>Ottawa</span>
            </a>

        </div>

        <!-- RIGHT ARROW -->
        <button class="akl-arrow akl-right">&#10095;</button>

    </div>

</section>

<script>
const track = document.getElementById('aklTrack');
const items = document.querySelectorAll('.akl-item');
const leftBtn = document.querySelector('.akl-left');
const rightBtn = document.querySelector('.akl-right');

const scrollAmount = 220;

/* arrows */
leftBtn.onclick = () => track.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
rightBtn.onclick = () => track.scrollBy({ left: scrollAmount, behavior: 'smooth' });

/* active highlight */
function updateActive() {
    let center = track.scrollLeft + track.offsetWidth / 2;
    items.forEach(item => {
        let box = item.offsetLeft + item.offsetWidth / 2;
        item.classList.toggle('active', Math.abs(center - box) < 100);
    });
}
track.addEventListener('scroll', updateActive);
window.onload = updateActive;

/* auto scroll */
let autoScroll = setInterval(() => {
    track.scrollBy({ left: scrollAmount, behavior: 'smooth' });
}, 3000);

/* stop on interaction */
track.addEventListener('mouseenter', () => clearInterval(autoScroll));
track.addEventListener('touchstart', () => clearInterval(autoScroll));

/* force redirect */
items.forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        window.location.href = this.getAttribute('href');
    });
});
</script>

<link rel="stylesheet" href="css/locations.css">