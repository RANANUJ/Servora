
<?php
require APP_ROOT . '/app/views/layouts/header.php';

/*
|--------------------------------------------------------------------------
| Prepare page data
|--------------------------------------------------------------------------
*/

$category = $category ?? null;
$services = is_array($services ?? null) ? $services : [];
$categories = is_array($categories ?? null) ? $categories : [];
$mainCategories = is_array($mainCategories ?? null) ? $mainCategories : [];
$subcategories = is_array($subcategories ?? null) ? $subcategories : [];

$searchQuery = $searchQuery ?? trim($_GET['q'] ?? '');
$searchLocation = $searchLocation ?? trim($_GET['location'] ?? '');

$escape = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

/*
|--------------------------------------------------------------------------
| Price label
|--------------------------------------------------------------------------
*/

$priceLabel = static function ($service) {

    $type = $service['price_type'] ?? 'fixed';
    $price = $service['price'] ?? null;

    if ($type === 'negotiable') {
        return 'Negotiable';
    }

    if ($price === null || $price === '' || !is_numeric($price)) {
        return 'Price on request';
    }

    $formatted = '₹' . number_format((float) $price, 0);

    if ($type === 'starting_from') {
        return 'From ' . $formatted;
    }

    if ($type === 'hourly') {
        return $formatted . '/hr';
    }

    return $formatted;
};

/*
|--------------------------------------------------------------------------
| Service image URL
|--------------------------------------------------------------------------
*/

$imageUrl = static function ($image) {

    $image = trim((string) $image);

    if ($image === '') {
        return '';
    }

    if (
        strpos($image, 'https://') === 0 ||
        strpos($image, 'http://') === 0
    ) {
        return $image;
    }

    if (strpos($image, '/') === 0) {
        return APP_URL . $image;
    }

    if (strpos($image, 'uploads/') === 0) {
        return APP_URL . '/' . $image;
    }

    return APP_URL . '/uploads/services/' . $image;
};

/*
|--------------------------------------------------------------------------
| Normalize category data
|--------------------------------------------------------------------------
| services.category_id stores the subcategory ID.
|--------------------------------------------------------------------------
*/

$allCategoryRows = [];

/* Collect flat category records. */
foreach ([$categories, $subcategories] as $categoryCollection) {

    foreach ($categoryCollection as $item) {

        if (!is_array($item)) {
            continue;
        }

        $id = (int) ($item['id'] ?? 0);

        if ($id > 0) {
            $allCategoryRows[$id] = $item;
        }
    }
}

/* Collect main categories and their nested subcategories. */
foreach ($mainCategories as $mainItem) {

    if (!is_array($mainItem)) {
        continue;
    }

    $mainId = (int) ($mainItem['id'] ?? 0);

    if ($mainId <= 0) {
        continue;
    }

    if (!isset($allCategoryRows[$mainId])) {
        $allCategoryRows[$mainId] = $mainItem;
    }

    if (
        !empty($mainItem['subcategories']) &&
        is_array($mainItem['subcategories'])
    ) {

        foreach ($mainItem['subcategories'] as $child) {

            if (!is_array($child)) {
                continue;
            }

            $childId = (int) ($child['id'] ?? 0);

            if ($childId <= 0) {
                continue;
            }

            $child['parent_id'] = $mainId;
            $allCategoryRows[$childId] = $child;
        }
    }
}

/* Identify main categories if they were not supplied separately. */
if (empty($mainCategories)) {

    foreach ($allCategoryRows as $item) {

        if ((int) ($item['parent_id'] ?? 0) === 0) {
            $mainCategories[] = $item;
        }
    }
}

/*
|--------------------------------------------------------------------------
| Create category maps
|--------------------------------------------------------------------------
*/

$subcategoryParentMap = [];
$subcategoryNameMap = [];
$subcategoryGroups = [];
$mainCategoryNameMap = [];

foreach ($mainCategories as $mainCategory) {

    $mainId = (int) ($mainCategory['id'] ?? 0);

    if ($mainId > 0) {

        $mainCategoryNameMap[$mainId] =
            $mainCategory['name'] ?? '';

        $subcategoryGroups[$mainId] = [];
    }
}

/*
 * Build the subcategory groups from ALL normalized records.
 * This supports both flat and nested category data.
 */
foreach ($allCategoryRows as $subcategory) {

    $subcategoryId = (int) ($subcategory['id'] ?? 0);
    $parentId = (int) ($subcategory['parent_id'] ?? 0);
    $subcategoryName = trim((string) ($subcategory['name'] ?? ''));

    if (
        $subcategoryId <= 0 ||
        $parentId <= 0 ||
        $subcategoryName === '' ||
        !isset($subcategoryGroups[$parentId])
    ) {
        continue;
    }

    $subcategoryParentMap[$subcategoryId] = $parentId;
    $subcategoryNameMap[$subcategoryId] = $subcategoryName;

    $subcategoryGroups[$parentId][] = [
        'id' => $subcategoryId,
        'name' => $subcategoryName
    ];
}

/*
|--------------------------------------------------------------------------
| Prepare JSON for JavaScript
|--------------------------------------------------------------------------
*/

$categoryJson = json_encode(
    $subcategoryGroups,
    JSON_HEX_TAG |
    JSON_HEX_APOS |
    JSON_HEX_QUOT |
    JSON_HEX_AMP
);

if ($categoryJson === false) {
    $categoryJson = '{}';
}

