
<?php

require_once __DIR__ . '/db.php';

/* ==========================================
   PRODUCT CATEGORIES
========================================== */

$categories = [
    'machined_components' => 'Machined Components',
    'machinery' => 'Our Machinery',
    'precision_instruments' => 'Precision Instruments'
];


/* ==========================================
   CATEGORY IMAGES
========================================== */

$categoryImages = [
    'machined_components' => 'assets/category-components.jpg',
    'machinery' => 'assets/category-machinery.jpg',
    'precision_instruments' => 'assets/instruments/trimos-v5.png'
];


/* ==========================================
   CATEGORY ICONS
========================================== */

$categoryIcons = [

    'machined_components' => '
        <circle cx="24" cy="24" r="14"/>
        <circle cx="24" cy="24" r="6"/>
        <path d="
            M24 2V10
            M24 38V46
            M2 24H10
            M38 24H46
            M8 8L14 14
            M34 34L40 40
            M8 40L14 34
            M34 14L40 8
        "/>
    ',

    'machinery' => '
        <rect x="5" y="5" width="38" height="34" rx="3"/>
        <rect x="11" y="11" width="20" height="22"/>
        <path d="
            M35 12H39
            M35 18H39
            M24 11V23
            M18 23H30
            M9 39V45
            M39 39V45
        "/>
    ',

    'precision_instruments' => '
        <path d="M7 5H15V16H39V23H15V43H7Z"/>
        <path d="
            M15 29H33V36H15
            M22 16V21
            M29 16V21
            M36 16V21
        "/>
    '

];


/* ==========================================
   GET SELECTED CATEGORY
========================================== */

$cat = $_GET['category'] ?? '';

if (!is_string($cat) || !isset($categories[$cat])) {
    $cat = '';
}


/* ==========================================
   PRODUCT SEARCH
========================================== */

$search = $_GET['search'] ?? '';

$search = is_string($search)
    ? trim($search)
    : '';

?>


<?php if ($cat === ''): ?>


<!-- ==========================================
     MAIN PRODUCT CATEGORY PAGE
=========================================== -->

