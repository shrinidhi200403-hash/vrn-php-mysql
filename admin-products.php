
<?php

require_once __DIR__ . '/db.php';

/* ADMIN SECURITY */

if (empty($_SESSION['admin'])) {
    header('Location: admin.php');
    exit;
}

/* PRODUCT CATEGORIES */

$categories = [
    'machined_components' => 'Machined Components',
    'machinery' => 'Our Machinery',
    'precision_instruments' => 'Precision Instruments'
];

/* HELPER FUNCTION */

function productInput($key)
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}

$error = '';
$editProduct = null;

/* PRODUCT ACTIONS */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    checkcsrf();

    $action = productInput('action');
    $uploadedFile = null;

    try {

        /* DELETE PRODUCT */

        if ($action === 'delete') {

            $id = (int) productInput('id');

            $stmt = $pdo->prepare(
                'DELETE FROM product WHERE id = ?'
            );

            $stmt->execute([$id]);

            $_SESSION['product_success'] =
                'Product deleted successfully.';

        }

        /* ACTIVE / INACTIVE */

        elseif ($action === 'toggle') {

            $id = (int) productInput('id');

            $stmt = $pdo->prepare(
                'UPDATE product
                 SET is_active = CASE
                     WHEN is_active = 1 THEN 0 ELSE 1
                 END,
                 updated_at = NOW()
                 WHERE id = ?'
            );

            $stmt->execute([$id]);

            $_SESSION['product_success'] =
                'Product status updated successfully.';

        }

        /* ADD OR EDIT PRODUCT */

        elseif ($action === 'save') {

            $id = (int) productInput('id');

            $name = productInput('name');
            $category = productInput('category');
            $company = productInput('company');
            $type = productInput('type');
            $model = productInput('model');
            $specification = productInput('specification');
            $description = productInput('description');

            $quantity = filter_var(
                productInput('quantity'),
                FILTER_VALIDATE_INT
            );

            $displayOrder = filter_var(
                productInput('display_order'),
                FILTER_VALIDATE_INT
            );

            $isActive = isset($_POST['is_active']) ? 1 : 0;

            /* VALIDATION */

            if ($name === '') {
                throw new RuntimeException(
                    'Product name is required.'
                );
            }

            if (!isset($categories[$category])) {
                throw new RuntimeException(
                    'Please select a valid category.'
                );
            }

            foreach ([$name, $company, $type, $model] as $value) {
                if (strlen($value) > 255) {
                    throw new RuntimeException(
                        'Product field is too long.'
                    );
                }
            }

            if (
                $quantity === false ||
                $quantity < 0 ||
                $quantity > 2147483647 ||
                $displayOrder === false ||
                $displayOrder < 0 ||
                $displayOrder > 2147483647
            ) {
                throw new RuntimeException(
                    'Enter valid quantity and display order.'
                );
            }

            /* EXISTING PRODUCT IMAGE */

            $image = '';

            if ($id > 0) {

                $stmt = $pdo->prepare(
                    'SELECT * FROM product WHERE id = ?'
                );

                $stmt->execute([$id]);

                $existing = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$existing) {
                    throw new RuntimeException(
                        'Product not found.'
                    );
                }

                $image = $existing['image'] ?? '';

            }

            /* IMAGE UPLOAD */

            if (
                isset($_FILES['image']) &&
                $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
            ) {

                $file = $_FILES['image'];

                if ($file['error'] !== UPLOAD_ERR_OK) {
                    throw new RuntimeException(
                        'Image upload failed.'
                    );
                }

                if ($file['size'] > 5 * 1024 * 1024) {
                    throw new RuntimeException(
                        'Image must be below 5 MB.'
                    );
                }

                $allowedTypes = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                $finfo = new finfo(FILEINFO_MIME_TYPE);

                $mime = $finfo->file($file['tmp_name']);

                if (
                    !isset($allowedTypes[$mime]) ||
                    !getimagesize($file['tmp_name'])
                ) {
                    throw new RuntimeException(
                        'Only JPG, PNG and WEBP images are allowed.'
                    );
                }

                $uploadDirectory =
                    __DIR__ . '/media/products/';

                if (
                    !is_dir($uploadDirectory) &&
                    !mkdir($uploadDirectory, 0755, true)
                ) {
                    throw new RuntimeException(
                        'Unable to create image folder.'
                    );
                }

                $fileName =
                    'product_' .
                    bin2hex(random_bytes(16)) .
                    '.' .
                    $allowedTypes[$mime];

                $destination =
                    $uploadDirectory . $fileName;

                if (!move_uploaded_file(
                    $file['tmp_name'],
                    $destination
                )) {
                    throw new RuntimeException(
                        'Unable to save image.'
                    );
                }

                $uploadedFile = $destination;

                $image = 'products/' . $fileName;

            }

            /* UPDATE PRODUCT */

            if ($id > 0) {

                $stmt = $pdo->prepare(
                    'UPDATE product SET
                        category = ?,
                        name = ?,
                        image = ?,
                        company = ?,
                        description = ?,
                        type = ?,
                        model = ?,
                        specification = ?,
                        quantity = ?,
                        display_order = ?,
                        is_active = ?,
                        updated_at = NOW()
                     WHERE id = ?'
                );

                $stmt->execute([
                    $category,
                    $name,
                    $image,
                    $company,
                    $description,
                    $type,
                    $model,
                    $specification,
                    $quantity,
                    $displayOrder,
                    $isActive,
                    $id
                ]);

                $_SESSION['product_success'] =
                    'Product updated successfully.';

            }

            /* INSERT NEW PRODUCT */

            else {

                $stmt = $pdo->prepare(
                    'INSERT INTO product
                    (
                        category,
                        name,
                        image,
                        company,
                        description,
                        type,
                        model,
                        specification,
                        quantity,
                        display_order,
                        is_active,
                        created_at,
                        updated_at
                    )
                    VALUES
                    (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())'
                );

                $stmt->execute([
                    $category,
                    $name,
                    $image,
                    $company,
                    $description,
                    $type,
                    $model,
                    $specification,
                    $quantity,
                    $displayOrder,
                    $isActive
                ]);

                $_SESSION['product_success'] =
                    'Product added successfully.';

            }

        }

        else {
            throw new RuntimeException('Invalid action.');
        }

        header('Location: admin-products.php');
        exit;

    }

    catch (Throwable $exception) {

        if ($uploadedFile && is_file($uploadedFile)) {
            unlink($uploadedFile);
        }

        error_log($exception->getMessage());

        $error = $exception instanceof PDOException
            ? 'Database operation failed. Please try again.'
            : $exception->getMessage();

    }

}

