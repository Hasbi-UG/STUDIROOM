
// Mobile Navigation
const menuToggle = document.getElementById('menuToggle');
const navLinks = document.getElementById('navLinks');

if (menuToggle && navLinks) {
    menuToggle.addEventListener('click', () => {
        navLinks.classList.toggle('show');
    });
}

// Explore Search and Filter
const searchInput = document.getElementById('searchInput');
const filterButtons = document.querySelectorAll('.filter-btn');
const spaceCards = document.querySelectorAll('.space-card');
const resultCount = document.getElementById('resultCount');
const emptyState = document.getElementById('emptyState');

let selectedCategory = 'all';

function filterSpaces() {
    if (!searchInput) return;

    const keyword = searchInput.value.toLowerCase();
    let visibleCount = 0;

    spaceCards.forEach(card => {
        const name = (card.dataset.name || '').toLowerCase();
        const category = card.dataset.category || '';

        const matchesName = name.includes(keyword);
        const matchesCategory =
            selectedCategory === 'all' ||
            category.split(' ').includes(selectedCategory);

        const visible = matchesName && matchesCategory;

        card.style.display = visible ? '' : 'none';

        if (visible) visibleCount++;
    });

    if (resultCount) {
        resultCount.textContent = `${visibleCount} spaces found`;
    }

    if (emptyState) {
        emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
    }
}

if (searchInput) {
    searchInput.addEventListener('input', filterSpaces);
}

filterButtons.forEach(button => {
    button.addEventListener('click', () => {
        filterButtons.forEach(item => item.classList.remove('active'));

        button.classList.add('active');
        selectedCategory = button.dataset.filter;

        filterSpaces();
    });
});


// =====================================
// STUDIROOM - SHOW / HIDE PASSWORD
// =====================================

document.querySelectorAll('[data-toggle-password]').forEach(button => {
    button.addEventListener('click', function () {
        const inputId = this.dataset.togglePassword;
        const passwordInput = document.getElementById(inputId);

        if (!passwordInput) return;

        const isHidden = passwordInput.type === 'password';

        passwordInput.type = isHidden ? 'text' : 'password';

        this.textContent = isHidden ? 'Sembunyikan' : 'Lihat';
        this.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
        this.setAttribute(
            'aria-label',
            isHidden ? 'Sembunyikan password' : 'Lihat password'
        );
    });
});

// =========================
// STUDIROOM DARK MODE
// =========================


// =====================================
// STUDIROOM - DARK MODE
// =====================================

// Mengambil tombol Dark Mode
const themeButton = document.getElementById('theme-toggle');

// Mengambil tema yang tersimpan di browser
const savedTheme = localStorage.getItem('studiroom-theme') || 'light';

// Menerapkan tema saat halaman dibuka
document.documentElement.setAttribute('data-theme', savedTheme);

// Mengatur tulisan pada tombol
function updateThemeButton() {
    if (!themeButton) return;

    const currentTheme =
        document.documentElement.getAttribute('data-theme');

    if (currentTheme === 'dark') {
        themeButton.innerHTML = `
            <span class="theme-icon">☀</span>
            <span class="theme-text">Light</span>
        `;
    } else {
        themeButton.innerHTML = `
            <span class="theme-icon">☾</span>
            <span class="theme-text">Dark</span>
        `;
    }
}

// Menampilkan tulisan tombol
updateThemeButton();

// Mengganti tema ketika tombol diklik
if (themeButton) {
    themeButton.addEventListener('click', function () {

        const currentTheme =
            document.documentElement.getAttribute('data-theme');

        const newTheme =
            currentTheme === 'dark' ? 'light' : 'dark';

        document.documentElement.setAttribute('data-theme', newTheme);

        localStorage.setItem('studiroom-theme', newTheme);

        updateThemeButton();
    });
}


/* =====================================
   STUDIROOM - GSAP + SCROLLTRIGGER
===================================== */

if (typeof gsap !== "undefined" &&
    typeof ScrollTrigger !== "undefined") {

    // Aktifkan ScrollTrigger
    gsap.registerPlugin(ScrollTrigger);

    // Pilih judul yang akan dianimasikan
    const animatedHeadings = document.querySelectorAll(
        ".hero h1, .about-section h2, .cta-section h2"
    );

    animatedHeadings.forEach((heading) => {

        // Ambil teks asli
        const originalText = heading.textContent.trim();

        if (!originalText) return;

        // Siapkan teks untuk aksesibilitas
        heading.setAttribute("aria-label", originalText);
        heading.innerHTML = "";

        // Pecah judul menjadi kata
        const words = originalText.split(/\s+/);

        words.forEach((word, index) => {

            const wordSpan = document.createElement("span");

            wordSpan.textContent = word;
            wordSpan.style.display = "inline-block";
            wordSpan.style.marginRight = "0.22em";
            wordSpan.setAttribute("aria-hidden", "true");

            heading.appendChild(wordSpan);
        });

        // Ambil semua kata
        const wordElements = heading.querySelectorAll("span");

        // Animasi saat judul masuk layar
        gsap.fromTo(
            wordElements,
            {
                y: 28,
                opacity: 0
            },
            {
                y: 0,
                opacity: 1,
                duration: 0.7,
                stagger: 0.09,
                ease: "power3.out",

                scrollTrigger: {
                    trigger: heading,
                    start: "top 85%",
                    toggleActions: "play none none reverse"
                }
            }
        );
    });

    // Perbarui posisi ScrollTrigger setelah halaman dimuat
    window.addEventListener("load", () => {
        ScrollTrigger.refresh();
    });
}


/* =====================================
   STUDIROOM - LENIS SMOOTH SCROLL
===================================== */

if (typeof Lenis !== "undefined" &&
    typeof gsap !== "undefined" &&
    typeof ScrollTrigger !== "undefined") {

    // Buat smooth scrolling
    const lenis = new Lenis({
        autoRaf: false,
        duration: 1.1,
        smoothWheel: true
    });

    // Sinkronisasi Lenis dengan ScrollTrigger
    lenis.on("scroll", ScrollTrigger.update);

    // Hubungkan animasi Lenis dengan GSAP
    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });

    // Mengurangi lag pada animasi
    gsap.ticker.lagSmoothing(0);
}
