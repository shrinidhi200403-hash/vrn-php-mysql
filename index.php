
<?php

require_once __DIR__ . '/db.php';

/* ==========================================
   WEBSITE PAGES
========================================== */

$pages = [
    'home' => 'Home',
    'about' => 'About',
    'products' => 'Products',
    'customers' => 'Customers',
    'contact' => 'Contact'
];

$page = $_GET['page'] ?? 'home';

if (!is_string($page) || !isset($pages[$page])) {
    $page = 'home';
}


/* ==========================================
   PRODUCT CATEGORIES
========================================== */

$categories = [
    'machined_components' => 'Machined Components',
    'machinery' => 'Our Machinery',
    'precision_instruments' => 'Precision Instruments'
];


/* ==========================================
   COMPANY INFORMATION
========================================== */

$address = 'VRN Engineering, 137/1, A2B Om Sakthi Nagar, Chinnavedampatti, Coimbatore 641047, Tamil Nadu, India';

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?= e($pages[$page]) ?> | VRN Engineering
    </title>

    <meta
        name="description"
        content="VRN Engineering - Precision Engineering Components"
    >

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >


    <!-- ==========================================
         CSS CONNECTION WITH AUTOMATIC CACHE FIX
    =========================================== -->

    <?php

    $styles = [
        'index',
        'App',
        'About',
        'Customers',
        'Footer',
        'custom',
        'interactive',
        'professional',
        'Products',
        'ProductCard',
        'Contact'
    ];

    foreach ($styles as $css):

        $cssFile = 'css/' . $css . '.css';

        $cssPath = __DIR__ . '/' . $cssFile;

        $version = is_file($cssPath)
            ? filemtime($cssPath)
            : 1;

    ?>

        <link
            rel="stylesheet"
            href="<?= e($cssFile) ?>?v=<?= $version ?>"
        >

    <?php endforeach; ?>

</head>


<body>

