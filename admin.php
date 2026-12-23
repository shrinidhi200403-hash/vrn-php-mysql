
<?php

require_once __DIR__ . '/db.php';

/* ADMIN PASSWORD */

$password = getenv('VRN_ADMIN_PASSWORD');

if (!$password) {
    $password = $_SERVER['VRN_ADMIN_PASSWORD'] ?? '';
}

if (!$password) {
    $password = $_ENV['VRN_ADMIN_PASSWORD'] ?? '';
}

if (!$password) {
    http_response_code(503);
    exit('Admin password configuration unavailable.');
}

/* ADMIN ACTIONS */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    checkcsrf();

    /* LOGIN */

    if (isset($_POST['login'])) {

        $enteredPassword = $_POST['password'] ?? '';

        if (
            is_string($enteredPassword) &&
            hash_equals($password, $enteredPassword)
        ) {

            session_regenerate_id(true);

            $_SESSION['admin'] = true;

            unset($_SESSION['login_error']);

        } else {

            $_SESSION['login_error'] =
                'Incorrect password. Please try again.';

        }

    }

    elseif (!empty($_SESSION['admin'])) {

        /* LOGOUT */

        if (isset($_POST['logout'])) {

            unset($_SESSION['admin']);

            session_regenerate_id(true);

        }

        /* PUBLISH REVIEW */

        elseif (isset($_POST['approve'])) {

            $q = $pdo->prepare(
                'UPDATE review
                 SET is_approved = 1
                 WHERE id = ?'
            );

            $q->execute([
                (int) $_POST['approve']
            ]);

        }

        /* HIDE REVIEW */

        elseif (isset($_POST['hide'])) {

            $q = $pdo->prepare(
                'UPDATE review
                 SET is_approved = 0
                 WHERE id = ?'
            );

            $q->execute([
                (int) $_POST['hide']
            ]);

        }

        /* DELETE REVIEW */

        elseif (isset($_POST['delete_review'])) {

            $reviewId = filter_var(
                $_POST['delete_review'],
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            if ($reviewId !== false) {

                try {

                    $q = $pdo->prepare(
                        'DELETE FROM review WHERE id = ?'
                    );

                    $q->execute([$reviewId]);

                    if ($q->rowCount() > 0) {

                        $_SESSION['admin_success'] =
                            'Review deleted successfully.';

                    } else {

                        $_SESSION['admin_error'] =
                            'Review not found.';

                    }

                } catch (PDOException $exception) {

                    error_log($exception->getMessage());

                    $_SESSION['admin_error'] =
                        'Unable to delete review. Please try again.';

                }

            } else {

                $_SESSION['admin_error'] =
                    'Invalid review ID.';

            }

            header('Location: admin.php#reviews');
            exit;

        }

        /* MARK ENQUIRY AS READ */

        elseif (isset($_POST['read'])) {

            $q = $pdo->prepare(
                'UPDATE enquiry
                 SET is_read = 1
                 WHERE id = ?'
            );

            $q->execute([
                (int) $_POST['read']
            ]);

        }

    }

    header('Location: admin.php');

    exit;

}

/* LOGIN STATUS */

$isAdmin = !empty($_SESSION['admin']);

$loginError = $_SESSION['login_error'] ?? '';

unset($_SESSION['login_error']);

/* SUCCESS AND ERROR MESSAGES */

$adminSuccess = $_SESSION['admin_success'] ?? '';
$adminError = $_SESSION['admin_error'] ?? '';

unset(
    $_SESSION['admin_success'],
    $_SESSION['admin_error']
);

/* DASHBOARD DATABASE COUNTS */