$mainCategoryJson = json_encode(
    $mainCategoryNameMap,
    JSON_HEX_TAG |
    JSON_HEX_APOS |
    JSON_HEX_QUOT |
    JSON_HEX_AMP
);

if ($mainCategoryJson === false) {
    $mainCategoryJson = '{}';
}

/*
|--------------------------------------------------------------------------
| Prepare horizontal category list
|--------------------------------------------------------------------------
*/

$horizontalSubcategories = [];

foreach ($allCategoryRows as $item) {

    $id = (int) ($item['id'] ?? 0);
    $parentId = (int) ($item['parent_id'] ?? 0);
    $name = trim((string) ($item['name'] ?? ''));

    if ($id > 0 && $parentId > 0 && $name !== '') {

        $horizontalSubcategories[] = [
            'id' => $id,
            'parent_id' => $parentId,
            'name' => $name
        ];
    }
}

$categoryName = $category['name'] ?? 'Explore Services';
?>

<style>
/* =========================================================
   SERVORA SERVICES PAGE
========================================================= */

.servora-services {
    background: #f7f7f8;
    color: #172033;
    min-height: 70vh;
    padding: 24px 0 65px;
}

.servora-services *,
.servora-services *::before,
.servora-services *::after {
    box-sizing: border-box;
}

.servora-services-container {
    width: min(1440px, calc(100% - 40px));
    margin: 0 auto;
}

/* SEARCH */

.sv-search-category-section {
    background: #fff;
    border: 1px solid #eceef2;
    border-radius: 18px;
    padding: 16px 18px 10px;
    margin-bottom: 22px;
    box-shadow: 0 6px 24px rgba(23, 32, 51, .045);
}

.sv-search-box {
    background: transparent;
    border: 0;
    padding: 0;
    box-shadow: none;
}

.sv-search-form {
    display: grid;
    grid-template-columns: 1.4fr 1fr auto;
    gap: 10px;
}

.sv-search-field {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    height: 46px;
    padding: 0 14px;
    border: 1px solid #edf0f4;
    border-radius: 10px;
    background: #f7f8fa;
}

.sv-search-field:focus-within {
    background: #fff;
    border-color: #d21216;
    box-shadow: 0 0 0 3px rgba(210, 18, 22, .06);
}

.sv-search-field i {
    color: #929aa8;
    font-size: 16px;
}

.sv-search-field input {
    width: 100%;
    min-width: 0;
    border: 0;
    outline: 0;
    background: transparent;
    color: #172033;
    font-size: 13px;
}

.sv-search-field input::placeholder {
    color: #9ba3af;
}

.sv-search-submit {
    height: 46px;
    padding: 0 24px;
    border: 0;
    border-radius: 10px;
    background: #d21216;
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    transition: .2s ease;
}

.sv-search-submit:hover {
    background: #b90e12;
}

/* HORIZONTAL CATEGORY NAVIGATION */

.sv-category-navigation {
    display: flex;
    align-items: center;
    gap: 8px;
    width: 100%;
    margin: 12px 0 0;
    padding-top: 12px;
    border-top: 1px solid #f0f1f4;
}

.sv-category-arrow {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 35px;
    width: 35px;
    height: 35px;
    border: 1px solid #e9ecf1;
    border-radius: 50%;
    background: #f7f8fa;
    color: #d21216;
    font-size: 15px;
    cursor: pointer;
    transition: .2s ease;
}

.sv-category-arrow:hover {
    background: #d21216;
    border-color: #d21216;
    color: #fff;
}

.sv-category-arrow:disabled {
    opacity: .35;
    cursor: not-allowed;
}

.sv-category-strip {
    display: flex;
    align-items: center;
    flex: 1;
    gap: 9px;
    min-width: 0;
    overflow-x: auto;
    overflow-y: hidden;
    padding: 5px 2px 10px;
    scrollbar-width: thin;
    scrollbar-color: #d21216 #eeeeee;
    scroll-behavior: smooth;
    cursor: grab;
    -webkit-overflow-scrolling: touch;
}

.sv-category-strip::-webkit-scrollbar {
    height: 5px;
}

.sv-category-strip::-webkit-scrollbar-track {
    background: #eeeeee;
    border-radius: 10px;
}

.sv-category-strip::-webkit-scrollbar-thumb {
    background: #d21216;
    border-radius: 10px;
}

.sv-category-strip.is-dragging {
    cursor: grabbing;
    scroll-behavior: auto;
    user-select: none;
}

.sv-category-pill {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 38px;
    padding: 0 16px;
    border: 1px solid #e9ecf1;
    border-radius: 999px;
    background: #f7f8fa;
    color: #687284;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    cursor: pointer;
    transition: .2s ease;
}

.sv-category-pill:hover {
    background: #fff1f1;
    border-color: #d21216;
    color: #d21216;
}

.sv-category-pill.active {
    background: #d21216;
    border-color: #d21216;
    color: #fff;
    box-shadow: 0 5px 13px rgba(210, 18, 22, .15);
}

/* MAIN LAYOUT */

.sv-listing-layout {
    display: grid;
    grid-template-columns: 245px minmax(0, 1fr);
    gap: 22px;
    align-items: start;
}

/* FILTER SIDEBAR */

.sv-filter-panel {
    position: sticky;
    top: 20px;
    padding: 19px;
    border: 1px solid #eceef2;
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 5px 20px rgba(23, 32, 51, .035);
}

.sv-filter-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 16px;
    border-bottom: 1px solid #f0f1f4;
}

