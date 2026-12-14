
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>STUDIROOM | Your Campus Study Space</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

<!-- LENIS SMOOTH SCROLL -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lenis@1.3.30/dist/lenis.css">

</head>

<body>

    <!-- NAVIGATION -->
    <header class="navbar">

        <a href="index.php" class="logo">
            STUDIROOM<span>.</span>
        </a>

      <nav class="nav-links" id="navLinks">
    <a href="index.php" class="active">Home</a>
    <a href="explore.php">Explore</a>
    <a href="#about">About</a>
</nav>

       <div class="nav-action">

    <button type="button" id="theme-toggle" class="theme-toggle">
        <span class="theme-icon">☾</span>
        <span class="theme-text">Dark</span>
    </button>

    <a href="auth/login.php" class="login-link">Log in</a>
    <a href="auth/register.php" class="nav-button">Get Started</a>

</div>

        <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation">
            ☰
        </button>

    </header>


    <!-- HERO -->
    <main>

        <section class="hero">
            <div id="vanta-net"></div>

            <div class="hero-content">

                <div class="eyebrow">
                    <span></span>
                    A SPACE FOR EVERY IDEA
                </div>

                <h1>
                    Find your space.<br>
                    <em>Focus better.</em>
                </h1>

                <p class="hero-description">
                    Whether it's a quiet study session or a
                    productive group discussion, find a place
                    that works for you.
                </p>

                <div class="hero-actions">

                    <a href="explore.php" class="primary-button">
                        Explore Seats <span>↗</span>
                    </a>

                    <a href="#about" class="secondary-button">
                        Discover More
                    </a>

                </div>

                <div class="hero-note">
                    <span class="note-dot"></span>
                    Your campus space, made easier.
                </div>

            </div>


            <div class="hero-image">

                <img
                    src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=1200"
                    alt="Comfortable study and working space"
                >

                <div class="image-label">

                    <span class="label-icon">✦</span>

                    <div>
                        <strong>A little room for big ideas.</strong>
                        <small>Make your time count.</small>
                    </div>

                </div>

            </div>

        </section>


        <!-- ABOUT -->
        <section class="about-section" id="about">

            <div class="section-heading">

                <div>
                    <p class="section-label">THE STUDIROOM EXPERIENCE</p>

                    <h2>
                        More than just<br>
                        a place to sit.
                    </h2>
                </div>

                <p class="section-description">
                    A simpler way to find a comfortable space
                    for studying, working, and connecting
                    with the people around you.
                </p>

            </div>


            <div class="feature-grid">

                <article class="feature-card">

                    <span class="feature-number">01</span>

                    <div class="feature-icon">⌕</div>

                    <h3>Find Your Spot</h3>

                    <p>
                        Explore available seating areas and
                        choose the space that suits your needs.
                    </p>

                </article>


                <article class="feature-card featured-card">

                    <span class="feature-number">02</span>

                    <div class="feature-icon">◷</div>

                    <h3>Easy Reservation</h3>

                    <p>
                        Choose your preferred date and time
                        through a simple reservation process.
                    </p>

                </article>


                <article class="feature-card">

                    <span class="feature-number">03</span>

                    <div class="feature-icon">✧</div>

                    <h3>Stay Organized</h3>

                    <p>
                        Keep track of your reservations and
                        manage your study schedule easily.
                    </p>

                </article>

            </div>

        </section>


        <!-- CALL TO ACTION -->
        <section class="cta-section">

            <div>
                <p class="section-label">YOUR NEXT SESSION</p>

                <h2>
                    A good place can<br>
                    make a difference.
                </h2>
            </div>

            <a href="explore.php" class="cta-button">
                Find Your Seat ↗
            </a>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="footer">

        <a href="index.php" class="logo">
            STUDIROOM<span>.</span>
        </a>

        <p>Made for better campus experiences.</p>

        <span>© 2026 STUDIROOM UNIVERSITAS GUNADARMA. All rights reserved.</span>

    </footer>


    <!-- GSAP -->
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js"></script>

<!-- GSAP SCROLLTRIGGER -->
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js"></script>

<!-- STUDIROOM JAVASCRIPT -->
<script src="assets/js/script.js"></script>

<!-- MOTION -->
<script type="module" src="assets/js/motion-effects.js"></script>

<!-- THREE.JS: DEPENDENCY VANTA -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r134/three.min.js"></script>

<!-- VANTA NET EFFECT -->
<script src="https://cdn.jsdelivr.net/npm/vanta@0.5.24/dist/vanta.net.min.js"></script>

<!-- STUDIROOM VANTA INITIALIZATION -->
<script src="assets/js/vanta-bg.js"></script>

</body>
</html>