if ($isAdmin) {

    $enquiryCount = $pdo->query(
        'SELECT COUNT(*) FROM enquiry'
    )->fetchColumn();

    $unreadCount = $pdo->query(
        'SELECT COUNT(*) FROM enquiry
         WHERE is_read = 0'
    )->fetchColumn();

    $reviewCount = $pdo->query(
        'SELECT COUNT(*) FROM review'
    )->fetchColumn();

    $productCount = $pdo->query(
        'SELECT COUNT(*) FROM product'
    )->fetchColumn();

    $enquiries = $pdo->query(
        'SELECT * FROM enquiry ORDER BY id DESC'
    )->fetchAll(PDO::FETCH_ASSOC);

    $reviews = $pdo->query(
        'SELECT * FROM review ORDER BY id DESC'
    )->fetchAll(PDO::FETCH_ASSOC);

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>VRN Engineering | Admin Panel</title>

    <link rel="stylesheet" href="css/Admin.css">

</head>

<body>

<?php if (!$isAdmin): ?>

    <!-- ADMIN LOGIN -->

    <main class="login-page">

        <div class="login-card">

            <img
                src="vrn-logo.png"
                alt="VRN Engineering"
                class="login-logo">

            <span class="eyebrow">

                ADMINISTRATION PORTAL

            </span>

            <h1>Admin Login</h1>

            <p>

                Sign in to manage VRN Engineering.

            </p>

            <?php if ($loginError): ?>

                <div class="error-message">

                    <?= e($loginError) ?>

                </div>

            <?php endif; ?>

            <form method="post">

                <?= csrf() ?>

                <label>Admin Password</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required>

                <button type="submit" name="login">

                    Sign In →

                </button>

            </form>

            <a href="index.php" class="back-link">

                ← Back to Website

            </a>

        </div>

    </main>

<?php else: ?>

    <!-- ADMIN DASHBOARD -->

    <div class="admin-layout">

        <!-- SIDEBAR -->

        <aside class="admin-sidebar">

            <div class="sidebar-brand">

                <img
                    src="vrn-logo.png"
                    alt="VRN Engineering">

                <h2>VRN ADMIN</h2>

                <p>Management Portal</p>

            </div>

            <nav class="admin-nav">

                <a href="#dashboard">

                    Dashboard

                </a>

                <a href="admin-products.php">

                    Product Management

                </a>

                <a href="#enquiries">

                    Enquiries

                </a>

                <a href="#reviews">

                    Customer Reviews

                </a>

                <a
                    href="index.php"
                    target="_blank"
                    rel="noopener noreferrer">

                    View Website ↗

                </a>

            </nav>

            <form method="post" class="logout-form">

                <?= csrf() ?>

                <button name="logout">

                    Logout

                </button>

            </form>

        </aside>


        <!-- MAIN CONTENT -->

        <main class="admin-main">

            <header class="admin-header">

                <div>

                    <span class="eyebrow">

                        MANAGEMENT SYSTEM

                    </span>

                    <h1>Admin Dashboard</h1>

                    <p>Welcome to VRN Engineering.</p>

                </div>

                <span class="online-status">

                    ● Admin Active

                </span>

            </header>


            <!-- DASHBOARD STATISTICS -->

            <section id="dashboard" class="stats-grid">

                <article class="stat-card">

                    <span>Total Products</span>

                    <h2><?= (int) $productCount ?></h2>

                    <p>Product catalogue</p>

                </article>

                <article class="stat-card">

                    <span>Total Enquiries</span>

                    <h2><?= (int) $enquiryCount ?></h2>

                    <p>Customer requirements</p>

                </article>

                <article class="stat-card">

                    <span>Unread Enquiries</span>

                    <h2><?= (int) $unreadCount ?></h2>

                    <p>Requires attention</p>

                </article>

                <article class="stat-card">

                    <span>Customer Reviews</span>

                    <h2><?= (int) $reviewCount ?></h2>

                    <p>Customer feedback</p>

                </article>

            </section>


            <!-- CUSTOMER ENQUIRIES -->

            <section id="enquiries" class="admin-section">

                <div class="section-header">

                    <h2>Customer Enquiries</h2>

                    <span>

                        <?= (int) $enquiryCount ?> records

                    </span>

                </div>

                <?php if (empty($enquiries)): ?>

                    <div class="empty-state">

                        No enquiries received yet.

                    </div>

                <?php else: ?>

                    <div class="table-wrapper">

                        <table>

                            <thead>

                                <tr>

                                    <th>Customer</th>

                                    <th>Contact</th>

                                    <th>Company</th>

                                    <th>Requirements</th>

                                    <th>Status</th>

                                    <th>Action</th>

                                </tr>

                            </thead>

                            <tbody>

                            <?php foreach ($enquiries as $r): ?>

                                <tr>

                                    <td>

                                        <strong>

                                            <?= e($r['name'] ?? '') ?>

                                        </strong>

                                        <small>

                                            <?= e($r['created_at'] ?? '') ?>

                                        </small>

                                    </td>

                                    <td>

                                        <?= e($r['email'] ?? '') ?>

                                        <small>

                                            <?= e($r['phone'] ?? '') ?>

                                        </small>

                                    </td>

                                    <td>

                                        <?= e($r['company_name'] ?? '') ?>

                                    </td>

                                    <td class="message-cell">

                                        <?= nl2br(e($r['message'] ?? '')) ?>

                                    </td>

                                    <td>

                                        <?php if ($r['is_read']): ?>

                                            <span class="status read">

                                                Read

                                            </span>

                                        <?php else: ?>

                                            <span class="status unread">

                                                New

                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td>

                                        <?php if (!$r['is_read']): ?>

                                            <form method="post">

                                                <?= csrf() ?>

                                                <button
                                                    class="action-button"
                                                    name="read"
                                                    value="<?= (int) $r['id'] ?>">

                                                    Mark Read

                                                </button>

                                            </form>

                                        <?php else: ?>

                                            Completed

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php endif; ?>

            </section>


            <!-- CUSTOMER REVIEWS -->

            <section id="reviews" class="admin-section">

                <div class="section-header">

                    <h2>Customer Reviews</h2>

                    <span>

                        <?= (int) $reviewCount ?> records

                    </span>

                </div>


                <!-- SUCCESS MESSAGE -->

                <?php if ($adminSuccess): ?>

                    <div class="admin-success" role="status">

                        ✓ <?= e($adminSuccess) ?>

                    </div>

                <?php endif; ?>


                <!-- ERROR MESSAGE -->

                <?php if ($adminError): ?>

                    <div class="error-message" role="alert">

                        <?= e($adminError) ?>

                    </div>

                <?php endif; ?>


                <?php if (empty($reviews)): ?>

                    <div class="empty-state">

                        No customer reviews yet.

                    </div>

                <?php else: ?>

                    <div class="review-grid">

                    <?php foreach ($reviews as $r): ?>

                        <?php

                        $rating = max(
                            0,
                            min(5, (int) $r['rating'])
                        );

                        ?>

                        <article class="review-card">

                            <h3>

                                <?= e($r['name'] ?? '') ?>

                            </h3>

                            <small>

                                <?= e($r['created_at'] ?? '') ?>

                            </small>

                            <div class="stars">

                                <?= str_repeat('★', $rating) ?>

                                <span>

                                    <?= str_repeat('☆', 5 - $rating) ?>

                                </span>

                            </div>

                            <p>

                                <?= nl2br(e($r['message'] ?? '')) ?>

                            </p>


                            <!-- REVIEW ACTIONS -->

                            <div class="review-actions">

                                <?php if ($r['is_approved']): ?>

                                    <span class="status read">

                                        Published

                                    </span>

                                    <!-- HIDE REVIEW -->

                                    <form method="post">

                                        <?= csrf() ?>

                                        <button
                                            type="submit"
                                            class="hide-button"
                                            name="hide"
                                            value="<?= (int) $r['id'] ?>">

                                            Hide Review

                                        </button>

                                    </form>

                                <?php else: ?>

                                    <span class="status unread">

                                        Hidden

                                    </span>

                                    <!-- PUBLISH REVIEW -->

                                    <form method="post">

                                        <?= csrf() ?>

                                        <button
                                            type="submit"
                                            class="action-button"
                                            name="approve"
                                            value="<?= (int) $r['id'] ?>">

                                            Publish

                                        </button>

                                    </form>

                                <?php endif; ?>


                                <!-- DELETE REVIEW -->

                                <form
                                    method="post"
                                    onsubmit="return confirm('Are you sure you want to permanently delete this review? This action cannot be undone.');">

                                    <?= csrf() ?>

                                    <button
                                        type="submit"
                                        class="delete-review-button"
                                        name="delete_review"
                                        value="<?= (int) $r['id'] ?>">

                                        Delete Review

                                    </button>

                                </form>

                            </div>

                        </article>

                    <?php endforeach; ?>

                    </div>

                <?php endif; ?>

            </section>


            <!-- ADMIN FOOTER -->

            <footer class="admin-footer">

                VRN Engineering — Administration Portal

            </footer>

        </main>

    </div>

<?php endif; ?>

</body>

</html>