<section class="vrn-category-page">


    <!-- HERO BANNER -->

    <div class="category-hero">

        <div class="category-hero-content">

            <span class="category-hero-label">

                PRECISION ENGINEERING

            </span>

            <h1>Our Products</h1>

            <div class="category-gold-line"></div>

            <p>

                High-precision components, advanced machinery
                and reliable measurement solutions for
                industrial applications.

            </p>

        </div>


        <div class="category-hero-image">

            <img
                src="assets/hero.png"
                alt="Precision CNC Machining"
            >

        </div>

    </div>


    <!-- ==========================================
         THREE PRODUCT CATEGORY CARDS
    =========================================== -->

    <div class="category-showcase">

        <div class="category-showcase-grid">


            <?php foreach ($categories as $key => $label): ?>

                <?php

                $image = $categoryImages[$key];


                /* FALLBACK DATABASE IMAGE */

                if (!is_file(__DIR__ . '/' . $image)) {

                    $stmt = $pdo->prepare(
                        "SELECT image
                         FROM product
                         WHERE category = ?
                         AND is_active = 1
                         AND image IS NOT NULL
                         AND image != ''
                         ORDER BY display_order, id
                         LIMIT 1"
                    );

                    $stmt->execute([$key]);

                    $fallback = $stmt->fetchColumn();

                    $image = $fallback
                        ? 'media/' . $fallback
                        : 'assets/hero.png';

                }

                ?>


                <a
                    class="vrn-category-card"
                    href="index.php?page=products&amp;category=<?= e($key) ?>"
                    aria-label="Explore <?= e($label) ?>"
                >


                    <!-- CATEGORY IMAGE -->

                    <div class="category-card-image">

                        <img
                            src="<?= e($image) ?>"
                            alt="<?= e($label) ?>"
                            loading="lazy"
                        >

                        <div class="category-image-shine"></div>

                    </div>


                    <!-- CATEGORY BOTTOM CONTENT -->

                    <div class="category-card-bottom">


                        <div class="category-card-title">


                            <!-- CATEGORY ICON -->

                            <div class="category-card-icon">

                                <svg
                                    viewBox="0 0 48 48"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >

                                    <?= $categoryIcons[$key] ?>

                                </svg>

                            </div>


                            <!-- CATEGORY NAME -->

                            <h2>

                                <?= e($label) ?>

                            </h2>


                            <!-- DEFAULT ARROW -->

                            <span class="category-normal-arrow">

                                →

                            </span>

                        </div>


                        <!-- HOVER EXPLORE BUTTON -->

                        <div class="category-hover-action">

                            <span class="category-explore-button">

                                Explore Products

                                <span>→</span>

                            </span>

                        </div>

                    </div>

                </a>


            <?php endforeach; ?>


        </div>

    </div>


    <!-- ==========================================
         METALLIC SILVER AND GOLD WAVE
    =========================================== -->

    <svg
        class="category-metallic-wave"
        viewBox="0 0 1440 130"
        preserveAspectRatio="none"
        aria-hidden="true"
    >

        <defs>

            <linearGradient id="categorySilver">

                <stop offset="0%" stop-color="#8496a3"/>

                <stop offset="30%" stop-color="#ffffff"/>

                <stop offset="55%" stop-color="#b3c1cc"/>

                <stop offset="80%" stop-color="#f5f7f9"/>

                <stop offset="100%" stop-color="#8496a3"/>

            </linearGradient>


            <linearGradient id="categoryGold">

                <stop offset="0%" stop-color="#b68b43"/>

                <stop offset="50%" stop-color="#ffe3a2"/>

                <stop offset="100%" stop-color="#b68b43"/>

            </linearGradient>

        </defs>


        <path
            fill="url(#categorySilver)"
            d="
                M0 20
                C300 170 500 0 800 55
                S1200 120 1440 15
                V130 H0Z
            "
        />


        <path
            fill="url(#categoryGold)"
            d="
                M0 42
                C400 180 650 85 950 45
                S1250 35 1440 85
                V130 H0Z
            "
        />


        <path
            fill="#092837"
            d="
                M0 50
                C400 188 650 93 950 53
                S1250 43 1440 93
                V130 H0Z
            "
        />

    </svg>


</section>


<?php else: ?>


<?php

/* ==========================================
   GET PRODUCTS FROM MYSQL DATABASE
========================================== */

$sql = "
    SELECT *
    FROM product
    WHERE is_active = 1
    AND category = ?
";

$params = [$cat];


/* SEARCH FILTER */

if ($search !== '') {

    $sql .= "
        AND (
            name LIKE ?
            OR company LIKE ?
        )
    ";

    $params[] = '%' . $search . '%';

    $params[] = '%' . $search . '%';

}


$sql .= " ORDER BY display_order, id";


$stmt = $pdo->prepare($sql);

$stmt->execute($params);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<!-- ==========================================
     SELECTED CATEGORY PRODUCT LISTING
=========================================== -->