.sv-filter-top h3 {
    margin: 0;
    color: #172033;
    font-size: 15px;
    font-weight: 800;
}

.sv-filter-top h3 i {
    margin-right: 7px;
    color: #d21216;
}

.sv-filter-reset {
    padding: 0;
    border: 0;
    background: transparent;
    color: #d21216;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}

.sv-filter-section {
    padding: 12px 0;
    border-bottom: 1px solid #edf0f5;
}

.sv-filter-section:last-child {
    border-bottom: 0;
    padding-bottom: 0;
}

.sv-filter-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 0;
    border: 0;
    background: transparent;
    color: #172033;
    font-size: 13px;
    font-weight: 700;
    text-align: left;
}

.sv-filter-heading i {
    color: #64748b;
}

.sv-filter-chevron {
    transition: transform .2s ease;
}

.sv-filter-heading[aria-expanded="false"] .sv-filter-chevron {
    transform: rotate(180deg);
}

.sv-filter-label {
    display: block;
    margin: 12px 0 6px;
    color: #64748b;
    font-size: 11px;
    font-weight: 600;
}

#svMainCategory {
    border-color: #e5eaf1;
    border-radius: 8px;
    font-size: 12px;
    padding: 7px 10px;
    cursor: pointer;
}

#svMainCategory:focus {
    border-color: #d21216;
    box-shadow: 0 0 0 3px rgba(210, 18, 22, .07);
}

.sv-subcategory-list {
    max-height: 145px;
    overflow-y: auto;
    padding-right: 4px;
}

.sv-subcategory-option {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 2px;
    color: #526078;
    font-size: 12px;
    cursor: pointer;
}

.sv-subcategory-option input {
    width: 14px;
    height: 14px;
    margin: 0;
    accent-color: #d21216;
}

.sv-subcategory-option:hover {
    color: #d21216;
}

.sv-subcategory-empty {
    padding: 7px 0;
    color: #929aa8;
    font-size: 11px;
}

/* PRICE AND RATING */

.sv-filter-section h4 {
    margin: 0 0 12px;
    color: #293448;
    font-size: 12px;
    font-weight: 800;
}

.sv-filter-options {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.sv-filter-option {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #737d8d;
    font-size: 12px;
    cursor: pointer;
}

.sv-filter-option input {
    width: 15px;
    height: 15px;
    margin: 0;
    accent-color: #d21216;
}

.sv-filter-option .stars {
    color: #f2a21a;
    letter-spacing: 1px;
}

/* RESULTS TOOLBAR */

.sv-results {
    min-width: 0;
}

.sv-results-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 8px;
}

.sv-results-title {
    margin: 0;
    color: #172033;
    font-size: 16px;
    font-weight: 800;
}

.sv-results-title span {
    margin-left: 5px;
    color: #8b93a0;
    font-size: 12px;
    font-weight: 500;
}

.sv-sort {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #8a92a0;
    font-size: 11px;
    white-space: nowrap;
}

.sv-sort select {
    height: 37px;
    max-width: 170px;
    padding: 0 10px;
    border: 1px solid #e8ebf0;
    border-radius: 9px;
    background: #fff;
    color: #4d586a;
    font-size: 11px;
    font-weight: 600;
    outline: none;
}

/* CATEGORY CONTEXT */

.sv-category-context {
    display: none;
    margin: 0 0 14px;
    padding: 8px 11px;
    border: 1px solid #f2dddd;
    border-radius: 8px;
    background: #fffafa;
    color: #737d8d;
    font-size: 11px;
}

.sv-category-context strong {
    color: #d21216;
    font-weight: 800;
}

/* SERVICE CARDS */

.sv-service-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
}

.sv-service-card {
    min-width: 0;
    overflow: hidden;
    border: 1px solid #eceef2;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 3px 14px rgba(23, 32, 51, .04);
    transition: transform .22s ease, box-shadow .22s ease;
}

.sv-service-card:hover {
    transform: translateY(-3px);
    border-color: #f0d4d5;
    box-shadow: 0 10px 24px rgba(23, 32, 51, .09);
}

.sv-service-image-wrap {
    position: relative;
    height: 125px;
    overflow: hidden;
    background: #f0f1f4;
}

.sv-service-image {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .35s ease;
}

.sv-service-card:hover .sv-service-image {
    transform: scale(1.04);
}

.sv-service-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #fff0f0, #f1f2f5);
    color: #d21216;
}

.sv-service-placeholder i {
    font-size: 30px;
    opacity: .7;
}

