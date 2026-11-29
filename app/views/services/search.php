
<?php require APP_ROOT . '/app/views/layouts/header.php'; ?>

<?php
$searchQuery = $searchQuery ?? '';
$location = $location ?? '';
$services = $services ?? [];
$suggestion = $suggestion ?? null;

$hasServices = !empty($services);

function searchServicePriceLabel($service)
{
    if ($service['price_type'] === 'negotiable') {
        return 'Negotiable';
    }

    $price = '₹' . number_format((float) $service['price'], 0);

    if ($service['price_type'] === 'starting_from') {
        return 'Starting from ' . $price;
    }

    if ($service['price_type'] === 'hourly') {
        return $price . ' / hour';
    }

    return $price;
}
?>

<style>
.search-results-section {
    background: #F7F8FC;
    min-height: 70vh;
}

.search-results-heading {
    background: #FFFFFF;
    border: 1px solid #E8EDF5;
    border-radius: 14px;
    padding: 24px;
    margin-bottom: 30px;
}

.search-results-form {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    gap: 12px;
    margin-top: 22px;
}

.search-results-form input {
    width: 100%;
    min-width: 0;
    padding: 12px 14px;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    outline: none;
    font-size: 14px;
}

.search-results-form input:focus {
    border-color: #2457D6;
    box-shadow: 0 0 0 3px rgba(36, 87, 214, 0.10);
}

.search-results-form button {
    border: none;
    border-radius: 8px;
    background: #2457D6;
    color: #FFFFFF;
    padding: 12px 22px;
    font-weight: 700;
    white-space: nowrap;
}

.search-results-form button:hover {
    background: #1744B5;
}

.search-spelling-suggestion {
    background: #EEF3FF;
    border: 1px solid #D9E4FF;
    border-radius: 10px;
    padding: 15px 18px;
    margin-bottom: 25px;
    color: #17243A;
}

.search-spelling-suggestion a {
    color: #2457D6;
    font-weight: 700;
    text-decoration: none;
}

.search-spelling-suggestion a:hover {
    text-decoration: underline;
}

.search-results-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(175px, 195px));
    justify-content: center;
    gap: 18px;
}

.search-result-card {
    width: 100%;
    background: #FFFFFF;
    border: 1px solid #E8EDF5;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.2s ease;
}

.search-result-card:hover {
    transform: translateY(-3px);
    border-color: #C9D8FF;
    box-shadow: 0 8px 20px rgba(23, 36, 58, 0.08);
}

.search-result-image,
.search-result-image-placeholder {
    width: 100%;
    height: 105px;
    object-fit: cover;
    display: block;
}

.search-result-image-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #F1F4F9;
    color: #94A3B8;
    font-size: 25px;
}

.search-result-content {
    padding: 12px;
}

.search-result-tag {
    display: inline-block;
    background: #EEF3FF;
    color: #2457D6;
    font-size: 9px;
    font-weight: 700;
    padding: 4px 7px;
    border-radius: 4px;
    margin-bottom: 8px;
}

.search-result-title {
    font-size: 13px;
    line-height: 1.4;
    font-weight: 700;
    color: #17243A;
    margin: 0 0 7px;
    min-height: 36px;
}

.search-result-provider {
    font-size: 11px;
    color: #64748B;
    margin-bottom: 7px;
    overflow-wrap: anywhere;
}

.search-result-location {
    font-size: 10px;
    color: #64748B;
    margin-bottom: 10px;
    min-height: 28px;
}

.search-result-rating {
    display: flex;
    align-items: center;
    gap: 4px;
    margin-bottom: 10px;
    font-size: 11px;
}

.search-result-rating .rating-star {
    color: #F59E0B;
}

.search-result-rating .rating-value {
    color: #17243A;
    font-weight: 700;
}

.search-result-rating .rating-count {
    color: #64748B;
}

.search-result-no-rating {
    color: #94A3B8;
    font-size: 10px;
    margin-bottom: 10px;
}

.search-result-price {
    font-size: 14px;
    font-weight: 800;
    color: #2457D6;
    margin-bottom: 11px;
}

.search-result-button {
    display: block;
    width: 100%;
    background: #2457D6;
    color: #FFFFFF;
    text-decoration: none;
    text-align: center;
    padding: 8px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 700;
}

.search-result-button:hover {
    background: #1744B5;
    color: #FFFFFF;
}

.search-empty-state {
    background: #FFFFFF;
    border: 1px solid #E8EDF5;
    border-radius: 14px;
    padding: 50px 20px;
    text-align: center;
}

@media (max-width: 600px) {
    .search-results-form {
        grid-template-columns: 1fr;
    }

    .search-results-form button {
        width: 100%;
    }

    .search-results-heading {
        padding: 18px;
    }

    .search-results-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .search-result-content {
        padding: 10px;
    }

    .search-result-title {
        font-size: 12px;
    }
}
</style>

