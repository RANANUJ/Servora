
<?php

$averageRating = (float) ($ratingSummary['average_rating'] ?? 0);
$totalReviews = (int) ($ratingSummary['review_count'] ?? 0);

$reviews = is_array($reviews ?? null) ? $reviews : [];

// Calculate rating distribution from the reviews supplied by the controller.
$ratingCounts = [
    5 => 0,
    4 => 0,
    3 => 0,
    2 => 0,
    1 => 0
];

foreach ($reviews as $review) {
    $rating = (int) ($review['rating'] ?? 0);

    if (isset($ratingCounts[$rating])) {
        $ratingCounts[$rating]++;
    }
}

$loadedReviews = count($reviews);

?>

<?php require APP_ROOT . '/app/views/layouts/header.php'; ?>

<style>
/* =====================================================
   SERVORA PROVIDER - REVIEWS & RATINGS
===================================================== */

.provider-reviews-page {
    min-height: 100vh;
    padding: 35px 0 60px;
    background: #F4F2EE;
}

.provider-reviews-page .reviews-container {
    max-width: 1180px;
    margin: 0 auto;
}

/* PAGE HEADING */

.provider-reviews-page .reviews-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    margin-bottom: 28px;
}

.provider-reviews-page .heading-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #D21216;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    margin-bottom: 9px;
}

.provider-reviews-page .reviews-heading h1 {
    color: #0E1A30;
    font-size: 30px;
    font-weight: 800;
    margin-bottom: 8px;
}

.provider-reviews-page .reviews-heading p {
    color: #737D8D;
    font-size: 14px;
    margin: 0;
}

/* SUMMARY CARDS */

.provider-reviews-page .summary-grid {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 20px;
    margin-bottom: 28px;
}

.provider-reviews-page .summary-card {
    background: #FFFFFF;
    border: 1px solid #EAE7E1;
    border-radius: 18px;
    padding: 25px;
    box-shadow: 0 7px 24px rgba(14, 26, 48, 0.035);
}

.provider-reviews-page .summary-card-title {
    color: #737D8D;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 17px;
}

.provider-reviews-page .rating-overview {
    display: flex;
    align-items: center;
    gap: 18px;
}

.provider-reviews-page .rating-number {
    color: #0E1A30;
    font-size: 55px;
    line-height: 1;
    font-weight: 800;
    letter-spacing: -2px;
}

.provider-reviews-page .rating-out-of {
    color: #929AA6;
    font-size: 15px;
    font-weight: 600;
}

.provider-reviews-page .rating-stars {
    color: #E6A323;
    font-size: 18px;
    letter-spacing: 2px;
    margin: 9px 0 5px;
}

.provider-reviews-page .rating-description {
    color: #929AA6;
    font-size: 12px;
}

.provider-reviews-page .total-review-number {
    color: #0E1A30;
    font-size: 31px;
    font-weight: 800;
}

.provider-reviews-page .total-review-label {
    color: #737D8D;
    font-size: 13px;
    margin-top: 3px;
}

/* RATING DISTRIBUTION */

.provider-reviews-page .rating-breakdown {
    display: flex;
    flex-direction: column;
    gap: 11px;
}

.provider-reviews-page .rating-row {
    display: grid;
    grid-template-columns: 42px 1fr 35px;
    align-items: center;
    gap: 12px;
}

.provider-reviews-page .rating-row-label {
    color: #4B5565;
    font-size: 12px;
    font-weight: 700;
}

.provider-reviews-page .rating-row-label i {
    color: #E6A323;
    margin-left: 2px;
}

.provider-reviews-page .rating-progress {
    height: 8px;
    background: #F0EEE9;
    border-radius: 20px;
    overflow: hidden;
}

.provider-reviews-page .rating-progress-fill {
    height: 100%;
    background: #D21216;
    border-radius: 20px;
    transition: width 0.3s ease;
}

.provider-reviews-page .rating-row-count {
    color: #737D8D;
    font-size: 12px;
    text-align: right;
}

/* REVIEW SECTION */

.provider-reviews-page .reviews-section {
    background: #FFFFFF;
    border: 1px solid #EAE7E1;
    border-radius: 18px;
    padding: 25px;
    box-shadow: 0 7px 24px rgba(14, 26, 48, 0.035);
}

.provider-reviews-page .reviews-section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.provider-reviews-page .reviews-section-heading h2 {
    color: #0E1A30;
    font-size: 19px;
    font-weight: 800;
    margin: 0;
}

.provider-reviews-page .reviews-total-label {
    color: #929AA6;
    font-size: 12px;
}