/* SUCCESS MESSAGE */

$success = $_SESSION['product_success'] ?? '';

unset($_SESSION['product_success']);

/* EDIT PRODUCT DETAILS */

if (isset($_GET['edit'])) {

    $stmt = $pdo->prepare(
        'SELECT * FROM product WHERE id = ?'
    );

    $stmt->execute([
        (int) $_GET['edit']
    ]);

    $editProduct = $stmt->fetch(PDO::FETCH_ASSOC);

}

/* SEARCH AND FILTER */

$search = is_string($_GET['search'] ?? null)
    ? trim($_GET['search'])
    : '';

$selectedCategory = is_string($_GET['category'] ?? null)
    ? $_GET['category']
    : '';

$sql = 'SELECT * FROM product WHERE 1=1';

$params = [];

if ($search !== '') {

    $sql .= ' AND (
        name LIKE ?
        OR company LIKE ?
        OR model LIKE ?
    )';

    $keyword = '%' . $search . '%';

    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;

}

if (isset($categories[$selectedCategory])) {

    $sql .= ' AND category = ?';

    $params[] = $selectedCategory;

}

$sql .= ' ORDER BY display_order ASC, id DESC';

$stmt = $pdo->prepare($sql);

$stmt->execute($params);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* DASHBOARD COUNTS */

$totalProducts = $pdo->query(
    'SELECT COUNT(*) FROM product'
)->fetchColumn();

$activeProducts = $pdo->query(
    'SELECT COUNT(*) FROM product WHERE is_active = 1'
)->fetchColumn();

$inactiveProducts =
    (int) $totalProducts - (int) $activeProducts;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>VRN Engineering | Product Management</title>

    <link rel="stylesheet" href="css/Admin.css">

    <link rel="stylesheet" href="css/AdminProducts.css">

</head>

<body>

