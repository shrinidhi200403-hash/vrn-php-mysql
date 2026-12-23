
<?php

require_once __DIR__ . '/db.php';

/* COMPANY LOCATION */

$address = $address ??
    'VRN Engineering, 137/1, A2B Om Sakthi Nagar, Chinnavedampatti, Coimbatore 641047, Tamil Nadu, India';


/* GOOGLE MAPS */

$mapUrl =
    'https://maps.google.com/maps?q='
    . urlencode($address)
    . '&output=embed';

$directionsUrl =
    'https://www.google.com/maps/dir/?api=1&destination='
    . urlencode($address)
    . '&dir_action=navigate';


/* GET CUSTOMER REVIEWS */

$reviews = $pdo->query(
    "SELECT *
     FROM review
     WHERE is_approved = 1
     ORDER BY created_at DESC"
)->fetchAll(PDO::FETCH_ASSOC);


/* SUBMISSION STATUS */

$submitted = ($_GET['sent'] ?? '') === '1';

$submittedKind = $_GET['kind'] ?? '';

?>

<section class="vrn-smart-contact">


    <!-- ==========================================
         CONTACT HERO
    =========================================== -->

    <div class="smart-contact-hero">

        <div class="smart-hero-content">

            <span>GET IN TOUCH</span>

            <h1>Contact Us</h1>

            <p>
                Connect with our team for your
                precision engineering requirements.
            </p>

        </div>

        <div class="smart-hero-image">

            <img
                src="assets/hero.png"
                alt="Precision Engineering"
            >

        </div>

    </div>


    <div class="smart-contact-container">


        <!-- ERROR MESSAGE -->

        <?php if (isset($_GET['error'])): ?>

            <div class="smart-error" role="alert">

                Submission failed. Please try again.

            </div>

        <?php endif; ?>


        <!-- ==========================================
             CONTACT INFORMATION
        =========================================== -->

        <section class="smart-location-card">

            <div class="smart-contact-info">

                <span class="smart-eyebrow">

                    VISIT OUR FACILITY

                </span>

                <h2>Contact Information</h2>

                <div class="smart-gold-line"></div>


                <!-- LOCATION -->

                <div class="smart-info-item">

                    <span class="smart-info-icon">⌖</span>

                    <div>

                        <strong>Our Location</strong>

                        <p><?= e($address) ?></p>

                    </div>

                </div>


                <!-- PHONE -->

                <div class="smart-info-item">

                    <span class="smart-info-icon">☎</span>

                    <div>

                        <strong>Phone Number</strong>

                        <a href="tel:+919865303065">

                            +91 98653 03065

                        </a>

                    </div>

                </div>


                <!-- EMAIL CONTACT INFORMATION -->

                <div class="smart-info-item">

                    <span class="smart-info-icon">✉</span>

                    <div>

                        <strong>Email Address</strong>

                        <a href="mailto:vrnpazhani@gmail.com">

                            vrnpazhani@gmail.com

                        </a>

                    </div>

                </div>

            </div>


            <!-- ==========================================
                 GOOGLE MAP AND VOICE NAVIGATION
            =========================================== -->

            <div class="smart-map-panel">

                <div class="smart-voice-status">

                    <span>🔊</span>

                    <p id="navigationStatus" role="status">

                        Ready to guide you to VRN Engineering

                    </p>

                </div>


                <iframe
                    src="<?= e($mapUrl) ?>"
                    title="VRN Engineering Location"
                    loading="lazy"
                    allowfullscreen>
                </iframe>


                <div class="smart-map-actions">

                    <a
                        id="startNavigation"
                        class="smart-primary-button"
                        href="<?= e($directionsUrl) ?>"
                        target="_blank"
                        rel="noopener noreferrer">

                        ➤ Start Navigation

                    </a>


                    <button
                        type="button"
                        id="stopNavigation"
                        class="smart-secondary-button">

                        ■ Stop Voice

                    </button>


                    <a
                        class="smart-secondary-button"
                        href="https://www.google.com/maps/search/?api=1&amp;query=<?= urlencode($address) ?>"
                        target="_blank"
                        rel="noopener noreferrer">

                        Open in Maps ↗

                    </a>

                </div>

            </div>

        </section>


        <!-- ==========================================
             FULL WIDTH SEND ENQUIRY
        =========================================== -->

        <section
            class="smart-enquiry-section"
            id="send-enquiry">


            <div class="smart-enquiry-card">


                <div class="smart-section-heading">

                    <span class="smart-eyebrow">

                        LET'S WORK TOGETHER

                    </span>

                    <h2>Send Enquiry</h2>

                    <div class="smart-gold-line"></div>

                    <p>

                        Tell us your requirements and
                        our team will get back to you.

                    </p>

                </div>


                <!-- ENQUIRY SUCCESS MESSAGE -->

                <?php if (
                    $submitted &&
                    $submittedKind === 'enquiry'
                ): ?>

                    <div class="smart-success" role="status">

                        ✓ Enquiry submitted successfully.
                        Thank you for contacting VRN Engineering.

                    </div>

                <?php endif; ?>


                <!-- ENQUIRY FORM -->

                <form
                    action="submit.php"
                    method="post"
                    class="smart-enquiry-form">

                    <?= csrf() ?>

                    <input
                        type="hidden"
                        name="kind"
                        value="enquiry">


                    <label>

                        Full Name *

                        <input
                            type="text"
                            name="name"
                            maxlength="200"
                            placeholder="Enter your full name"
                            required>

                    </label>


                    <label>

                        Email Address *

                        <input
                            type="email"
                            name="email"
                            placeholder="Enter your email address"
                            required>

                    </label>


                    <label>

                        Phone Number

                        <input
                            type="tel"
                            name="phone"
                            maxlength="20"
                            placeholder="Enter your phone number">

                    </label>


                    <label>

                        Company Name

                        <input
                            type="text"
                            name="company"
                            maxlength="200"
                            placeholder="Enter your company name">

                    </label>


                    <label class="smart-full-width">

                        Your Requirements *

                        <textarea
                            name="message"
                            rows="6"
                            maxlength="10000"
                            placeholder="Describe your engineering requirements..."
                            required></textarea>

                    </label>


                    <button
                        type="submit"
                        class="smart-primary-button">

                        Send Enquiry →

                    </button>

                </form>

            </div>

        </section>


        <!-- ==========================================
             CUSTOMER REVIEW SECTION
        =========================================== -->

        <section class="smart-review-section">


            <div class="smart-section-heading">

                <span class="smart-eyebrow">

                    YOUR EXPERIENCE MATTERS

                </span>

                <h2>Customer Review</h2>

                <div class="smart-gold-line"></div>

                <p>

                    Share your experience with VRN Engineering.

                </p>

            </div>


            <div class="smart-review-layout">


                <form
                    action="submit.php"
                    method="post"
                    class="smart-review-form">

                    <?= csrf() ?>


                    <input
                        type="hidden"
                        name="kind"
                        value="review">


                    <label>

                        Your Name *

                        <input
                            type="text"
                            name="name"
                            maxlength="80"
                            placeholder="Enter your name"
                            required>

                    </label>


                    <!-- INTERACTIVE STAR RATING -->

                    <fieldset class="smart-rating-field">

                        <legend>Your Rating *</legend>


                        <div class="smart-rating-row">


                            <div
                                class="smart-stars"
                                id="starRating">

                                <?php for (
                                    $i = 1;
                                    $i <= 5;
                                    $i++
                                ): ?>

                                    <label class="smart-star">

                                        <input
                                            type="radio"
                                            name="rating"
                                            value="<?= $i ?>"
                                            aria-label="<?= $i ?> out of 5 stars"
                                            required>

                                        <span>★</span>

                                    </label>

                                <?php endfor; ?>

                            </div>


                            <output id="ratingValue">

                                0 / 5

                            </output>

                        </div>


                        <p id="ratingText">

                            Click the stars to rate

                        </p>

                    </fieldset>


                    <label>

                        Your Review *

                        <textarea
                            name="message"
                            rows="5"
                            maxlength="1000"
                            placeholder="Share your experience..."
                            required></textarea>

                    </label>


                    <button
                        type="submit"
                        class="smart-primary-button">

                        Submit Review →

                    </button>

                </form>


                <!-- REVIEW SIDE CONTENT -->

                <div class="smart-review-message">

                    <div class="smart-quote">“</div>

                    <h2>We Value Your Feedback</h2>

                    <p>

                        Your feedback helps us improve
                        our quality, service and customer
                        experience.

                    </p>

                    <div class="smart-gold-line"></div>

                </div>

            </div>

        </section>


        <!-- ==========================================
             CUSTOMER FEEDBACK DISPLAY
        =========================================== -->

        <section
            class="smart-feedback-section"
            id="customer-feedback">


            <h2>Customer Feedback</h2>

            <div class="smart-gold-line"></div>


            <!-- REVIEW SUCCESS MESSAGE -->

            <?php if (
                $submitted &&
                $submittedKind === 'review'
            ): ?>

                <div class="smart-success" role="status">

                    ✓ Review submitted successfully.
                    Thank you for your valuable feedback.

                </div>

            <?php endif; ?>


            <!-- DISPLAY CUSTOMER REVIEWS -->

            <?php if (!empty($reviews)): ?>


                <div class="smart-feedback-grid">


                    <?php foreach ($reviews as $review): ?>


                        <?php

                        $rating = max(
                            1,
                            min(5, (int) $review['rating'])
                        );

                        $initial = function_exists('mb_substr')
                            ? mb_strtoupper(
                                mb_substr($review['name'], 0, 1)
                            )
                            : strtoupper(
                                substr($review['name'], 0, 1)
                            );

                        ?>


                        <article class="smart-feedback-card">


                            <div class="smart-feedback-header">


                                <div class="smart-avatar">

                                    <?= e($initial) ?>

                                </div>


                                <div>

                                    <h3>

                                        <?= e($review['name']) ?>

                                    </h3>


                                    <small>

                                        <?= e(date(
                                            'd M Y',
                                            strtotime($review['created_at'])
                                        )) ?>

                                    </small>

                                </div>

                            </div>


                            <!-- CUSTOMER STAR RATING -->

                            <div class="smart-feedback-stars"
                                 aria-label="<?= $rating ?> out of 5 stars">

                                <?= str_repeat('★', $rating) ?>

                                <span class="smart-unfilled-stars">

                                    <?= str_repeat('★', 5 - $rating) ?>

                                </span>


                                <small>

                                    <?= $rating ?> / 5

                                </small>

                            </div>


                            <!-- CUSTOMER REVIEW MESSAGE -->

                            <p>

                                <?= nl2br(e($review['message'])) ?>

                            </p>


                        </article>


                    <?php endforeach; ?>


                </div>


            <?php else: ?>


                <!-- EMPTY FEEDBACK SECTION -->

                <div class="smart-empty-feedback"></div>


            <?php endif; ?>


        </section>

    </div>


    <!-- ==========================================
         METALLIC SILVER AND GOLD WAVE
    =========================================== -->

    <svg
        class="smart-contact-wave"
        viewBox="0 0 1440 120"
        preserveAspectRatio="none"
        aria-hidden="true">


        <defs>

            <linearGradient id="contactGold">

                <stop offset="0%" stop-color="#b88c36"/>

                <stop offset="50%" stop-color="#ffe5a1"/>

                <stop offset="100%" stop-color="#b88c36"/>

            </linearGradient>


            <linearGradient id="contactSilver">

                <stop offset="0%" stop-color="#8498a5"/>

                <stop offset="50%" stop-color="#ffffff"/>

                <stop offset="100%" stop-color="#8498a5"/>

            </linearGradient>

        </defs>


        <path
            fill="url(#contactGold)"
            d="M0 20 Q350 120 720 65 T1440 15 V120 H0Z"/>


        <path
            fill="url(#contactSilver)"
            d="M0 35 Q350 135 720 80 T1440 30 V120 H0Z"/>


        <path
            fill="#092837"
            d="M0 55 Q350 145 720 100 T1440 50 V120 H0Z"/>


    </svg>


</section>


<!-- CONTACT JAVASCRIPT -->

<script
    src="js/contact.js?v=<?= is_file(__DIR__ . '/js/contact.js')
        ? filemtime(__DIR__ . '/js/contact.js')
        : 1 ?>"
    defer>
</script>
