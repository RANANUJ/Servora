
<?php

$reviews = $reviews ?? [];

$activePage = 'reviews';
$pageTitle = 'My Reviews';

include APP_ROOT . '/app/views/dashboard/_shell-start.php';

?>

<section class="customer-page-heading-row">

    <div>
        <span class="customer-page-kicker">YOUR SERVORA EXPERIENCE</span>

        <h1>My Reviews</h1>

        <p>Your feedback helps other customers choose trusted professionals.</p>
    </div>

    <div class="customer-review-total">
        <i class="bi bi-star-fill"></i>

        <strong><?= count($reviews) ?></strong>

        <span>
            <?= count($reviews) === 1 ? 'Review shared' : 'Reviews shared' ?>
        </span>
    </div>

</section>

<section class="customer-page-panel customer-reviews-panel">

    <div class="customer-panel-heading">
        <div>
            <span class="customer-panel-kicker">YOUR FEEDBACK</span>

            <h2>Reviews you've shared</h2>
        </div>
    </div>

    <?php if ($reviews): ?>

        <div class="customer-review-list">

            <?php foreach ($reviews as $review):

                $serviceTitle = $review['service_title'] ?? 'Service';

                $providerName = $review['business_name']
                    ?: ($review['provider_name'] ?? 'Service provider');

                $rating = max(0, min(5, (int) ($review['rating'] ?? 0)));

                $image = !empty($review['service_image'])
                    ? APP_URL . '/' . ltrim($review['service_image'], '/')
                    : null;

            ?>

                <article class="customer-review-item">

                    <div class="customer-review-service-image">

                        <?php if ($image): ?>

                            <img
                                src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($serviceTitle, ENT_QUOTES, 'UTF-8') ?>"
                            >

                        <?php else: ?>

                            <i class="bi bi-tools"></i>

                        <?php endif; ?>

                    </div>

                    <div class="customer-review-main">

                        <div class="customer-review-title-row">

                            <div>
                                <h3>
                                    <?= htmlspecialchars($serviceTitle, ENT_QUOTES, 'UTF-8') ?>
                                </h3>

                                <p>
                                    <i class="bi bi-building"></i>
                                    <?= htmlspecialchars($providerName, ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>

                            <time>
                                <?= !empty($review['created_at'])
                                    ? date('d M Y', strtotime($review['created_at']))
                                    : '' ?>
                            </time>

                        </div>

                        <div
                            class="customer-review-rating"
                            aria-label="Rated <?= $rating ?> out of 5"
                        >

                            <?php for ($i = 1; $i <= 5; $i++): ?>

                                <i class="bi <?= $i <= $rating ? 'bi-star-fill' : 'bi-star' ?>"></i>

                            <?php endfor; ?>

                            <span><?= $rating ?>/5</span>

                        </div>

                        <?php if (trim($review['comment'] ?? '') !== ''): ?>

                            <p class="customer-review-comment">
                                <?= nl2br(htmlspecialchars($review['comment'], ENT_QUOTES, 'UTF-8')) ?>
                            </p>

                        <?php endif; ?>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="customer-empty-state">

            <span>
                <i class="bi bi-star"></i>
            </span>

            <strong>No reviews shared yet</strong>

            <p>
                After a service is completed, you can leave a review and it will appear here.
            </p>

            <a href="<?= APP_URL ?>/dashboard/bookings" class="customer-outline-button">
                View my bookings
            </a>

        </div>

    <?php endif; ?>

</section>

<?php include APP_ROOT . '/app/views/dashboard/_shell-end.php'; ?>