/* FILTER TOOLBAR */

.provider-reviews-page .review-toolbar {
    display: grid;
    grid-template-columns: minmax(180px, 1fr) 175px 180px;
    gap: 12px;
    margin-bottom: 22px;
}

.provider-reviews-page .review-search {
    position: relative;
}

.provider-reviews-page .review-search i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #929AA6;
    font-size: 15px;
}

.provider-reviews-page .review-search input,
.provider-reviews-page .review-select {
    width: 100%;
    height: 44px;
    border: 1px solid #E6E3DD;
    border-radius: 10px;
    background: #FFFFFF;
    color: #0E1A30;
    font-size: 13px;
    outline: none;
}

.provider-reviews-page .review-search input {
    padding: 0 14px 0 40px;
}

.provider-reviews-page .review-select {
    padding: 0 12px;
    cursor: pointer;
}

.provider-reviews-page .review-search input:focus,
.provider-reviews-page .review-select:focus {
    border-color: #D21216;
    box-shadow: 0 0 0 3px rgba(210, 18, 22, 0.08);
}

.provider-reviews-page .review-results-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #929AA6;
    font-size: 12px;
    margin-bottom: 15px;
}

/* REVIEW CARD */

.provider-reviews-page .review-card {
    border: 1px solid #ECE9E3;
    border-radius: 14px;
    padding: 20px;
    margin-bottom: 13px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.provider-reviews-page .review-card:hover {
    border-color: #E7B6B6;
    box-shadow: 0 5px 18px rgba(14, 26, 48, 0.045);
}

.provider-reviews-page .review-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 15px;
}

.provider-reviews-page .customer-info {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.provider-reviews-page .customer-avatar {
    width: 45px;
    height: 45px;
    border-radius: 13px;
    background: #FCE9E8;
    color: #D21216;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    font-weight: 800;
    flex-shrink: 0;
}

.provider-reviews-page .customer-name {
    color: #0E1A30;
    font-size: 14px;
    font-weight: 750;
    margin-bottom: 4px;
    overflow-wrap: anywhere;
}

.provider-reviews-page .review-date {
    color: #929AA6;
    font-size: 11px;
}

.provider-reviews-page .review-rating {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #FFF8E9;
    color: #A96E08;
    border: 1px solid #F5E6C5;
    border-radius: 8px;
    padding: 6px 9px;
    font-size: 12px;
    font-weight: 800;
    white-space: nowrap;
}

.provider-reviews-page .review-rating i {
    color: #E6A323;
}

.provider-reviews-page .service-label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #FCEDEC;
    color: #B51419;
    border-radius: 7px;
    padding: 6px 10px;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 12px;
}

.provider-reviews-page .review-comment {
    color: #566173;
    font-size: 13px;
    line-height: 1.8;
    margin: 0;
    overflow-wrap: anywhere;
    white-space: normal;
}

/* PAGINATION */

.provider-reviews-page .review-pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding-top: 20px;
    border-top: 1px solid #F0EEE9;
    margin-top: 20px;
}

.provider-reviews-page .pagination-info {
    color: #737D8D;
    font-size: 12px;
}