<section class="search-results-section py-5">

    <div class="container">

        <!-- SEARCH HEADING -->
        <div class="search-results-heading">

            <span class="section-label">SERVORA SEARCH</span>

            <h1 class="mt-2 mb-2">
                Find the right
                <span>service.</span>
            </h1>

            <p class="text-muted mb-0">
                Search for services and local professionals near you.
            </p>

            <!-- SEARCH FORM -->
            <form
                action="<?= APP_URL ?>/services"
                method="GET"
                class="search-results-form"
            >

                <input
                    type="text"
                    name="q"
                    value="<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="What service do you need?"
                    maxlength="100"
                    required
                >

                <input
                    type="text"
                    name="location"
                    value="<?= htmlspecialchars($location, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="City, area or pincode"
                    maxlength="100"
                >

                <button type="submit">
                    <i class="bi bi-search me-1"></i>
                    Search
                </button>

            </form>

        </div>


        <!-- SEARCH RESULTS -->
        <?php if ($hasServices): ?>

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h5 class="fw-bold mb-0">
                    Available Services
                </h5>

                <span class="text-muted small">
                    <?= count($services) ?>
                    <?= count($services) === 1 ? 'service' : 'services' ?>
                    found
                </span>

            </div>

            <div class="search-results-grid">

                <?php foreach ($services as $service): ?>

                    <?php
                    $averageRating = $service['average_rating'] ?? null;
                    $reviewCount = (int) ($service['review_count'] ?? 0);

                    $providerLocation = trim(
                        ($service['city'] ?? '') . ', ' .
                        ($service['state'] ?? ''),
                        ', '
                    );

                    if ($providerLocation === '') {
                        $providerLocation = $service['provider_address'] ?? '';
                    }

                    $serviceDetailsUrl = APP_URL
                        . '/service/details?id='
                        . (int) $service['id'];
                    ?>

                    <div class="search-result-card">

                        <!-- SERVICE IMAGE -->
                        <?php if (!empty($service['service_image'])): ?>

                            <img
                                src="<?= APP_URL . '/' . htmlspecialchars(ltrim($service['service_image'], '/'), ENT_QUOTES, 'UTF-8') ?>"
                                class="search-result-image"
                                alt="<?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>"
                                loading="lazy"
                            >

                        <?php else: ?>

                            <div class="search-result-image-placeholder">
                                <i class="bi bi-tools"></i>
                            </div>

                        <?php endif; ?>


                        <div class="search-result-content">

                            <span class="search-result-tag">
                                <?= htmlspecialchars($service['subcategory_name'] ?? 'Service', ENT_QUOTES, 'UTF-8') ?>
                            </span>

                            <h3 class="search-result-title">
                                <?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <div class="search-result-provider">
                                <i class="bi bi-person me-1"></i>
                                <?= htmlspecialchars($service['business_name'] ?? $service['provider_name'] ?? 'Local Professional', ENT_QUOTES, 'UTF-8') ?>
                            </div>

                            <div class="search-result-location">
                                <i class="bi bi-geo-alt me-1"></i>
                                <?= htmlspecialchars($providerLocation, ENT_QUOTES, 'UTF-8') ?>
                            </div>


                            <!-- CUSTOMER RATING -->
                            <?php if ($reviewCount > 0 && $averageRating !== null): ?>

                                <div class="search-result-rating">

                                    <i class="bi bi-star-fill rating-star"></i>

                                    <span class="rating-value">
                                        <?= number_format((float) $averageRating, 1) ?>
                                    </span>

                                    <span class="rating-count">
                                        (<?= $reviewCount ?>)
                                    </span>

                                </div>

                            <?php else: ?>

                                <div class="search-result-no-rating">
                                    No reviews yet
                                </div>

                            <?php endif; ?>


                            <!-- PRICE -->
                            <div class="search-result-price">
                                <?= htmlspecialchars(searchServicePriceLabel($service), ENT_QUOTES, 'UTF-8') ?>
                            </div>


                            <!-- SERVICE DETAILS -->
                            <a
                                href="<?= htmlspecialchars($serviceDetailsUrl, ENT_QUOTES, 'UTF-8') ?>"
                                class="search-result-button"
                            >
                                View Details
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>


        <!-- NO RESULTS -->
        <?php else: ?>

            <div class="search-empty-state">

                <i class="bi bi-search display-3 text-secondary"></i>

                <h3 class="fw-bold mt-3">
                    No services found
                </h3>

                <p class="text-muted mx-auto" style="max-width: 500px;">

                    We couldn't find services matching
                    <strong>
                        <?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>
                    </strong>

                    <?php if ($location !== ''): ?>
                        in
                        <strong>
                            <?= htmlspecialchars($location, ENT_QUOTES, 'UTF-8') ?>
                        </strong>
                    <?php endif; ?>.

                </p>


                <!-- SPELLING SUGGESTION -->
                <?php if (!empty($suggestion)): ?>

                    <?php
                    $suggestionUrl = APP_URL . '/services?q='
                        . urlencode($suggestion)
                        . '&location='
                        . urlencode($location);
                    ?>

                    <div class="search-spelling-suggestion text-start">

                        <i class="bi bi-lightbulb me-1"></i>

                        Did you mean

                        <a href="<?= htmlspecialchars($suggestionUrl, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($suggestion, ENT_QUOTES, 'UTF-8') ?>
                        </a>?

                    </div>

                <?php endif; ?>


                <p class="text-muted small">
                    Try checking your spelling or searching another area.
                </p>

                <a href="<?= APP_URL ?>/#services"
                   class="btn btn-primary mt-2">

                    <i class="bi bi-grid me-2"></i>
                    Browse Categories

                </a>

            </div>

        <?php endif; ?>

    </div>

</section>

<?php require APP_ROOT . '/app/views/layouts/footer.php'; ?>