.sv-service-category {
    position: absolute;
    left: 9px;
    bottom: 9px;
    max-width: calc(100% - 18px);
    overflow: hidden;
    padding: 5px 8px;
    border-radius: 6px;
    background: rgba(255, 255, 255, .96);
    color: #d21216;
    font-size: 9px;
    font-weight: 800;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.sv-service-body {
    padding: 12px;
}

.sv-service-title {
    display: -webkit-box;
    min-height: 36px;
    margin: 0 0 7px;
    overflow: hidden;
    color: #172033;
    font-size: 13px;
    line-height: 1.4;
    font-weight: 800;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.sv-service-rating {
    display: flex;
    align-items: center;
    gap: 5px;
    margin-bottom: 9px;
    color: #697386;
    font-size: 10px;
    font-weight: 700;
}

.sv-service-rating i {
    color: #f2a21a;
    font-size: 10px;
}

.sv-service-rating .review-count {
    color: #969daa;
    font-weight: 500;
}

.sv-service-provider {
    overflow: hidden;
    min-height: 15px;
    margin-bottom: 10px;
    color: #7b8493;
    font-size: 10px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.sv-service-provider i {
    margin-right: 4px;
    color: #9ba2ae;
}

.sv-service-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding-top: 10px;
    border-top: 1px solid #f0f1f4;
}

.sv-service-price {
    min-width: 0;
    color: #172033;
    font-size: 14px;
    font-weight: 800;
}

.sv-service-price small {
    display: block;
    margin-bottom: 3px;
    color: #969daa;
    font-size: 9px;
    font-weight: 600;
}

.sv-service-price.negotiable {
    font-size: 11px;
}

.sv-service-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    flex-shrink: 0;
    min-height: 32px;
    padding: 0 10px;
    border-radius: 8px;
    background: #d21216;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s ease;
}

.sv-service-button:hover {
    background: #b90e12;
    color: #fff;
}

/* EMPTY STATES */

.sv-empty-state,
.sv-filter-empty {
    padding: 45px 20px;
    border: 1px dashed #dfe3e9;
    border-radius: 15px;
    background: #fff;
    text-align: center;
}

.sv-empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 60px;
    height: 60px;
    margin: 0 auto 15px;
    border-radius: 18px;
    background: #fff0f0;
    color: #d21216;
    font-size: 24px;
}

.sv-empty-state h3 {
    margin: 0 0 8px;
    color: #172033;
    font-size: 18px;
    font-weight: 800;
}

.sv-empty-state p {
    margin: 0;
    color: #87909e;
    font-size: 13px;
}

.sv-empty-state a {
    display: inline-flex;
    margin-top: 17px;
    padding: 10px 16px;
    border-radius: 9px;
    background: #d21216;
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
}

.sv-filter-empty {
    display: none;
    margin-top: 5px;
    color: #87909e;
    font-size: 13px;
}

/* RESPONSIVE */

@media (max-width: 1200px) {
    .sv-service-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .sv-service-image-wrap {
        height: 130px;
    }
}