<div class="website">


    <!-- ==========================================
         NAVIGATION BAR
    =========================================== -->

    <header class="header">

        <a class="brand" href="?page=home">

            <img
                class="logo"
                src="vrn-logo.png"
                alt="VRN Engineering"
            >

        </a>


        <nav
            class="navigation"
            id="main-navigation"
        >

            <?php foreach ($pages as $p => $label): ?>

                <a
                    href="?page=<?= e($p) ?>"
                    class="<?= $page === $p ? 'active' : '' ?>"
                    <?= $page === $p
                        ? 'aria-current="page"'
                        : '' ?>
                >

                    <?= e($label) ?>

                </a>

            <?php endforeach; ?>

        </nav>


        <!-- MOBILE MENU BUTTON -->

        <button
            type="button"
            class="menu-toggle"
            aria-label="Toggle navigation"
            aria-controls="main-navigation"
            aria-expanded="false"
        >

            ☰

        </button>

    </header>


    <!-- ==========================================
         MAIN WEBSITE CONTENT
    =========================================== -->

    <main>


        <!-- ==========================================
             HOME PAGE
        =========================================== -->

        <?php if ($page === 'home'): ?>


            <section class="hero interactive-hero royal-blue-hero">


                <!-- BACKGROUND EFFECTS -->

                <div
                    class="blue-background"
                    aria-hidden="true"
                ></div>

                <div
                    class="engineering-grid"
                    aria-hidden="true"
                ></div>

                <div
                    class="blue-diagonal diagonal-one"
                    aria-hidden="true"
                ></div>

                <div
                    class="blue-diagonal diagonal-two"
                    aria-hidden="true"
                ></div>

                <div
                    class="hero-glow glow-one"
                    aria-hidden="true"
                ></div>

                <div
                    class="hero-glow glow-two"
                    aria-hidden="true"
                ></div>

                <div
                    class="mouse-light"
                    aria-hidden="true"
                ></div>


                <!-- ENGINEERING GEAR -->

                <div
                    class="engineering-gear"
                    aria-hidden="true"
                >

                    <svg viewBox="0 0 200 200">

                        <g
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1"
                        >

                            <circle
                                cx="100"
                                cy="100"
                                r="75"
                            />

                            <circle
                                cx="100"
                                cy="100"
                                r="65"
                            />

                            <circle
                                cx="100"
                                cy="100"
                                r="50"
                            />

                            <circle
                                cx="100"
                                cy="100"
                                r="38"
                            />

                            <circle
                                cx="100"
                                cy="100"
                                r="25"
                            />

                            <g stroke-width="12">

                                <circle
                                    cx="100"
                                    cy="100"
                                    r="85"
                                    stroke-dasharray="18 15"
                                />

                            </g>

                        </g>

                    </svg>

                </div>


                <!-- HOME HERO CONTAINER -->

                <div class="hero-container">


                    <!-- LEFT SIDE CONTENT -->

                    <div class="hero-content">

                        <div class="hero-label">

                            ADVANCED PRECISION ENGINEERING

                            <span class="label-line"></span>

                        </div>


                        <h1>

                            Precision<br>

                            Engineering

                            <span class="highlight">

                                Components

                            </span>

                        </h1>


                        <h2 class="hero-tagline">

                            Engineering Precision.
                            Delivering Excellence.

                        </h2>


                        <p>

                            High precision components for
                            automotive and industrial
                            applications.

                        </p>


                        <!-- EXPLORE PRODUCTS BUTTON -->

                        <a
                            href="?page=products"
                            class="explore-button"
                        >

                            <span
                                class="button-light"
                                aria-hidden="true"
                            ></span>


                            <span class="button-text">

                                Explore Products

                            </span>


                            <span
                                class="button-arrow"
                                aria-hidden="true"
                            >

                                →

                            </span>

                        </a>


                        <!-- COMPANY CAPABILITIES -->

                        <div class="hero-capabilities">


                            <!-- HIGH PRECISION -->

                            <div class="capability">

                                <svg
                                    viewBox="0 0 48 48"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="3"
                                    aria-hidden="true"
                                >

                                    <circle
                                        cx="22"
                                        cy="26"
                                        r="18"
                                    />

                                    <circle
                                        cx="22"
                                        cy="26"
                                        r="10"
                                    />

                                    <path
                                        d="M22 26L43 5M32 5H43V16"
                                    />

                                </svg>

                                <span>

                                    High<br>Precision

                                </span>

                            </div>


                            <!-- RELIABLE MANUFACTURING -->

                            <div class="capability">

                                <svg
                                    viewBox="0 0 48 48"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="4"
                                    aria-hidden="true"
                                >

                                    <circle
                                        cx="24"
                                        cy="24"
                                        r="15"
                                    />

                                    <circle
                                        cx="24"
                                        cy="24"
                                        r="6"
                                    />

                                    <path d="
                                        M24 1V9
                                        M24 39V47
                                        M1 24H9
                                        M39 24H47
                                        M7 7L13 13
                                        M35 35L41 41
                                        M7 41L13 35
                                        M35 13L41 7
                                    "/>

                                </svg>

                                <span>

                                    Reliable<br>Manufacturing

                                </span>

                            </div>


                            <!-- INDUSTRY READY -->

                            <div class="capability">

                                <svg
                                    viewBox="0 0 48 48"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="3"
                                    aria-hidden="true"
                                >

                                    <path
                                        d="M24 3L45 15L24 27L3 15Z"
                                    />

                                    <path
                                        d="M3 24L24 36L45 24"
                                    />

                                    <path
                                        d="M3 33L24 45L45 33"
                                    />

                                </svg>

                                <span>

                                    Industry<br>Ready

                                </span>

                            </div>

                        </div>

                    </div>


                    <!-- RIGHT SIDE HERO IMAGE -->

                    <div
                        class="hero-visual"
                        id="heroVisual"
                    >

                        <div
                            class="image-blue-light"
                            aria-hidden="true"
                        ></div>


                        <div
                            class="image-frame"
                            id="heroFrame"
                        >

                            <div class="image-mask">

                                <img
                                    src="assets/hero.png"
                                    class="single-hero-image"
                                    alt="Precision CNC machining"
                                    fetchpriority="high"
                                >

                            </div>


                            <div
                                class="image-shine"
                                aria-hidden="true"
                            ></div>

                        </div>

                    </div>

                </div>


                <!-- ==========================================
                     METALLIC SILVER WAVES
                =========================================== -->

                <svg
                    class="hero-wave metallic-wave"
                    viewBox="0 0 1440 180"
                    preserveAspectRatio="none"
                    aria-hidden="true"
                >

                    <defs>

                        <linearGradient id="metalSilver">

                            <stop
                                offset="0%"
                                stop-color="#748895"
                            />

                            <stop
                                offset="25%"
                                stop-color="#ffffff"
                            />

                            <stop
                                offset="45%"
                                stop-color="#a7b7c3"
                            />

                            <stop
                                offset="65%"
                                stop-color="#ffffff"
                            />

                            <stop
                                offset="100%"
                                stop-color="#8498a5"
                            />

                        </linearGradient>


                        <linearGradient id="petrolWave">

                            <stop
                                offset="0%"
                                stop-color="#092837"
                            />

                            <stop
                                offset="55%"
                                stop-color="#175568"
                            />

                            <stop
                                offset="100%"
                                stop-color="#092837"
                            />

                        </linearGradient>

                    </defs>


                    <path
                        fill="url(#metalSilver)"
                        d="
                            M0 30
                            C350 190 480 20 780 100
                            S1150 0 1440 40
                            V180 H0Z
                        "
                    />


                    <path
                        fill="url(#petrolWave)"
                        d="
                            M0 65
                            C350 210 480 45 780 125
                            S1150 25 1440 65
                            V180 H0Z
                        "
                    />


                    <path
                        fill="url(#metalSilver)"
                        d="
                            M0 175
                            C450 195 700 110 950 55
                            S1250 20 1440 85
                            L1440 100
                            C1200 30 1100 45 950 75
                            S450 210 0 180Z
                        "
                    />

                </svg>

            </section>


        <!-- ==========================================
             ABOUT PAGE
        =========================================== -->

        <?php elseif ($page === 'about'): ?>


            <?php

            include __DIR__ . '/about.html';

            ?>


        <!-- ==========================================
             PRODUCTS PAGE
        =========================================== -->

        <?php elseif ($page === 'products'): ?>


            <?php

            if (isset($_GET['product'])) {

                include __DIR__ . '/product-details.php';

            } else {

                include __DIR__ . '/products.php';

            }

            ?>


        <!-- ==========================================
             CUSTOMERS PAGE
        =========================================== -->

        <?php elseif ($page === 'customers'): ?>


            <section class="customers-section">

                <div class="customers-overlay"></div>


                <div class="customers-container">


                    <!-- CUSTOMER PAGE HEADING -->

                    <div class="customers-heading">

                        <h1>Our Customers</h1>

                        <p>

                            Trusted by leading industries

                        </p>

                    </div>


                    <!-- CUSTOMER CARDS -->

                    <div class="customers-grid">


                        <?php

                        $customers = $pdo->query(
                            "SELECT *
                             FROM customer
                             WHERE is_active = 1
                             ORDER BY id"
                        );

                        foreach ($customers as $r):

                        ?>


                            <article class="customer-card">


                                <div class="customer-logo-box">

                                    <img
                                        class="customer-logo"
                                        src="media/<?= e($r['logo']) ?>"
                                        alt="<?= e($r['name']) ?>"
                                        loading="lazy"
                                    >

                                </div>


                                <h3>

                                    <?= e($r['name']) ?>

                                </h3>


                                <div class="customer-divider"></div>


                                <p class="customer-description">

                                    <?= e($r['description'] ?? '') ?>

                                </p>


                                <div class="customer-location">

                                    <?= e($r['location'] ?? '') ?>

                                </div>


                            </article>


                        <?php endforeach; ?>


                    </div>

                </div>

            </section>


        <!-- ==========================================
             NEW PROFESSIONAL CONTACT PAGE
        =========================================== -->

        <?php elseif ($page === 'contact'): ?>


            <?php

            include __DIR__ . '/contact.php';

            ?>


        <?php endif; ?>


    </main>


    <!-- ==========================================
         WEBSITE FOOTER
    =========================================== -->

    <footer class="vrn-footer">


        <div class="vrn-footer-main">


            <div class="vrn-footer-container">


                <!-- FOOTER BRAND AND LOGO -->

                <div class="vrn-footer-brand">


                    <img
                        class="vrn-footer-logo"
                        src="vrn-logo.png"
                        alt="VRN Engineering"
                    >


                    <p>

                        Engineering Precision.
                        Delivering Excellence.

                    </p>


                </div>


                <!-- QUICK LINKS -->

                <div class="vrn-footer-column">


                    <h3>Quick Links</h3>


                    <?php foreach ($pages as $p => $label): ?>


                        <p>

                            <a href="?page=<?= e($p) ?>">

                                <?= e($label) ?>

                            </a>

                        </p>


                    <?php endforeach; ?>


                </div>


                <!-- PRODUCT CATEGORY LINKS -->

                <div class="vrn-footer-column">


                    <h3>Our Products</h3>


                    <?php foreach ($categories as $key => $value): ?>


                        <p>

                            <a
                                href="?page=products&amp;category=<?= e($key) ?>"
                            >

                                <?= e($value) ?>

                            </a>

                        </p>


                    <?php endforeach; ?>


                </div>


                <!-- FOOTER CONTACT INFORMATION -->

                <div class="vrn-footer-column">


                    <h3>Contact Information</h3>


                    <p>

                        137/1, A2B Om Sakthi Nagar,
                        Chinnavedampatti,
                        Coimbatore - 641047.

                    </p>


                    <p>

                        <a href="tel:+919865303065">

                            +91 98653 03065

                        </a>

                    </p>


                    <p>

                        <a href="mailto:vrnpazhani@gmail.com">

                            vrnpazhani@gmail.com

                        </a>

                    </p>


                </div>


            </div>


        </div>


        <!-- COPYRIGHT SECTION -->

        <div class="vrn-footer-bottom">


            <p>

                &copy; <?= date('Y') ?> VRN Engineering.
                All Rights Reserved.

            </p>


        </div>


    </footer>


</div>


<!-- ==========================================
     MAIN JAVASCRIPT WITH CACHE FIX
=========================================== -->

<?php

$mainJs = __DIR__ . '/js/main.js';

$mainJsVersion = is_file($mainJs)
    ? filemtime($mainJs)
    : 1;

?>

<script
    src="js/main.js?v=<?= $mainJsVersion ?>"
    defer
></script>


</body>

</html>