<div class="admin-layout">

    <!-- SIDEBAR -->

    <aside class="admin-sidebar">

        <div class="sidebar-brand">

            <img src="vrn-logo.png" alt="VRN Engineering">

            <h2>VRN ADMIN</h2>

            <p>Management Portal</p>

        </div>

        <nav class="admin-nav">

            <a href="admin.php">Dashboard</a>

            <a href="admin-products.php" class="active">

                Product Management

            </a>

            <a href="admin.php#enquiries">

                Enquiries

            </a>

            <a href="admin.php#reviews">

                Customer Reviews

            </a>

            <a href="index.php?page=products"
               target="_blank"
               rel="noopener noreferrer">

                View Website ↗

            </a>

        </nav>

        <form
            action="admin.php"
            method="post"
            class="logout-form">

            <?= csrf() ?>

            <button name="logout">Logout</button>

        </form>

    </aside>


    <!-- MAIN CONTENT -->

    <main class="admin-main">

        <header class="admin-header">

            <div>

                <span class="eyebrow">

                    PRODUCT CATALOGUE

                </span>

                <h1>Product Management</h1>

                <p>

                    Add, update and manage your products.

                </p>

            </div>

            <a href="admin-products.php#product-form"
               class="add-product-button">

                + Add Product

            </a>

        </header>


        <!-- STATISTICS -->

        <section class="product-stats-grid">

            <article class="stat-card">

                <span>Total Products</span>

                <h2><?= (int) $totalProducts ?></h2>

            </article>

            <article class="stat-card">

                <span>Active Products</span>

                <h2><?= (int) $activeProducts ?></h2>

            </article>

            <article class="stat-card">

                <span>Inactive Products</span>

                <h2><?= (int) $inactiveProducts ?></h2>

            </article>

        </section>


        <!-- SUCCESS MESSAGE -->

        <?php if ($success): ?>

            <div class="product-success">

                ✓ <?= e($success) ?>

            </div>

        <?php endif; ?>


        <!-- ERROR MESSAGE -->

        <?php if ($error): ?>

            <div class="error-message">

                <?= e($error) ?>

            </div>

        <?php endif; ?>


        <!-- ADD / EDIT PRODUCT FORM -->

        <section
            class="admin-section"
            id="product-form">

            <div class="section-header">

                <h2>

                    <?= $editProduct
                        ? 'Edit Product'
                        : 'Add New Product' ?>

                </h2>

                <?php if ($editProduct): ?>

                    <a href="admin-products.php">

                        Cancel Edit

                    </a>

                <?php endif; ?>

            </div>

            <form
                method="post"
                enctype="multipart/form-data"
                class="product-admin-form">

                <?= csrf() ?>

                <input
                    type="hidden"
                    name="action"
                    value="save">

                <input
                    type="hidden"
                    name="id"
                    value="<?= (int) ($editProduct['id'] ?? 0) ?>">


                <!-- PRODUCT NAME -->

                <label>

                    Product Name *

                    <input
                        type="text"
                        name="name"
                        maxlength="255"
                        value="<?= e($editProduct['name'] ?? '') ?>"
                        placeholder="Enter product name"
                        required>

                </label>


                <!-- CATEGORY -->

                <label>

                    Category *

                    <select name="category" required>

                        <option value="">

                            Select category

                        </option>

                        <?php foreach ($categories as $key => $label): ?>

                            <option
                                value="<?= e($key) ?>"
                                <?= ($editProduct['category'] ?? '') === $key
                                    ? 'selected'
                                    : '' ?>>

                                <?= e($label) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </label>


                <!-- COMPANY -->

                <label>

                    Company / Brand

                    <input
                        type="text"
                        name="company"
                        maxlength="255"
                        value="<?= e($editProduct['company'] ?? '') ?>"
                        placeholder="Enter company name">

                </label>


                <!-- PRODUCT TYPE -->

                <label>

                    Product Type

                    <input
                        type="text"
                        name="type"
                        maxlength="255"
                        value="<?= e($editProduct['type'] ?? '') ?>"
                        placeholder="Enter product type">

                </label>


                <!-- MODEL -->

                <label>

                    Model

                    <input
                        type="text"
                        name="model"
                        maxlength="255"
                        value="<?= e($editProduct['model'] ?? '') ?>"
                        placeholder="Enter model number">

                </label>


                <!-- QUANTITY -->

                <label>

                    Quantity

                    <input
                        type="number"
                        name="quantity"
                        min="0"
                        max="2147483647"
                        value="<?= (int) ($editProduct['quantity'] ?? 1) ?>"
                        required>

                </label>


                <!-- DISPLAY ORDER -->

                <label>

                    Display Order

                    <input
                        type="number"
                        name="display_order"
                        min="0"
                        max="2147483647"
                        value="<?= (int) ($editProduct['display_order'] ?? 0) ?>"
                        required>

                </label>


                <!-- IMAGE UPLOAD -->

                <label>

                    Product Image

                    <input
                        type="file"
                        name="image"
                        accept="image/jpeg,image/png,image/webp">

                    <small>

                        JPG, PNG, WEBP — Maximum 5 MB

                    </small>

                </label>


                <?php if (!empty($editProduct['image'])): ?>

                    <div class="current-image">

                        <img
                            src="media/<?= e($editProduct['image']) ?>"
                            alt="Current product image">

                        <small>Current product image</small>

                    </div>

                <?php endif; ?>


                <!-- SPECIFICATION -->

                <label class="full-width">

                    Specification

                    <textarea
                        name="specification"
                        rows="4"
                        placeholder="Enter technical specifications"><?= e($editProduct['specification'] ?? '') ?></textarea>

                </label>


                <!-- DESCRIPTION -->

                <label class="full-width">

                    Description

                    <textarea
                        name="description"
                        rows="4"
                        placeholder="Enter product description"><?= e($editProduct['description'] ?? '') ?></textarea>

                </label>


                <!-- ACTIVE STATUS -->

                <label class="active-checkbox full-width">

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        <?= ($editProduct['is_active'] ?? 1)
                            ? 'checked'
                            : '' ?>>

                    Show product on website

                </label>


                <!-- SUBMIT BUTTON -->

                <button
                    type="submit"
                    class="save-product-button full-width">

                    <?= $editProduct
                        ? 'Update Product'
                        : 'Save Product' ?>

                </button>

            </form>

        </section>


        <!-- PRODUCT LIST -->

        <section class="admin-section">

            <div class="section-header">

                <h2>All Products</h2>

                <span><?= count($products) ?> records</span>

            </div>


            <!-- SEARCH AND CATEGORY FILTER -->

            <form method="get" class="product-filter">

                <input
                    type="search"
                    name="search"
                    value="<?= e($search) ?>"
                    placeholder="Search products...">

                <select name="category">

                    <option value="">All Categories</option>

                    <?php foreach ($categories as $key => $label): ?>

                        <option
                            value="<?= e($key) ?>"
                            <?= $selectedCategory === $key
                                ? 'selected'
                                : '' ?>>

                            <?= e($label) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <button type="submit">Search</button>

                <a href="admin-products.php">Reset</a>

            </form>


            <?php if (empty($products)): ?>

                <div class="empty-state">

                    No products found.

                </div>

            <?php else: ?>

                <div class="table-wrapper">

                    <table class="product-admin-table">

                        <thead>

                            <tr>

                                <th>Image</th>

                                <th>Product Name</th>

                                <th>Category</th>

                                <th>Model</th>

                                <th>Quantity</th>

                                <th>Status</th>

                                <th>Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php foreach ($products as $product): ?>

                            <tr>

                                <td>

                                    <?php if (!empty($product['image'])): ?>

                                        <img
                                            class="product-table-image"
                                            src="media/<?= e($product['image']) ?>"
                                            alt="<?= e($product['name'] ?? '') ?>"
                                            loading="lazy">

                                    <?php else: ?>

                                        <span>No Image</span>

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <strong>

                                        <?= e($product['name'] ?? '') ?>

                                    </strong>

                                    <small>

                                        <?= e($product['company'] ?? '') ?>

                                    </small>

                                </td>


                                <td>

                                    <?= e(
                                        $categories[$product['category'] ?? '']
                                        ?? $product['category']
                                        ?? ''
                                    ) ?>

                                </td>


                                <td>

                                    <?= e($product['model'] ?? '') ?>

                                </td>


                                <td>

                                    <?= (int) $product['quantity'] ?>

                                </td>


                                <td>

                                    <?php if ($product['is_active']): ?>

                                        <span class="status read">

                                            Active

                                        </span>

                                    <?php else: ?>

                                        <span class="status unread">

                                            Inactive

                                        </span>

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <div class="product-actions">


                                        <!-- EDIT -->

                                        <a
                                            class="edit-product-button"
                                            href="admin-products.php?edit=<?= (int) $product['id'] ?>#product-form">

                                            Edit

                                        </a>


                                        <!-- ACTIVE / INACTIVE -->

                                        <form method="post">

                                            <?= csrf() ?>

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="toggle">

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int) $product['id'] ?>">

                                            <button
                                                type="submit"
                                                class="toggle-product-button">

                                                <?= $product['is_active']
                                                    ? 'Hide'
                                                    : 'Show' ?>

                                            </button>

                                        </form>


                                        <!-- DELETE -->

                                        <form
                                            method="post"
                                            onsubmit="return confirm('Permanently delete this product?');">

                                            <?= csrf() ?>

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="delete">

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int) $product['id'] ?>">

                                            <button
                                                type="submit"
                                                class="delete-product-button">

                                                Delete

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </section>

        <footer class="admin-footer">

            VRN Engineering — Product Management System

        </footer>

    </main>

</div>

</body>

</html>
