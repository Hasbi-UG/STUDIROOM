
/* =====================================
   STUDIROOM - PREMIUM VANTA NET
   CHAMPAGNE x CHARCOAL
===================================== */

document.addEventListener("DOMContentLoaded", function () {

    const hero = document.querySelector("#vanta-net");

    if (!hero || typeof VANTA === "undefined" || !VANTA.NET) {
        return;
    }

    const reduceMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches;

    const isMobile = window.innerWidth <= 600;

    if (reduceMotion || isMobile) {
        return;
    }

    // Warna berdasarkan tema
    function getVantaColors() {

        const isDark =
            document.documentElement.getAttribute("data-theme") === "dark";

        if (isDark) {
            return {
                backgroundColor: 0x191A1D,
                color: 0xC6AD82
            };
        }

        return {
            backgroundColor: 0xF3EEE5,
            color: 0xB69A72
        };
    }

    // Inisialisasi Vanta
    const effect = VANTA.NET({
        el: hero,

        mouseControls: true,
        touchControls: false,
        gyroControls: false,

        minHeight: 200,
        minWidth: 200,

        scale: 1,
        scaleMobile: 1,

        ...getVantaColors(),

        points: 10,
        maxDistance: 19,
        spacing: 17,

        showDots: true
    });

    window.studiroomVanta = effect;

    // Pantau perubahan Light/Dark Mode
    const themeObserver = new MutationObserver(function () {

        effect.setOptions(getVantaColors());

    });

    themeObserver.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ["data-theme"]
    });

    // Bersihkan saat halaman ditinggalkan
    window.addEventListener("pagehide", function () {

        themeObserver.disconnect();

        effect.destroy();

        window.studiroomVanta = null;

    }, { once: true });

});
