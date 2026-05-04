document.addEventListener("DOMContentLoaded", () => {

    /* ── HAMBURGER / MOBILE MENU ── */
    const ham     = document.getElementById("akHamburger");
    const menu    = document.getElementById("akMenu");
    const overlay = document.getElementById("akOverlay");

    if (ham && menu && overlay) {
        ham.addEventListener("click", () => {
            ham.classList.toggle("active");
            menu.classList.toggle("active");
            overlay.classList.toggle("active");
        });

        overlay.addEventListener("click", () => {
            ham.classList.remove("active");
            menu.classList.remove("active");
            overlay.classList.remove("active");
        });
    }

    /* ── PAGE DETECTION ── */
    /*
     * Checks the current filename:
     *   - "index.php" or "/" → homepage → transparent header
     *   - anything else     → inner page → solid dark header immediately
     *
     * The class `ak-inner-page` is added to `.ak-header-scope` wrapper.
     */
    const scope    = document.querySelector(".ak-header-scope");
    const pagePath = window.location.pathname;
    const isHome   = pagePath === "/" ||
                     pagePath.endsWith("/index.php") ||
                     pagePath.endsWith("/index.html") ||
                     pagePath === "";

    if (scope && !isHome) {
        scope.classList.add("ak-inner-page");
    }

    /* ── SCROLL SHRINK (homepage only, inner pages already solid) ── */
    const header = document.getElementById("akHeader");

    if (header) {
        const onScroll = () => {
            header.classList.toggle("shrink", window.scrollY > 50);
        };
        window.addEventListener("scroll", onScroll, { passive: true });
        onScroll(); // run once on load in case page is pre-scrolled
    }

});