@media (max-width: 900px) {
    .sv-listing-layout {
        grid-template-columns: 220px minmax(0, 1fr);
        gap: 15px;
    }

    .sv-filter-panel {
        padding: 15px;
    }

    .sv-service-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .servora-services {
        padding-top: 15px;
    }

    .servora-services-container {
        width: calc(100% - 24px);
    }

    .sv-search-category-section {
        padding: 12px 11px 8px;
        border-radius: 14px;
    }

    .sv-search-form {
        grid-template-columns: 1fr;
        gap: 8px;
    }

    .sv-search-field,
    .sv-search-submit {
        height: 42px;
    }

    .sv-category-navigation {
        margin-top: 10px;
        padding-top: 10px;
    }

    .sv-category-arrow {
        flex-basis: 30px;
        width: 30px;
        height: 30px;
    }

    .sv-category-pill {
        min-height: 34px;
        padding: 0 12px;
        font-size: 11px;
    }

    .sv-listing-layout {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .sv-filter-panel {
        position: static;
    }

    .sv-service-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .sv-service-image-wrap {
        height: 105px;
    }

    .sv-service-body {
        padding: 10px;
    }

    .sv-service-title {
        min-height: 34px;
        font-size: 12px;
    }

    .sv-service-rating {
        gap: 4px;
        margin-bottom: 8px;
        font-size: 9px;
    }

    .sv-service-provider {
        margin-bottom: 8px;
        font-size: 9px;
    }

    .sv-service-footer {
        align-items: flex-start;
        flex-direction: column;
        gap: 8px;
        padding-top: 9px;
    }

    .sv-service-price {
        font-size: 13px;
    }

    .sv-service-button {
        width: 100%;
        min-height: 31px;
    }
}

@media (max-width: 360px) {
    .sv-service-grid {
        grid-template-columns: 1fr;
    }

    .sv-service-image-wrap {
        height: 150px;
    }

    .sv-service-footer {
        align-items: center;
        flex-direction: row;
    }

    .sv-service-button {
        width: auto;
    }
}
</style>

<section class="servora-services">
    <div class="servora-services-container">

        <!-- SEARCH AND CATEGORY SECTION -->

        <div class="sv-search-category-section">

            <div class="sv-search-box">

                <form
                    action="<?= APP_URL; ?>/services"
                    method="GET"
                    class="sv-search-form"
                >

                    <label class="sv-search-field">
                        <i class="bi bi-search"></i>

                        <input
                            type="text"
                            name="q"
                            value="<?= $escape($searchQuery); ?>"
                            placeholder="What service are you looking for?"
                        >
                    </label>

                    <label class="sv-search-field">
                        <i class="bi bi-geo-alt"></i>

                        <input
                            type="text"
                            name="location"
                            value="<?= $escape($searchLocation); ?>"
                            placeholder="City or area"
                        >
                    </label>

                    <button type="submit" class="sv-search-submit">
                        Search
                    </button>

                </form>

            </div>

            <!-- HORIZONTAL CATEGORY NAVIGATION -->

            <div class="sv-category-navigation">

                <button
                    type="button"
                    class="sv-category-arrow"
                    id="svCategoryLeft"
                    aria-label="Scroll categories left"
                >
                    <i class="bi bi-chevron-left"></i>
                </button>

                <div class="sv-category-strip" id="svCategoryStrip">

                    <button
                        type="button"
                        class="sv-category-pill active"
                        data-filter-main="all"
                        data-filter-sub="all"
                    >
                        <i class="bi bi-grid"></i>
                        All Services
                    </button>

                    <?php foreach ($horizontalSubcategories as $subcategory): ?>

                        <button
                            type="button"
                            class="sv-category-pill"
                            data-filter-main="<?= (int) $subcategory['parent_id']; ?>"
                            data-filter-sub="<?= (int) $subcategory['id']; ?>"
                        >
                            <i class="bi bi-grid-1x2"></i>
                            <?= $escape($subcategory['name']); ?>
                        </button>

                    <?php endforeach; ?>

                </div>

                <button
                    type="button"
                    class="sv-category-arrow"
                    id="svCategoryRight"
                    aria-label="Scroll categories right"
                >
                    <i class="bi bi-chevron-right"></i>
                </button>

            </div>

        </div>

        <!-- MAIN LISTING LAYOUT -->

        <div class="sv-listing-layout">

            <!-- FILTER SIDEBAR -->

            <aside class="sv-filter-panel">

                <div class="sv-filter-top">

                    <h3>
                        <i class="bi bi-sliders2"></i>
                        Filters
                    </h3>

                    <button
                        type="button"
                        class="sv-filter-reset"
                        id="svResetFilters"
                    >
                        Reset
                    </button>

                </div>

                <div class="sv-filter-content">

                    <!-- CATEGORY FILTER -->

                    <div class="sv-filter-section">

                        <button
                            class="sv-filter-heading"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#svCategoryFilter"
                            aria-expanded="true"
                            aria-controls="svCategoryFilter"
                        >
                            <span>
                                <i class="bi bi-grid me-2"></i>
                                Category
                            </span>

                            <i class="bi bi-chevron-up sv-filter-chevron"></i>
                        </button>

                        <div class="collapse show" id="svCategoryFilter">

                            <div class="mb-3">

                                <label
                                    for="svMainCategory"
                                    class="sv-filter-label"
                                >
                                    Main category
                                </label>

                                <select
                                    id="svMainCategory"
                                    class="form-select form-select-sm"
                                >

                                    <option value="">
                                        All categories
                                    </option>

                                    <?php foreach ($mainCategories as $mainCategory): ?>

                                        <?php
                                        $mainId = (int) ($mainCategory['id'] ?? 0);
                                        $mainName = $mainCategory['name'] ?? '';
                                        ?>

                                        <?php if ($mainId > 0): ?>

                                            <option
                                                value="<?= $mainId; ?>"
                                                data-category-name="<?= $escape($mainName); ?>"
                                            >
                                                <?= $escape($mainName); ?>
                                            </option>

                                        <?php endif; ?>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <!-- SUBCATEGORY CHECKBOXES -->

                            <div id="svSubcategorySection" class="d-none">

                                <label class="sv-filter-label">
                                    Choose subcategories
                                </label>

                                <div
                                    id="svSubcategoryList"
                                    class="sv-subcategory-list"
                                >
                                    <div class="sv-subcategory-empty">
                                        Select a main category first.
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- PRICE FILTER -->

                    <div class="sv-filter-section">

                        <h4>Price range</h4>

                        <div class="sv-filter-options">

                            <label class="sv-filter-option">
                                <input
                                    type="radio"
                                    name="svPriceFilter"
                                    value="all"
                                    checked
                                >
                                Any price
                            </label>

                            <label class="sv-filter-option">
                                <input
                                    type="radio"
                                    name="svPriceFilter"
                                    value="under500"
                                >
                                Under ₹500
                            </label>

                            <label class="sv-filter-option">
                                <input
                                    type="radio"
                                    name="svPriceFilter"
                                    value="500to1500"
                                >
                                ₹500 – ₹1,500
                            </label>

                            <label class="sv-filter-option">
                                <input
                                    type="radio"
                                    name="svPriceFilter"
                                    value="above1500"
                                >
                                ₹1,500+
                            </label>

                        </div>

                    </div>

                    <!-- RATING FILTER -->

                    <div class="sv-filter-section">

                        <h4>Customer rating</h4>

                        <div class="sv-filter-options">

                            <label class="sv-filter-option">
                                <input
                                    type="radio"
                                    name="svRatingFilter"
                                    value="all"
                                    checked
                                >
                                All ratings
                            </label>

                            <label class="sv-filter-option">
                                <input
                                    type="radio"
                                    name="svRatingFilter"
                                    value="4"
                                >
                                <span class="stars">★★★★</span>
                                4.0 and above
                            </label>

                            <label class="sv-filter-option">
                                <input
                                    type="radio"
                                    name="svRatingFilter"
                                    value="3"
                                >
                                <span class="stars">★★★</span>
                                3.0 and above
                            </label>

                        </div>

                    </div>

                </div>

            </aside>

            <!-- SERVICE RESULTS -->

            <div class="sv-results">

                <div class="sv-results-toolbar">

                    <div>
                        <h2 class="sv-results-title">
                            Services
                            <span id="svVisibleCount">
                                (<?= count($services); ?>)
                            </span>
                        </h2>

                        <div
                            id="svSelectedCategoryText"
                            style="font-size:11px;color:#8992a1;margin-top:4px;"
                        >
                            Showing services in all categories
                        </div>
                    </div>

                    <label class="sv-sort">
                        Sort

                        <select id="svSortSelect">
                            <option value="recommended">Recommended</option>
                            <option value="price-low">Price: Low to high</option>
                            <option value="rating-high">Top rated</option>
                        </select>
                    </label>

                </div>

                <!-- SERVICE CARDS -->

                <div class="sv-service-grid" id="svServiceGrid">

                    <?php foreach ($services as $service): ?>

                        <?php
                        $serviceId = (int) ($service['id'] ?? 0);
                        $serviceTitle = $service['title'] ?? 'Service';

                        $subcategoryId = (int) ($service['category_id'] ?? 0);

/*
|--------------------------------------------------------------------------
| Get the main category ID
|--------------------------------------------------------------------------
| First check the category map.
| If it is not available, use main_category_id from the database query.
|--------------------------------------------------------------------------
*/

$mainCategoryId = (int) (
    $subcategoryParentMap[$subcategoryId]
    ?? $service['main_category_id']
    ?? 0
);

/* Get the subcategory name */
$subcategoryName =
    $subcategoryNameMap[$subcategoryId]
    ?? $service['subcategory_name']
    ?? $service['category_name']
    ?? '';

                        $rating = (float) ($service['average_rating'] ?? 0);
                        $reviewCount = (int) ($service['review_count'] ?? 0);

                        $price = $service['price'] ?? 0;
                        $priceType = $service['price_type'] ?? 'fixed';

                        $providerName =
                            $service['business_name']
                            ?? $service['provider_business_name']
                            ?? $service['provider_name']
                            ?? '';

                        $city = trim((string) ($service['city'] ?? ''));
                        $state = trim((string) ($service['state'] ?? ''));

                        $serviceLocation = trim(
                            $city .
                            ($city !== '' && $state !== '' ? ', ' : '') .
                            $state
                        );

                        $image = $imageUrl(
                            $service['service_image'] ?? ''
                        );

                        $numericPrice = is_numeric($price)
                            ? (float) $price
                            : 0;
                        ?>

                        <article
                            class="sv-service-card"
                            data-service-card
                            data-main-category="<?= $mainCategoryId; ?>"
                            data-subcategory="<?= $subcategoryId; ?>"
                            data-price="<?= $numericPrice; ?>"
                            data-price-type="<?= $escape($priceType); ?>"
                            data-rating="<?= $rating; ?>"
                        >

                            <div class="sv-service-image-wrap">

                                <?php if ($image !== ''): ?>

                                    <img
                                        src="<?= $escape($image); ?>"
                                        alt="<?= $escape($serviceTitle); ?>"
                                        class="sv-service-image"
                                        loading="lazy"
                                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                                    >

                                    <div
                                        class="sv-service-placeholder"
                                        style="display:none;"
                                    >
                                        <i class="bi bi-tools"></i>
                                    </div>

                                <?php else: ?>

                                    <div class="sv-service-placeholder">
                                        <i class="bi bi-tools"></i>
                                    </div>

                                <?php endif; ?>

                                <?php if ($subcategoryName !== ''): ?>

                                    <span class="sv-service-category">
                                        <?= $escape($subcategoryName); ?>
                                    </span>

                                <?php endif; ?>

                            </div>

                            <div class="sv-service-body">

                                <h3 class="sv-service-title">
                                    <?= $escape($serviceTitle); ?>
                                </h3>

                                <!-- RATING -->

                                <div class="sv-service-rating">

                                    <?php if ($rating > 0): ?>

                                        <i class="bi bi-star-fill"></i>

                                        <?= number_format($rating, 1); ?>

                                        <?php if ($reviewCount > 0): ?>

                                            <span class="review-count">
                                                (<?= $reviewCount; ?> reviews)
                                            </span>

                                        <?php endif; ?>

                                    <?php else: ?>

                                        <i class="bi bi-star"></i>
                                        New service

                                    <?php endif; ?>

                                </div>

                                <!-- PROVIDER -->

                                <div class="sv-service-provider">

                                    <?php if ($providerName !== ''): ?>

                                        <i class="bi bi-person-check"></i>
                                        <?= $escape($providerName); ?>

                                    <?php else: ?>

                                        <i class="bi bi-shield-check"></i>
                                        Professional service

                                    <?php endif; ?>

                                    <?php if ($serviceLocation !== ''): ?>

                                        <span class="ms-1">
                                            · <?= $escape($serviceLocation); ?>
                                        </span>

                                    <?php endif; ?>

                                </div>

                                <!-- PRICE AND DETAILS -->

                                <div class="sv-service-footer">

                                    <div class="sv-service-price <?= $priceType === 'negotiable' ? 'negotiable' : ''; ?>">

                                        <small>Service price</small>

                                        <?= $escape($priceLabel($service)); ?>

                                    </div>

                                    <a
                                        href="<?= APP_URL; ?>/service/details?id=<?= $serviceId; ?>"
                                        class="sv-service-button"
                                    >
                                        View details
                                        <i class="bi bi-arrow-up-right"></i>
                                    </a>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

                <!-- FILTER EMPTY MESSAGE -->

                <div class="sv-filter-empty" id="svFilterEmpty">
                    No services match these filters.
                    Try changing your selection.
                </div>

                <!-- NO SERVICES IN DATABASE -->

                <?php if (empty($services)): ?>

                    <div class="sv-empty-state">

                        <div class="sv-empty-icon">
                            <i class="bi bi-search"></i>
                        </div>

                        <h3>No services available</h3>

                        <p>
                            There are currently no services to display.
                            Please check back later.
                        </p>

                        <a href="<?= APP_URL; ?>/services">
                            Explore all services
                        </a>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>
</section>

<script>
/*
|--------------------------------------------------------------------------
| Servora service filters
|--------------------------------------------------------------------------
| Wait for the page and footer scripts to finish loading.
| This also ensures jQuery is available if it is loaded in the footer.
|--------------------------------------------------------------------------
*/

window.addEventListener('load', function () {

    if (typeof window.jQuery === 'undefined') {
        console.error('Servora: jQuery is not loaded.');
        return;
    }

    (function ($) {

        $(function () {

            const grid = $('#svServiceGrid');

            if (!grid.length) {
                return;
            }

            const cards = grid.find('[data-service-card]');

            const mainCategorySelect = $('#svMainCategory');
            const subcategorySection = $('#svSubcategorySection');
            const subcategoryList = $('#svSubcategoryList');

            const categoryButtons = $('.sv-category-pill');

            const priceFilters = $('input[name="svPriceFilter"]');
            const ratingFilters = $('input[name="svRatingFilter"]');

            const sortSelect = $('#svSortSelect');
            const resetButton = $('#svResetFilters');

            const countElement = $('#svVisibleCount');
            const emptyElement = $('#svFilterEmpty');
            const selectedCategoryText = $('#svSelectedCategoryText');

            const categoryData = <?= $categoryJson; ?>;
            const mainCategoryNames = <?= $mainCategoryJson; ?>;

            let selectedMainCategory = 'all';
            let selectedSubcategories = [];

            /*
            |--------------------------------------------------------------------------
            | Get selected radio value
            |--------------------------------------------------------------------------
            */

            function getRadioValue(elements) {

                const checked = elements.filter(':checked').first();

                return checked.length ? checked.val() : 'all';
            }

            /*
            |--------------------------------------------------------------------------
            | Load subcategories
            |--------------------------------------------------------------------------
            */

            function loadSubcategories(mainCategoryId) {

                subcategoryList.empty();
                selectedSubcategories = [];

                if (!mainCategoryId) {

                    subcategorySection.addClass('d-none');

                    return;
                }

                const subcategories =
                    categoryData[String(mainCategoryId)] || [];

                subcategorySection.removeClass('d-none');

                if (!subcategories.length) {

                    subcategoryList.html(
                        '<div class="sv-subcategory-empty">' +
                        'No subcategories available.' +
                        '</div>'
                    );

                    return;
                }

                $.each(subcategories, function (index, subcategory) {

                    const option = $('<label>', {
                        class: 'sv-subcategory-option'
                    });

                    const checkbox = $('<input>', {
                        type: 'checkbox',
                        class: 'sv-subcategory-checkbox',
                        value: String(subcategory.id)
                    });

                    const name = $('<span>').text(subcategory.name);

                    option.append(checkbox, name);

                    subcategoryList.append(option);
                });
            }

            /*
            |--------------------------------------------------------------------------
            | Update selected category text
            |--------------------------------------------------------------------------
            */

            function updateCategoryText() {

                if (selectedMainCategory === 'all') {

                    selectedCategoryText.text(
                        'Showing services in all categories'
                    );

                    return;
                }

                const categoryName =
                    mainCategoryNames[String(selectedMainCategory)] ||
                    'Selected category';

                selectedCategoryText.text(
                    'Showing services in ' + categoryName
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Apply all filters
            |--------------------------------------------------------------------------
            */

            function applyFilters() {

                const selectedPrice = getRadioValue(priceFilters);
                const selectedRating = getRadioValue(ratingFilters);

                let visibleCards = [];

                cards.each(function () {

                    const card = $(this);

                    const cardMainCategory =
                        String(card.attr('data-main-category') || '0');

                    const cardSubcategory =
                        String(card.attr('data-subcategory') || '0');

                    const cardPrice =
                        parseFloat(card.attr('data-price') || '0');

                    const cardPriceType =
                        card.attr('data-price-type') || '';

                    const cardRating =
                        parseFloat(card.attr('data-rating') || '0');

                    let visible = true;

                    /*
                     * Main category:
                     * Show all services belonging to this main category.
                     */

                    if (
                        selectedMainCategory !== 'all' &&
                        cardMainCategory !== selectedMainCategory
                    ) {
                        visible = false;
                    }

                    /*
                     * Subcategory:
                     * Narrow the results to the selected subcategories.
                     */

                    if (
                        visible &&
                        selectedSubcategories.length > 0 &&
                        !selectedSubcategories.includes(cardSubcategory)
                    ) {
                        visible = false;
                    }

                    /*
                     * Price filter.
                     */

                    if (visible && selectedPrice !== 'all') {

                        if (cardPriceType === 'negotiable') {

                            visible = false;

                        } else if (selectedPrice === 'under500') {

                            visible = cardPrice > 0 && cardPrice < 500;

                        } else if (selectedPrice === '500to1500') {

                            visible = cardPrice >= 500 && cardPrice <= 1500;

                        } else if (selectedPrice === 'above1500') {

                            visible = cardPrice > 1500;
                        }
                    }

                    /*
                     * Rating filter.
                     */

                    if (visible && selectedRating !== 'all') {

                        visible = cardRating >= parseFloat(selectedRating);
                    }

                    card.toggle(visible);

                    if (visible) {
                        visibleCards.push(this);
                    }
                });

                /*
                |--------------------------------------------------------------------------
                | Sort visible cards
                |--------------------------------------------------------------------------
                */

                const sortValue = sortSelect.val() || 'recommended';

                if (sortValue === 'price-low') {

                    visibleCards.sort(function (a, b) {

                        const priceA = parseFloat(a.dataset.price || '0');
                        const priceB = parseFloat(b.dataset.price || '0');

                        return priceA - priceB;
                    });
                }

                if (sortValue === 'rating-high') {

                    visibleCards.sort(function (a, b) {

                        const ratingA = parseFloat(a.dataset.rating || '0');
                        const ratingB = parseFloat(b.dataset.rating || '0');

                        return ratingB - ratingA;
                    });
                }

                /*
                 * Append visible cards in sorted order.
                 * Hidden cards remain in the grid but are not displayed.
                 */

                $.each(visibleCards, function (index, card) {
                    grid.append(card);
                });

                countElement.text('(' + visibleCards.length + ')');

                emptyElement.toggle(visibleCards.length === 0);

                updateCategoryText();
            }

            /*
            |--------------------------------------------------------------------------
            | Main category selection
            |--------------------------------------------------------------------------
            */

            mainCategorySelect.on('change', function () {

                const mainId = String($(this).val() || '');

                selectedMainCategory = mainId || 'all';

                selectedSubcategories = [];

                loadSubcategories(mainId);

                categoryButtons.removeClass('active');

                applyFilters();
            });

            /*
            |--------------------------------------------------------------------------
            | Subcategory selection
            |--------------------------------------------------------------------------
            */

            subcategoryList.on(
                'change',
                '.sv-subcategory-checkbox',
                function () {

                    selectedSubcategories = [];

                    subcategoryList
                        .find('.sv-subcategory-checkbox:checked')
                        .each(function () {
                            selectedSubcategories.push(String($(this).val()));
                        });

                    categoryButtons.removeClass('active');

                    applyFilters();
                }
            );

            /*
            |--------------------------------------------------------------------------
            | Horizontal category buttons
            |--------------------------------------------------------------------------
            */

            categoryButtons.on('click', function () {

                const button = $(this);

                const mainId = String(
                    button.attr('data-filter-main') || 'all'
                );

                const subId = String(
                    button.attr('data-filter-sub') || 'all'
                );

                categoryButtons.removeClass('active');
                button.addClass('active');

                if (mainId === 'all') {

                    selectedMainCategory = 'all';
                    selectedSubcategories = [];

                    mainCategorySelect.val('');

                    subcategorySection.addClass('d-none');
                    subcategoryList.empty();

                } else {

                    selectedMainCategory = mainId;

                    mainCategorySelect.val(mainId);

                    loadSubcategories(mainId);

                    if (subId !== 'all') {

                        selectedSubcategories = [subId];

                        subcategoryList
                            .find('.sv-subcategory-checkbox')
                            .each(function () {

                                $(this).prop(
                                    'checked',
                                    String($(this).val()) === subId
                                );
                            });
                    }
                }

                applyFilters();
            });

            /*
            |--------------------------------------------------------------------------
            | Price and rating filters
            |--------------------------------------------------------------------------
            */

            priceFilters.on('change', applyFilters);
            ratingFilters.on('change', applyFilters);

            /*
            |--------------------------------------------------------------------------
            | Sorting
            |--------------------------------------------------------------------------
            */

            sortSelect.on('change', applyFilters);

            /*
            |--------------------------------------------------------------------------
            | Reset filters
            |--------------------------------------------------------------------------
            */

            resetButton.on('click', function () {

                selectedMainCategory = 'all';
                selectedSubcategories = [];

                mainCategorySelect.val('');

                subcategorySection.addClass('d-none');
                subcategoryList.empty();

                categoryButtons.removeClass('active');

                categoryButtons
                    .filter('[data-filter-main="all"]')
                    .addClass('active');

                priceFilters.prop('checked', false);
                priceFilters.filter('[value="all"]').prop('checked', true);

                ratingFilters.prop('checked', false);
                ratingFilters.filter('[value="all"]').prop('checked', true);

                sortSelect.val('recommended');

                applyFilters();
            });

            /*
            |--------------------------------------------------------------------------
            | Horizontal navigation arrows
            |--------------------------------------------------------------------------
            */

            const categoryStrip = $('#svCategoryStrip');

            $('#svCategoryLeft').on('click', function () {

                categoryStrip.animate({
                    scrollLeft: categoryStrip.scrollLeft() - 250
                }, 250);
            });

            $('#svCategoryRight').on('click', function () {

                categoryStrip.animate({
                    scrollLeft: categoryStrip.scrollLeft() + 250
                }, 250);
            });

            /*
            |--------------------------------------------------------------------------
            | Mouse drag scrolling
            |--------------------------------------------------------------------------
            */

            let isDragging = false;
            let dragStartX = 0;
            let initialScrollLeft = 0;

            categoryStrip.on('mousedown', function (event) {

                isDragging = true;
                dragStartX = event.pageX;
                initialScrollLeft = categoryStrip.scrollLeft();

                categoryStrip.addClass('is-dragging');
            });

            $(document).on('mouseup', function () {

                isDragging = false;

                categoryStrip.removeClass('is-dragging');
            });

            categoryStrip.on('mouseleave', function () {

                isDragging = false;

                categoryStrip.removeClass('is-dragging');
            });

            categoryStrip.on('mousemove', function (event) {

                if (!isDragging) {
                    return;
                }

                event.preventDefault();

                categoryStrip.scrollLeft(
                    initialScrollLeft - (event.pageX - dragStartX)
                );
            });

            /*
            |--------------------------------------------------------------------------
            | Initial state
            |--------------------------------------------------------------------------
            */

            applyFilters();

        });

    })(window.jQuery);

});
</script>

<?php require APP_ROOT . '/app/views/layouts/footer.php'; ?>