<section class="vrn-products">


    <!-- PRODUCT BANNER -->

    <div class="product-banner">

        <div class="product-banner-inner">


            <!-- BREADCRUMB -->

            <div class="product-breadcrumb">

                <a href="index.php?page=home">

                    Home

                </a>

                <span>/</span>

                <a href="index.php?page=products">

                    Products

                </a>

                <span>/</span>

                <span>

                    <?= e($categories[$cat]) ?>

                </span>

            </div>


            <div class="product-eyebrow">

                PRECISION ENGINEERING

            </div>


            <h1>

                <?= e($categories[$cat]) ?>

            </h1>

        </div>

    </div>


    <!-- ==========================================
         PRODUCT PAGE MAIN LAYOUT
    =========================================== -->

    <div class="product-layout">


        <!-- LEFT CATEGORY SIDEBAR -->

        <aside class="product-sidebar">


            <div class="sidebar-heading">

                PRODUCT CATEGORIES

            </div>


            <?php $number = 1; ?>


            <?php foreach ($categories as $key => $label): ?>


                <a
                    href="index.php?page=products&amp;category=<?= e($key) ?>"
                    class="category-link <?= $cat === $key ? 'selected' : '' ?>"
                >


                    <span class="category-number">

                        <?= str_pad(
                            (string) $number++,
                            2,
                            '0',
                            STR_PAD_LEFT
                        ) ?>

                    </span>


                    <span>

                        <?= e($label) ?>

                    </span>


                    <span class="category-arrow">

                        ›

                    </span>


                </a>


            <?php endforeach; ?>


            <!-- TECHNICAL SUPPORT -->

            <div class="sidebar-support">

                <span>VRN ENGINEERING</span>

                <h3>

                    Need Technical Assistance?

                </h3>

                <p>

                    Connect with our team for your
                    engineering requirements.

                </p>

                <a href="index.php?page=contact">

                    Contact Us →

                </a>

            </div>


        </aside>


        <!-- ==========================================
             RIGHT PRODUCT CONTENT
        =========================================== -->

        <div class="product-content">


            <!-- BACK TO CATEGORY BUTTON -->

            <a
                class="back-category-button"
                href="index.php?page=products"
            >

                ← Back to Categories

            </a>


            <!-- PRODUCT TOOLBAR -->

            <div class="product-toolbar">


                <div>

                    <h2>

                        <?= e($categories[$cat]) ?>

                    </h2>

                    <p>

                        <?= count($products) ?> products available

                    </p>

                </div>


                <!-- SEARCH FORM -->

                <form
                    method="get"
                    action="index.php"
                    class="product-search"
                >

                    <input
                        type="hidden"
                        name="page"
                        value="products"
                    >

                    <input
                        type="hidden"
                        name="category"
                        value="<?= e($cat) ?>"
                    >

                    <input
                        type="search"
                        name="search"
                        value="<?= e($search) ?>"
                        placeholder="Search products..."
                        aria-label="Search products"
                    >


                    <button
                        type="submit"
                        aria-label="Search"
                    >

                        <svg
                            viewBox="0 0 24 24"
                            width="20"
                            height="20"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >

                            <circle
                                cx="10.5"
                                cy="10.5"
                                r="6.5"
                            />

                            <path d="M16 16L21 21"/>

                        </svg>

                    </button>


                </form>


            </div>


            <!-- ==========================================
                 PRODUCT CARDS
            =========================================== -->

            <div class="vrn-product-grid">


                <?php foreach ($products as $product): ?>


                    <?php

                    $productUrl =
                        'index.php?page=products&product=' .
                        (int) $product['id'];

                    ?>


                    <article class="vrn-product-card">


                        <!-- PRODUCT IMAGE -->

                        <a
                            href="<?= e($productUrl) ?>"
                            class="product-image-link"
                        >


                            <span class="product-card-number">

                                VRN /

                                <?= str_pad(
                                    (string) $product['id'],
                                    3,
                                    '0',
                                    STR_PAD_LEFT
                                ) ?>

                            </span>


                            <img
                                src="media/<?= e($product['image']) ?>"
                                alt="<?= e($product['name']) ?>"
                                loading="lazy"
                            >


                        </a>


                        <!-- PRODUCT INFORMATION -->

                        <div class="product-card-body">


                            <span class="product-category-label">

                                <?= e($categories[$cat]) ?>

                            </span>


                            <h3>

                                <a href="<?= e($productUrl) ?>">

                                    <?= e($product['name']) ?>

                                </a>

                            </h3>


                            <p class="product-company">

                                <?= e($product['company'] ?? '') ?>

                            </p>


                        </div>


                        <!-- VIEW SPECIFICATIONS BUTTON -->

                        <a
                            href="<?= e($productUrl) ?>"
                            class="specification-button"
                        >

                            <span>

                                View Specifications

                            </span>

                            <span class="specification-arrow">

                                ↗

                            </span>

                        </a>


                    </article>


                <?php endforeach; ?>


            </div>


            <!-- ==========================================
                 NO PRODUCTS FOUND
            =========================================== -->

            <?php if (empty($products)): ?>


                <div class="empty-products">

                    <h3>No products found</h3>

                    <p>

                        Try searching with another keyword.

                    </p>

                    <a
                        href="index.php?page=products&amp;category=<?= e($cat) ?>"
                    >

                        Clear Search

                    </a>

                </div>


            <?php endif; ?>


        </div>


    </div>


</section>


<?php endif; ?>