.provider-reviews-page .pagination-controls {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.provider-reviews-page .pagination-btn {
    min-width: 34px;
    height: 34px;
    padding: 0 9px;
    border: 1px solid #E6E3DD;
    border-radius: 8px;
    background: #FFFFFF;
    color: #4B5565;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.provider-reviews-page .pagination-btn:hover:not(:disabled),
.provider-reviews-page .pagination-btn.active {
    background: #D21216;
    border-color: #D21216;
    color: #FFFFFF;
}

.provider-reviews-page .pagination-btn:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

/* EMPTY STATES */

.provider-reviews-page .empty-reviews {
    text-align: center;
    padding: 55px 20px;
    border: 1px dashed #DEDAD2;
    border-radius: 13px;
    background: #FEFDFC;
}

.provider-reviews-page .empty-icon {
    width: 65px;
    height: 65px;
    border-radius: 18px;
    background: #FCE9E8;
    color: #D21216;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 27px;
    margin: 0 auto 17px;
}

.provider-reviews-page .empty-reviews h3 {
    color: #0E1A30;
    font-size: 18px;
    font-weight: 800;
    margin-bottom: 8px;
}

.provider-reviews-page .empty-reviews p {
    color: #737D8D;
    font-size: 13px;
    line-height: 1.7;
    margin: 0;
}

.provider-reviews-page .no-filter-results {
    display: none;
    text-align: center;
    padding: 35px 15px;
    color: #737D8D;
    font-size: 13px;
}

.provider-reviews-page .no-filter-results i {
    display: block;
    color: #D21216;
    font-size: 25px;
    margin-bottom: 10px;
}

/* RESPONSIVE */

@media (max-width: 767px) {
    .provider-reviews-page {
        padding: 25px 0 45px;
    }

    .provider-reviews-page .summary-grid {
        grid-template-columns: 1fr;
    }

    .provider-reviews-page .review-toolbar {
        grid-template-columns: 1fr 1fr;
    }

    .provider-reviews-page .review-search {
        grid-column: 1 / -1;
    }

    .provider-reviews-page .reviews-heading h1 {
        font-size: 25px;
    }

    .provider-reviews-page .reviews-section {
        padding: 18px;
    }
}

@media (max-width: 480px) {
    .provider-reviews-page .review-toolbar {
        grid-template-columns: 1fr;
    }

    .provider-reviews-page .review-search {
        grid-column: auto;
    }

    .provider-reviews-page .review-top {
        flex-direction: column;
    }

    .provider-reviews-page .review-pagination {
        align-items: flex-start;
        flex-direction: column;
    }

    .provider-reviews-page .rating-number {
        font-size: 45px;
    }
}
</style>

<main class="provider-reviews-page">

    <div class="container reviews-container">

        <!-- PAGE HEADING -->
        <div class="reviews-heading">
            <div>
                <div class="heading-label">
                    <i class="bi bi-star-fill"></i>
                    PROVIDER PERFORMANCE
                </div>

                <h1>Reviews & Ratings</h1>

                <p>
                    Track customer feedback and understand how customers
                    experience your services.
                </p>
            </div>
        </div>

        <!-- SUMMARY -->
        <div class="summary-grid">

            <!-- AVERAGE RATING -->
            <div class="summary-card">

                <div class="summary-card-title">
                    Your overall rating
                </div>

                <div class="rating-overview">

                    <div>
                        <div class="rating-number">
                            <?= number_format($averageRating, 1) ?>
                        </div>

                        <div class="rating-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="bi <?= $i <= round($averageRating) ? 'bi-star-fill' : 'bi-star' ?>"></i>
                            <?php endfor; ?>
                        </div>

                        <div class="rating-description">
                            Out of 5 stars
                        </div>
                    </div>

                    <div>
                        <div class="total-review-number">
                            <?= number_format($totalReviews) ?>
                        </div>

                        <div class="total-review-label">
                            Published reviews
                        </div>
                    </div>

                </div>

            </div>

            <!-- RATING BREAKDOWN -->
            <div class="summary-card">

                <div class="summary-card-title">
                    Rating breakdown
                </div>

                <div class="rating-breakdown">

                    <?php foreach ($ratingCounts as $star => $count): ?>

                        <?php
                        $percentage = $loadedReviews > 0
                            ? ($count / $loadedReviews) * 100
                            : 0;
                        ?>

                        <div class="rating-row">

                            <div class="rating-row-label">
                                <?= $star ?> <i class="bi bi-star-fill"></i>
                            </div>

                            <div class="rating-progress">
                                <div
                                    class="rating-progress-fill"
                                    style="width: <?= number_format($percentage, 2, '.', '') ?>%;"
                                ></div>
                            </div>

                            <div class="rating-row-count">
                                <?= number_format($count) ?>
                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

        <!-- REVIEWS SECTION -->
        <section class="reviews-section">

            <div class="reviews-section-heading">

                <div>
                    <h2>Customer Reviews</h2>
                    <div class="reviews-total-label mt-1">
                        Read and manage feedback from your customers
                    </div>
                </div>

                <span class="badge rounded-pill text-bg-light px-3 py-2">
                    <?= number_format($totalReviews) ?> Reviews
                </span>

            </div>

            <?php if (!empty($reviews)): ?>

                <!-- SEARCH AND FILTERS -->
                <div class="review-toolbar">

                    <div class="review-search">
                        <i class="bi bi-search"></i>

                        <input
                            type="search"
                            id="reviewSearch"
                            placeholder="Search customer, service or review..."
                            autocomplete="off"
                        >
                    </div>

                    <select id="ratingFilter" class="review-select">
                        <option value="all">All Ratings</option>
                        <option value="5">5 Star Reviews</option>
                        <option value="4">4 Star Reviews</option>
                        <option value="3">3 Star Reviews</option>
                        <option value="2">2 Star Reviews</option>
                        <option value="1">1 Star Reviews</option>
                    </select>

                    <select id="reviewSort" class="review-select">
                        <option value="newest">Newest First</option>
                        <option value="oldest">Oldest First</option>
                        <option value="highest">Highest Rated</option>
                        <option value="lowest">Lowest Rated</option>
                    </select>

                </div>

                <div class="review-results-info">
                    <span id="reviewResultCount">
                        Showing reviews
                    </span>

                    <span>
                        6 reviews per page
                    </span>
                </div>

                <!-- REVIEW CARDS -->
                <div id="reviewList">

                    <?php foreach ($reviews as $review): ?>

                        <?php
                        $customerName = $review['customer_name'] ?? 'Customer';
                        $serviceTitle = $review['service_title'] ?? 'Service';
                        $rating = max(1, min(5, (int) ($review['rating'] ?? 0)));
                        $comment = $review['comment'] ?? '';

                        $initial = function_exists('mb_substr')
                            ? mb_substr(trim($customerName), 0, 1, 'UTF-8')
                            : substr(trim($customerName), 0, 1);

                        $initial = $initial !== ''
                            ? $initial
                            : 'C';

                        $timestamp = !empty($review['created_at'])
                            ? strtotime($review['created_at'])
                            : false;

                        $dateLabel = $timestamp
                            ? date('d M Y', $timestamp)
                            : 'Date unavailable';

                        $searchText = strtolower(
                            $customerName . ' ' .
                            $serviceTitle . ' ' .
                            $comment
                        );
                        ?>

                        <article
                            class="review-card"
                            data-rating="<?= $rating ?>"
                            data-date="<?= $timestamp ?: 0 ?>"
                            data-search="<?= htmlspecialchars($searchText, ENT_QUOTES, 'UTF-8') ?>"
                        >

                            <div class="review-top">

                                <div class="customer-info">

                                    <div class="customer-avatar">
                                        <?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?>
                                    </div>

                                    <div>
                                        <div class="customer-name">
                                            <?= htmlspecialchars($customerName, ENT_QUOTES, 'UTF-8') ?>
                                        </div>

                                        <div class="review-date">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            <?= htmlspecialchars($dateLabel, ENT_QUOTES, 'UTF-8') ?>
                                        </div>
                                    </div>

                                </div>

                                <div class="review-rating">
                                    <i class="bi bi-star-fill"></i>
                                    <?= $rating ?>.0 / 5
                                </div>

                            </div>

                            <div>
                                <span class="service-label">
                                    <i class="bi bi-briefcase"></i>

                                    <?= htmlspecialchars($serviceTitle, ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </div>

                            <?php if (trim($comment) !== ''): ?>

                                <p class="review-comment">
                                    <?= nl2br(htmlspecialchars($comment, ENT_QUOTES, 'UTF-8')) ?>
                                </p>

                            <?php else: ?>

                                <p class="review-comment text-muted">
                                    No written comment was provided.
                                </p>

                            <?php endif; ?>

                        </article>

                    <?php endforeach; ?>

                </div>

                <!-- NO FILTER RESULTS -->
                <div class="no-filter-results" id="noFilterResults">
                    <i class="bi bi-search"></i>
                    <strong>No matching reviews found.</strong>
                    <div class="mt-1">
                        Try changing your search or rating filter.
                    </div>
                </div>

                <!-- PAGINATION -->
                <div class="review-pagination" id="reviewPagination">

                    <div class="pagination-info" id="paginationInfo">
                        Showing 0 reviews
                    </div>

                    <div class="pagination-controls" id="paginationControls">
                    </div>

                </div>

            <?php else: ?>

                <!-- EMPTY STATE -->
                <div class="empty-reviews">

                    <div class="empty-icon">
                        <i class="bi bi-chat-square-heart"></i>
                    </div>

                    <h3>No Customer Reviews Yet</h3>

                    <p>
                        Once customers complete their bookings and share
                        their feedback, their reviews will appear here.
                    </p>

                </div>

            <?php endif; ?>

        </section>

    </div>

</main>

<?php if (!empty($reviews)): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const reviewList = document.getElementById('reviewList');
    const searchInput = document.getElementById('reviewSearch');
    const ratingFilter = document.getElementById('ratingFilter');
    const sortSelect = document.getElementById('reviewSort');

    const resultCount = document.getElementById('reviewResultCount');
    const paginationInfo = document.getElementById('paginationInfo');
    const paginationControls = document.getElementById('paginationControls');

    const noResults = document.getElementById('noFilterResults');
    const pagination = document.getElementById('reviewPagination');

    const reviewsPerPage = 6;

    const allReviews = Array.from(
        reviewList.querySelectorAll('.review-card')
    );

    let currentPage = 1;
    let filteredReviews = [...allReviews];

    function getFilteredReviews() {

        const searchTerm = searchInput.value.trim().toLowerCase();
        const selectedRating = ratingFilter.value;

        filteredReviews = allReviews.filter(function (review) {

            const reviewText = review.dataset.search || '';
            const reviewRating = review.dataset.rating;

            const matchesSearch = reviewText.includes(searchTerm);

            const matchesRating =
                selectedRating === 'all' ||
                reviewRating === selectedRating;

            return matchesSearch && matchesRating;
        });

        const sortType = sortSelect.value;

        filteredReviews.sort(function (a, b) {

            const ratingA = Number(a.dataset.rating);
            const ratingB = Number(b.dataset.rating);

            const dateA = Number(a.dataset.date);
            const dateB = Number(b.dataset.date);

            switch (sortType) {

                case 'oldest':
                    return dateA - dateB;

                case 'highest':
                    return ratingB - ratingA || dateB - dateA;

                case 'lowest':
                    return ratingA - ratingB || dateB - dateA;

                case 'newest':
                default:
                    return dateB - dateA;
            }
        });

    }

    function renderPagination(totalPages) {

        paginationControls.innerHTML = '';

        if (totalPages <= 1) {
            return;
        }

        const previousButton = document.createElement('button');
        previousButton.type = 'button';
        previousButton.className = 'pagination-btn';
        previousButton.innerHTML = '&laquo;';
        previousButton.disabled = currentPage === 1;

        previousButton.addEventListener('click', function () {
            if (currentPage > 1) {
                currentPage--;
                renderReviews();
            }
        });

        paginationControls.appendChild(previousButton);

        let startPage = Math.max(1, currentPage - 2);
        let endPage = Math.min(totalPages, startPage + 4);

        startPage = Math.max(1, endPage - 4);

        for (let page = startPage; page <= endPage; page++) {

            const pageButton = document.createElement('button');

            pageButton.type = 'button';
            pageButton.className = 'pagination-btn';
            pageButton.textContent = page;

            if (page === currentPage) {
                pageButton.classList.add('active');
                pageButton.setAttribute('aria-current', 'page');
            }

            pageButton.addEventListener('click', function () {
                currentPage = page;
                renderReviews();
            });

            paginationControls.appendChild(pageButton);
        }

        const nextButton = document.createElement('button');
        nextButton.type = 'button';
        nextButton.className = 'pagination-btn';
        nextButton.innerHTML = '&raquo;';
        nextButton.disabled = currentPage === totalPages;

        nextButton.addEventListener('click', function () {
            if (currentPage < totalPages) {
                currentPage++;
                renderReviews();
            }
        });

        paginationControls.appendChild(nextButton);
    }

    function renderReviews() {

        getFilteredReviews();

        const total = filteredReviews.length;
        const totalPages = Math.ceil(total / reviewsPerPage);

        if (totalPages === 0) {
            currentPage = 1;
        } else if (currentPage > totalPages) {
            currentPage = totalPages;
        }

        const startIndex = (currentPage - 1) * reviewsPerPage;
        const endIndex = Math.min(startIndex + reviewsPerPage, total);

        // Hide every review before displaying the selected page.
        allReviews.forEach(function (review) {
            review.style.display = 'none';
        });

        // Display only the reviews belonging to the current page.
        filteredReviews.slice(startIndex, endIndex).forEach(function (review) {
            review.style.display = '';
            reviewList.appendChild(review);
        });

        if (total === 0) {

            noResults.style.display = 'block';
            pagination.style.display = 'none';

            resultCount.textContent = 'No matching reviews';

            return;
        }

        noResults.style.display = 'none';
        pagination.style.display = 'flex';

        resultCount.textContent =
            'Showing ' + (startIndex + 1) +
            '–' + endIndex + ' of ' + total + ' matching reviews';

        paginationInfo.textContent =
            'Page ' + currentPage + ' of ' + totalPages;

        renderPagination(totalPages);
    }

    searchInput.addEventListener('input', function () {
        currentPage = 1;
        renderReviews();
    });

    ratingFilter.addEventListener('change', function () {
        currentPage = 1;
        renderReviews();
    });

    sortSelect.addEventListener('change', function () {
        currentPage = 1;
        renderReviews();
    });

    renderReviews();

});
</script>
<?php endif; ?>

<?php require APP_ROOT . '/app/views/layouts/footer.php'; ?>
