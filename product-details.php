
<?php

require_once __DIR__ . '/db.php';

// Get product ID
$id = filter_var(
    $_GET['product'] ?? 0,
    FILTER_VALIDATE_INT
);

// Product categories
$categories = [
    'machined_components' => 'Machined Components',
    'machinery' => 'Our Machinery',
    'precision_instruments' => 'Precision Instruments'
];

// Fetch product from database
$stmt = $pdo->prepare(
    "SELECT * FROM product
     WHERE id = ?
     AND is_active = 1"
);

$stmt->execute([$id ?: 0]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product):
?>

<section class="empty-products">

    <h2>Product Not Found</h2>

    <a href="index.php?page=products">
        Back to Products
    </a>

</section>

<?php else:

$category = $product['category'];

$categoryName = $categories[$category] ?? 'Products';

// Related products
$stmt = $pdo->prepare(
    "SELECT * FROM product
     WHERE category = ?
     AND id != ?
     AND is_active = 1
     ORDER BY display_order, id
     LIMIT 4"
);

$stmt->execute([
    $category,
    $product['id']
]);

$relatedProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<section class="product-details-page">

    <!-- Breadcrumb -->

    <div class="details-breadcrumb">

        <a href="index.php?page=home">Home</a>

        <span>/</span>

        <a href="index.php?page=products">Products</a>

        <span>/</span>

        <a href="index.php?page=products&amp;category=<?= e($category) ?>">
            <?= e($categoryName) ?>
        </a>

        <span>/</span>

        <span><?= e($product['name']) ?></span>

    </div>


    <!-- Product Details -->

    <div class="product-details-layout">


        <!-- Product Image -->

        <div class="details-image-panel">

            <div class="details-image-header">

                <span>PRODUCT OVERVIEW</span>

                <span>VRN ENGINEERING</span>

            </div>

            <button
                type="button"
                class="details-image-button"
                onclick="document.getElementById('imagePreview').showModal()"
            >

                <img
                    src="media/<?= e($product['image']) ?>"
                    alt="<?= e($product['name']) ?>"
                    class="details-main-image"
                >

            </button>

            <div class="image-zoom-label">
                Click image to enlarge
            </div>

        </div>


        <!-- Product Information -->

        <div class="details-information">

            <span class="details-category">

                <?= e($categoryName) ?>

            </span>

            <h1>

                <?= e($product['name']) ?>

            </h1>

            <?php if (!empty($product['company'])): ?>

                <p class="details-manufacturer">

                    Manufacturer:
                    <?= e($product['company']) ?>

                </p>

            <?php endif; ?>


            <?php if (!empty($product['description'])): ?>

                <p class="details-description">

                    <?= e($product['description']) ?>

                </p>

            <?php endif; ?>


            <!-- Technical Specifications -->

            <div class="technical-specifications">

                <h2>Technical Specifications</h2>

                <table class="specification-table">

                    <tbody>

                        <tr>

                            <th>Product Name</th>

                            <td>
                                <?= e($product['name']) ?>
                            </td>

                        </tr>

                        <tr>

                            <th>Category</th>

                            <td>
                                <?= e($categoryName) ?>
                            </td>

                        </tr>

                        <?php

                        $fields = [
                            'company' => 'Manufacturer',
                            'type' => 'Type',
                            'model' => 'Model',
                            'specification' => 'Specification',
                            'quantity' => 'Quantity'
                        ];

                        foreach ($fields as $key => $label):

                            if (
                                isset($product[$key]) &&
                                $product[$key] !== ''
                            ):

                        ?>

                        <tr>

                            <th><?= e($label) ?></th>

                            <td>
                                <?= e((string) $product[$key]) ?>
                            </td>

                        </tr>

                        <?php

                            endif;

                        endforeach;

                        ?>

                    </tbody>

                </table>

            </div>


            <!-- Action Buttons -->

            <div class="details-actions">

                <a
                    href="index.php?page=contact"
                    class="product-enquiry-button"
                >

                    Send Enquiry →

                </a>

                <a
                    href="index.php?page=products&amp;category=<?= e($category) ?>"
                    class="back-products-button"
                >

                    ← Back to Products

                </a>

            </div>

        </div>

    </div>


    <!-- Related Products -->

    <?php if (!empty($relatedProducts)): ?>

        <section class="related-products">

            <div class="related-heading">

                <span>EXPLORE MORE</span>

                <h2>Related Products</h2>

            </div>

            <div class="vrn-product-grid">

                <?php foreach ($relatedProducts as $item): ?>

                    <article class="vrn-product-card">

                        <a
                            href="index.php?page=products&amp;product=<?= (int) $item['id'] ?>"
                            class="product-image-link"
                        >

                            <img
                                src="media/<?= e($item['image']) ?>"
                                alt="<?= e($item['name']) ?>"
                                loading="lazy"
                            >

                        </a>

                        <div class="product-card-body">

                            <span class="product-category-label">

                                <?= e($categoryName) ?>

                            </span>

                            <h3>

                                <?= e($item['name']) ?>

                            </h3>

                            <p class="product-company">

                                <?= e($item['company'] ?? '') ?>

                            </p>

                        </div>

                        <a
                            href="index.php?page=products&amp;product=<?= (int) $item['id'] ?>"
                            class="specification-button"
                        >

                            View Specifications

                            <span class="specification-arrow">
                                ↗
                            </span>

                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

    <?php endif; ?>

</section>


<!-- Image Zoom Popup -->

<dialog
    id="imagePreview"
    class="product-image-modal"
>

    <button
        type="button"
        class="close-image-modal"
        onclick="document.getElementById('imagePreview').close()"
        aria-label="Close image preview"
    >

        ×

    </button>

    <img
        src="media/<?= e($product['image']) ?>"
        alt="<?= e($product['name']) ?>"
    >

    <h3>

        <?= e($product['name']) ?>

    </h3>

</dialog>

<?php endif; ?>
