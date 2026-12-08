<?php

/*
|--------------------------------------------------------------------------
| Determine which layout to use
|--------------------------------------------------------------------------
| Active logged-in users use the dashboard layout.
| Public visitors use the normal website layout.
|--------------------------------------------------------------------------
*/

$isCustomerWorkspace = false;
$workspaceUser = null;

if (!empty($_SESSION['user_id'])) {

    $userModelForShell = new User();
    $workspaceUser = $userModelForShell->findById($_SESSION['user_id']);

    $isCustomerWorkspace =
        $workspaceUser &&
        ($workspaceUser['role'] ?? '') !== 'admin' &&
        ($workspaceUser['status'] ?? '') === 'active';
}

if ($isCustomerWorkspace) {

    $user = $workspaceUser;

    $activePage = 'services';
    $pageTitle = 'Book a Service';

    $bookingModelForShell = new Booking();

    $totalBookings = count(
        $bookingModelForShell->getBookingsByCustomer($user['id'])
    );

    $notificationModelForShell = new Notification();

    $unreadNotifications =
        $notificationModelForShell->countUnreadByUserId($user['id']);

    require APP_ROOT . '/app/views/dashboard/_shell-start.php';

} else {

    require APP_ROOT . '/app/views/layouts/header.php';
}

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
   Restored page dimensions
========================================================= */

.servora-services {
    background: #F4F2EE;
    color: #0E1A30;
    min-height: auto;
    padding: 12px 0 24px;
}

.servora-services *,
.servora-services *::before,
.servora-services *::after {
    box-sizing: border-box;
}

.servora-services-container {
    width: calc(100% - 32px);
    max-width: 1200px;
    margin: 0 auto;
}

/* SEARCH */


/* COMPACT SEARCH IN SERVICES HEADING ROW */

.sv-services-header {
    display: grid;
    grid-template-columns: auto minmax(220px, 1fr) auto;
    align-items: center;
    gap: 15px;
    margin-bottom: 16px;
}

.sv-results-title {
    margin: 0;
    color: #0E1A30;
    font-size: 19px;
    font-weight: 800;
    white-space: nowrap;
}

.sv-results-title span {
    margin-left: 4px;
    color: #8b93a0;
    font-size: 12px;
    font-weight: 500;
}

.sv-compact-search {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 0.8fr) auto;
    align-items: center;
    gap: 7px;
    min-width: 0;
}

.sv-compact-search-field {
    display: flex;
    align-items: center;
    gap: 7px;
    min-width: 0;
    height: 38px;
    padding: 0 10px;
    border: 1px solid #e5e8ed;
    border-radius: 8px;
    background: #fff;
}

.sv-compact-search-field:focus-within {
    border-color: #d21216;
    box-shadow: 0 0 0 3px rgba(210, 18, 22, .06);
}

.sv-compact-search-field i {
    flex-shrink: 0;
    color: #929aa8;
    font-size: 13px;
}

.sv-compact-search-field input {
    width: 100%;
    min-width: 0;
    border: 0;
    outline: 0;
    background: transparent;
    color: #0E1A30;
    font-size: 11px;
}

.sv-compact-search-field input::placeholder {
    color: #9ba3af;
}

.sv-compact-search-button {
    height: 38px;
    padding: 0 15px;
    border: 0;
    border-radius: 8px;
    background: #d21216;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
    transition: .2s ease;
}

.sv-compact-search-button:hover {
    background: #b90e12;
}

.sv-sort {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #8a92a0;
    font-size: 10px;
    white-space: nowrap;
}

.sv-sort select {
    height: 33px;
    max-width: 145px;
    padding: 0 9px;
    border: 1px solid #e8ebf0;
    border-radius: 8px;
    background: #fff;
    color: #4d586a;
    font-size: 10px;
    font-weight: 600;
    outline: none;
}

/* MAIN LISTING */

.sv-listing-layout {
    display: grid;
    grid-template-columns: 220px minmax(0, 1fr);
    gap: 17px;
    align-items: start;
}

/* FILTER PANEL */

.sv-filter-panel {
    position: sticky;
    top: 15px;
    padding: 15px;
    border: 1px solid #eceef2;
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 4px 15px rgba(14, 26, 48, .03);
}

.sv-filter-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 12px;
    border-bottom: 1px solid #f0f1f4;
}

.sv-filter-top h3 {
    margin: 0;
    color: #0E1A30;
    font-size: 14px;
    font-weight: 800;
}

.sv-filter-top h3 i {
    margin-right: 6px;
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
    padding: 10px 0;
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
    color: #0E1A30;
    font-size: 12px;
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
    margin: 9px 0 5px;
    color: #64748b;
    font-size: 10px;
    font-weight: 600;
}

#svMainCategory {
    border-color: #e5eaf1;
    border-radius: 7px;
    font-size: 11px;
    padding: 6px 9px;
    cursor: pointer;
}

#svMainCategory:focus {
    border-color: #d21216;
    box-shadow: 0 0 0 3px rgba(210, 18, 22, .07);
}

.sv-subcategory-list {
    max-height: 125px;
    overflow-y: auto;
    padding-right: 4px;
}

.sv-subcategory-option {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 5px 2px;
    color: #526078;
    font-size: 11px;
    cursor: pointer;
}

.sv-subcategory-option input {
    width: 13px;
    height: 13px;
    margin: 0;
    accent-color: #d21216;
}

.sv-subcategory-option:hover {
    color: #d21216;
}

.sv-subcategory-empty {
    padding: 6px 0;
    color: #929aa8;
    font-size: 10px;
}

.sv-filter-section h4 {
    margin: 0 0 9px;
    color: #0E1A30;
    font-size: 11px;
    font-weight: 800;
}

.sv-filter-options {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.sv-filter-option {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #737d8d;
    font-size: 11px;
    cursor: pointer;
}

.sv-filter-option input {
    width: 14px;
    height: 14px;
    margin: 0;
    accent-color: #d21216;
}

.sv-filter-option .stars {
    color: #f2a21a;
    letter-spacing: 1px;
}

/* RESULTS */

.sv-results {
    min-width: 0;
}

.sv-results-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 11px;
}

.sv-results-title {
    margin: 0;
    color: #0E1A30;
    font-size: 15px;
    font-weight: 800;
}

.sv-results-title span {
    margin-left: 4px;
    color: #8b93a0;
    font-size: 11px;
    font-weight: 500;
}

.sv-sort {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #8a92a0;
    font-size: 10px;
    white-space: nowrap;
}

.sv-sort select {
    height: 33px;
    max-width: 160px;
    padding: 0 9px;
    border: 1px solid #e8ebf0;
    border-radius: 8px;
    background: #fff;
    color: #4d586a;
    font-size: 10px;
    font-weight: 600;
    outline: none;
}

/* SERVICE CARDS */

.sv-service-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 13px;
    align-items: stretch;
}

.sv-service-card {
    display: flex;
    flex-direction: column;
    min-width: 0;
    overflow: hidden;
    border: 1px solid #eceef2;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 3px 12px rgba(14, 26, 48, .035);
    transition: transform .2s ease, box-shadow .2s ease;
}

.sv-service-card:hover {
    transform: translateY(-2px);
    border-color: #f0d4d5;
    box-shadow: 0 8px 19px rgba(14, 26, 48, .08);
}

.sv-service-image-wrap {
    position: relative;
    flex-shrink: 0;
    height: 105px;
    overflow: hidden;
    background: #f0f1f4;
}

.sv-service-image {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .3s ease;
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
    font-size: 27px;
    opacity: .7;
}

.sv-service-category {
    position: absolute;
    left: 8px;
    bottom: 7px;
    max-width: calc(100% - 16px);
    overflow: hidden;
    padding: 4px 7px;
    border-radius: 5px;
    background: rgba(255, 255, 255, .96);
    color: #d21216;
    font-size: 9px;
    font-weight: 800;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.sv-service-body {
    display: flex;
    flex-direction: column;
    flex: 1;
    padding: 10px 11px;
}

.sv-service-title {
    display: -webkit-box;
    min-height: 32px;
    margin: 0 0 5px;
    overflow: hidden;
    color: #0E1A30;
    font-size: 12px;
    line-height: 1.35;
    font-weight: 800;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.sv-service-rating {
    display: flex;
    align-items: center;
    gap: 4px;
    min-height: 14px;
    margin-bottom: 6px;
    color: #697386;
    font-size: 9px;
    font-weight: 700;
}

.sv-service-rating i {
    color: #f2a21a;
    font-size: 9px;
}

.sv-service-rating .review-count {
    color: #969daa;
    font-weight: 500;
}

.sv-service-provider {
    overflow: hidden;
    min-height: 14px;
    margin-bottom: 7px;
    color: #7b8493;
    font-size: 9px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.sv-service-provider i {
    margin-right: 3px;
    color: #9ba2ae;
}

.sv-service-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
    margin-top: auto;
    padding-top: 8px;
    border-top: 1px solid #f0f1f4;
}

.sv-service-price {
    min-width: 0;
    color: #0E1A30;
    font-size: 12px;
    font-weight: 800;
}

.sv-service-price small {
    display: block;
    margin-bottom: 2px;
    color: #969daa;
    font-size: 8px;
    font-weight: 600;
}

.sv-service-price.negotiable {
    font-size: 10px;
}

.sv-service-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    flex-shrink: 0;
    min-height: 29px;
    padding: 0 8px;
    border-radius: 7px;
    background: #d21216;
    color: #fff;
    font-size: 9px;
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
    padding: 35px 18px;
    border: 1px dashed #dfe3e9;
    border-radius: 13px;
    background: #fff;
    text-align: center;
}

/* Hide the filter message until JavaScript detects zero matches. */
.sv-filter-empty {
    display: none;
}

.sv-empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 52px;
    height: 52px;
    margin: 0 auto 12px;
    border-radius: 15px;
    background: #fff0f0;
    color: #d21216;
    font-size: 22px;
}

.sv-empty-state h3 {
    margin: 0 0 7px;
    color: #0E1A30;
    font-size: 16px;
    font-weight: 800;
}

.sv-empty-state p {
    margin: 0;
    color: #87909e;
    font-size: 12px;
}

.sv-empty-state a {
    display: inline-flex;
    margin-top: 14px;
    padding: 9px 14px;
    border-radius: 8px;
    background: #d21216;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
}

/* TABLET */

@media (max-width: 1000px) {
    .servora-services-container {
        max-width: 100%;
    }

    .sv-listing-layout {
        grid-template-columns: 205px minmax(0, 1fr);
        gap: 13px;
    }

    .sv-filter-panel {
        padding: 12px;
    }

    .sv-service-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .sv-service-image-wrap {
        height: 110px;
    }
}

/* MOBILE */

@media (max-width: 650px) {
    .servora-services {
        padding: 10px 0 20px;
    }

    .servora-services-container {
        width: calc(100% - 22px);
    }

    .sv-search-category-section {
        padding: 10px;
        border-radius: 12px;
        margin-bottom: 12px;
    }

    .sv-search-form {
        grid-template-columns: 1fr;
        gap: 7px;
    }

    .sv-search-field,
    .sv-search-submit {
        height: 39px;
    }

    .sv-category-navigation {
        margin-top: 8px;
        padding-top: 8px;
    }

    .sv-category-arrow {
        flex-basis: 28px;
        width: 28px;
        height: 28px;
    }

    .sv-category-pill {
        min-height: 31px;
        padding: 0 10px;
        font-size: 10px;
    }

    .sv-listing-layout {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .sv-filter-panel {
        position: static;
        padding: 12px;
    }

    .sv-results-toolbar {
        align-items: flex-start;
    }

    .sv-service-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .sv-service-image-wrap {
        height: 95px;
    }

    .sv-service-body {
        padding: 9px;
    }

    .sv-service-title {
        min-height: 32px;
        font-size: 11px;
    }

    .sv-service-footer {
        flex-wrap: wrap;
    }

    .sv-service-price {
        font-size: 11px;
    }

    .sv-service-button {
        min-height: 27px;
        padding: 0 7px;
        font-size: 9px;
    }
}

/* VERY SMALL MOBILE */

@media (max-width: 380px) {
    .sv-service-grid {
        grid-template-columns: 1fr;
    }

    .sv-service-card {
        display: grid;
        grid-template-columns: 105px minmax(0, 1fr);
        min-height: 130px;
    }

    .sv-service-image-wrap {
        height: 100%;
        min-height: 130px;
    }

    .sv-service-body {
        padding: 8px;
    }

    .sv-service-footer {
        align-items: flex-start;
    }

    .sv-sort select {
        max-width: 125px;
    }
}

@media (max-width: 1000px) {
    .sv-services-header {
        grid-template-columns: auto minmax(0, 1fr);
        gap: 10px;
    }

    .sv-compact-search {
        grid-column: 1 / -1;
        grid-row: 2;
    }

    .sv-sort {
        justify-self: end;
    }
}

@media (max-width: 650px) {
    .sv-services-header {
        grid-template-columns: 1fr auto;
        gap: 12px 8px;
    }

    .sv-results-title {
        font-size: 17px;
    }

    .sv-compact-search {
        grid-column: 1 / -1;
        grid-row: 2;
        grid-template-columns: 1fr 1fr;
        gap: 7px;
    }

    .sv-compact-search-field {
        height: 38px;
    }

    .sv-compact-search-button {
        grid-column: 1 / -1;
        width: 100%;
    }

    .sv-sort {
        grid-column: 2;
        grid-row: 1;
    }
}

@media (max-width: 380px) {
    .sv-compact-search {
        grid-template-columns: 1fr;
    }

    .sv-compact-search-button {
        grid-column: 1;
    }

    .sv-sort select {
        max-width: 115px;
    }
}

/* =========================================
   PREMIUM SERVICES HEADER ROW
========================================= */

.sv-services-header {
    display: grid;
    grid-template-columns: auto minmax(280px, 1fr) auto;
    align-items: center;
    gap: 22px;
    width: 100%;
    padding: 17px 20px;
    margin-bottom: 12px;
    background: #FFFFFF;
    border: 1px solid #E8EAF0;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(14, 26, 48, 0.045);
}

/* Services heading */

.sv-results-title {
    display: flex;
    align-items: center;
    gap: 9px;
    margin: 0;
    color: #0E1A30;
    font-size: 21px;
    font-weight: 750;
    letter-spacing: -0.5px;
    white-space: nowrap;
}

.sv-results-title span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 27px;
    height: 25px;
    padding: 0 7px;
    border-radius: 7px;
    background: #FFF0EF;
    color: #D21216;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0;
}

/* Compact search form */

.sv-compact-search {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 0.85fr) auto;
    align-items: center;
    gap: 9px;
    width: 100%;
    min-width: 0;
    margin: 0;
}

.sv-compact-search-field {
    display: flex;
    align-items: center;
    gap: 10px;
    height: 43px;
    min-width: 0;
    padding: 0 13px;
    margin: 0;
    background: #F8F9FB;
    border: 1px solid #E8EAF0;
    border-radius: 9px;
    transition: border-color 0.2s ease, background 0.2s ease,
                box-shadow 0.2s ease;
}

.sv-compact-search-field:focus-within {
    background: #FFFFFF;
    border-color: #D21216;
    box-shadow: 0 0 0 3px rgba(210, 18, 22, 0.08);
}

.sv-compact-search-field i {
    flex-shrink: 0;
    color: #8992A1;
    font-size: 15px;
}

.sv-compact-search-field:focus-within i {
    color: #D21216;
}

.sv-compact-search-field input {
    width: 100%;
    min-width: 0;
    height: 100%;
    padding: 0;
    border: none;
    outline: none;
    background: transparent;
    color: #0E1A30;
    font-family: inherit;
    font-size: 13px;
    font-weight: 500;
}

.sv-compact-search-field input::placeholder {
    color: #9AA2AE;
    font-weight: 400;
}

/* Search button */

.sv-compact-search-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 43px;
    padding: 0 19px;
    border: 1px solid #D21216;
    border-radius: 9px;
    background: #D21216;
    color: #FFFFFF;
    font-family: inherit;
    font-size: 13px;
    font-weight: 650;
    white-space: nowrap;
    cursor: pointer;
    box-shadow: 0 3px 8px rgba(210, 18, 22, 0.13);
    transition: background 0.2s ease, transform 0.2s ease,
                box-shadow 0.2s ease;
}

.sv-compact-search-button:hover {
    background: #B90F13;
    border-color: #B90F13;
    color: #FFFFFF;
    transform: translateY(-1px);
    box-shadow: 0 5px 12px rgba(210, 18, 22, 0.2);
}

.sv-compact-search-button i {
    font-size: 14px;
}

/* Sort dropdown */

.sv-sort {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0;
    color: #737D8D;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

.sv-sort select {
    height: 39px;
    min-width: 125px;
    padding: 0 27px 0 10px;
    border: 1px solid #E8EAF0;
    border-radius: 8px;
    outline: none;
    background-color: #F8F9FB;
    color: #0E1A30;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.sv-sort select:focus {
    border-color: #D21216;
    box-shadow: 0 0 0 3px rgba(210, 18, 22, 0.07);
}

/* Selected category information */

#svSelectedCategoryText {
    margin: 0 0 15px 2px !important;
    color: #8992A1 !important;
    font-size: 12px !important;
    font-weight: 500;
}

/* =========================================
   TABLET RESPONSIVENESS
========================================= */

@media (max-width: 1050px) {
    .sv-services-header {
        grid-template-columns: auto 1fr;
        gap: 14px 18px;
    }

    .sv-compact-search {
        grid-column: 1 / -1;
        grid-row: 2;
    }

    .sv-sort {
        justify-self: end;
        grid-column: 2;
        grid-row: 1;
    }
}

/* =========================================
   MOBILE RESPONSIVENESS
========================================= */

@media (max-width: 650px) {
    .sv-services-header {
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 14px 8px;
        padding: 14px;
        border-radius: 12px;
    }

    .sv-results-title {
        font-size: 18px;
        gap: 7px;
    }

    .sv-results-title span {
        min-width: 24px;
        height: 23px;
        font-size: 11px;
    }

    .sv-sort {
        gap: 5px;
        font-size: 11px;
    }

    .sv-sort select {
        min-width: 112px;
        height: 36px;
        font-size: 11px;
    }

    .sv-compact-search {
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .sv-compact-search-field {
        height: 40px;
        padding: 0 10px;
        gap: 7px;
    }

    .sv-compact-search-field input {
        font-size: 12px;
    }

    .sv-compact-search-button {
        grid-column: 1 / -1;
        height: 40px;
        width: 100%;
    }
}

@media (max-width: 380px) {
    .sv-services-header {
        padding: 12px;
    }

    .sv-compact-search {
        grid-template-columns: 1fr;
    }

    .sv-compact-search-button {
        grid-column: 1;
    }

    .sv-sort select {
        min-width: 100px;
        max-width: 110px;
    }
}

/* Search field clear button */

.sv-compact-search-field {
    position: relative;
}

.sv-compact-search-field input {
    flex: 1;
    padding-right: 2px;
}

.sv-search-clear {
    flex-shrink: 0;
    width: 25px;
    height: 25px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    background: transparent;
    color: #9AA2AE;
    cursor: pointer;
    font-size: 15px;
    transition: color 0.2s ease, transform 0.2s ease;
}

.sv-search-clear:hover {
    color: #D21216;
    transform: scale(1.1);
}

.sv-search-clear[hidden] {
    display: none !important;
}

/* Search validation message */

.sv-search-validation-message {
    grid-column: 1 / -1;
    color: #D21216;
    font-size: 12px;
    font-weight: 500;
    margin-top: -3px;
}

.sv-search-validation-message i {
    margin-right: 4px;
}

.sv-compact-search-field.sv-search-invalid {
    border-color: #D21216 !important;
    background: #FFF7F7 !important;
    box-shadow: 0 0 0 3px rgba(210, 18, 22, 0.07);
}

/* =========================================================
   CUSTOMER WORKSPACE SERVICES LAYOUT FIX
   Keeps the public services page unchanged.
========================================================= */

body.customer-dashboard-body .customer-dashboard-content:has(.servora-services) {
    max-width: none;
    padding: 22px 24px 28px;
}

body.customer-dashboard-body .customer-dashboard-content .servora-services {
    width: 100%;
    min-height: 0;
    padding: 0;
}

body.customer-dashboard-body .customer-dashboard-content .servora-services-container {
    width: 100%;
    max-width: none;
    margin: 0;

}
 
body.customer-dashboard-body .customer-dashboard-content .sv-listing-layout {
    grid-template-columns: 220px minmax(0, 1fr);
    gap: 16px;
    width: 100%;
}

body.customer-dashboard-body .customer-dashboard-content .sv-filter-panel {
    min-width: 0;
}

body.customer-dashboard-body .customer-dashboard-content .sv-results {
    min-width: 0;
    width: 100%;
}

body.customer-dashboard-body .customer-dashboard-content .sv-services-header {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    grid-template-rows: auto auto;
    align-items: center;
    gap: 13px 16px;
    width: 100%;
    padding: 15px 18px;
    margin: 0 0 12px;
}

body.customer-dashboard-body .customer-dashboard-content .sv-results-title {
    grid-column: 1;
    grid-row: 1;
    min-width: 0;
}

body.customer-dashboard-body .customer-dashboard-content .sv-sort {
    grid-column: 2;
    grid-row: 1;
    justify-self: end;
}

body.customer-dashboard-body .customer-dashboard-content .sv-compact-search {
    grid-column: 1 / -1;
    grid-row: 2;
    display: grid;
    grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.9fr) auto;
    gap: 10px;
    width: 100%;
    min-width: 0;
}

body.customer-dashboard-body .customer-dashboard-content .sv-compact-search-field {
    width: 100%;
    min-width: 0;
    height: 42px;
    padding: 0 12px;
}

body.customer-dashboard-body .customer-dashboard-content .sv-compact-search-field input {
    min-width: 0;
    font-size: 12px;
}

body.customer-dashboard-body .customer-dashboard-content .sv-compact-search-button {
    height: 42px;
    min-width: 104px;
    padding: 0 17px;
}

body.customer-dashboard-body .customer-dashboard-content .sv-search-validation-message {
    grid-column: 1 / -1;
}

body.customer-dashboard-body .customer-dashboard-content #svSelectedCategoryText {
    margin: 0 0 12px 2px !important;
}

@media (max-width: 1100px) {
    body.customer-dashboard-body .customer-dashboard-content:has(.servora-services) {
        padding-right: 18px;
        padding-left: 18px;
    }

    body.customer-dashboard-body .customer-dashboard-content .sv-listing-layout {
        grid-template-columns: 205px minmax(0, 1fr);
        gap: 13px;
    }

    body.customer-dashboard-body .customer-dashboard-content .sv-services-header {
        padding: 14px;
    }

    body.customer-dashboard-body .customer-dashboard-content .sv-compact-search {
        grid-template-columns: minmax(0, 1fr) minmax(0, 0.85fr) auto;
        gap: 8px;
    }
}

@media (max-width: 760px) {
    body.customer-dashboard-body .customer-dashboard-content:has(.servora-services) {
        padding: 18px 14px 24px;
    }

    body.customer-dashboard-body .customer-dashboard-content .sv-listing-layout {
        grid-template-columns: 1fr;
        gap: 14px;
    }

    body.customer-dashboard-body .customer-dashboard-content .sv-services-header {
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 12px 8px;
        padding: 14px;
    }

    body.customer-dashboard-body .customer-dashboard-content .sv-compact-search {
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 8px;
    }

    body.customer-dashboard-body .customer-dashboard-content .sv-compact-search-button {
        grid-column: 1 / -1;
        width: 100%;
    }

    body.customer-dashboard-body .customer-dashboard-content .sv-filter-panel {
        position: static;
    }
}

@media (max-width: 420px) {
    body.customer-dashboard-body .customer-dashboard-content .sv-services-header {
        grid-template-columns: 1fr;
    }

    body.customer-dashboard-body .customer-dashboard-content .sv-results-title,
    body.customer-dashboard-body .customer-dashboard-content .sv-sort {
        grid-column: 1;
    }

    body.customer-dashboard-body .customer-dashboard-content .sv-sort {
        grid-row: 2;
        justify-self: start;
    }

    body.customer-dashboard-body .customer-dashboard-content .sv-compact-search {
        grid-column: 1;
        grid-row: 3;
        grid-template-columns: 1fr;
    }

    body.customer-dashboard-body .customer-dashboard-content .sv-compact-search-button {
        grid-column: 1;
    }
}

</style>

<section class="servora-services">
    <div class="servora-services-container">

        <!-- SEARCH AND CATEGORY SECTION -->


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

                
<div class="sv-services-header">

    <!-- SERVICES HEADING -->
    <h2 class="sv-results-title">
        Services
        <span id="svVisibleCount">
            (<?= count($services); ?>)
        </span>
    </h2>

    <!-- COMPACT SEARCH BAR -->
    
<form action="<?= APP_URL; ?>/services" method="GET" class="sv-compact-search" id="svCompactSearchForm">

    <label class="sv-compact-search-field">
        <i class="bi bi-search"></i>

        <input
            type="text"
            name="q"
            id="svServiceSearch"
            value="<?= $escape($searchQuery); ?>"
            placeholder="What service do you need?"
            maxlength="100"
            autocomplete="off"
        >

        <button
            type="button"
            class="sv-search-clear"
            data-clear-target="svServiceSearch"
            aria-label="Clear service search"
            title="Clear service"
            hidden
        >
            <i class="bi bi-x-circle-fill"></i>
        </button>
    </label>

    <label class="sv-compact-search-field">
        <i class="bi bi-geo-alt"></i>

        <input
            type="text"
            name="location"
            id="svLocationSearch"
            value="<?= $escape($searchLocation); ?>"
            placeholder="Enter city or area"
            maxlength="100"
            autocomplete="off"
        >

        <button
            type="button"
            class="sv-search-clear"
            data-clear-target="svLocationSearch"
            aria-label="Clear location"
            title="Clear location"
            hidden
        >
            <i class="bi bi-x-circle-fill"></i>
        </button>
    </label>

    <button type="submit" class="sv-compact-search-button">
        <i class="bi bi-search"></i>
        Search
    </button>

    <div class="sv-search-validation-message" id="svSearchValidationMessage" role="alert" hidden>
        <i class="bi bi-exclamation-circle"></i>
        Please enter the service you are looking for.
    </div>

</form>


    <!-- SORTING -->
    <label class="sv-sort">
        Sort

        <select id="svSortSelect">
            <option value="recommended">Recommended</option>
            <option value="price-low">Price: Low to high</option>
            <option value="rating-high">Top rated</option>
        </select>
    </label>

</div>

<div
    id="svSelectedCategoryText"
    style="font-size:11px;color:#8992a1;margin-bottom:11px;"
>
    Showing services in all categories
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
                        */

                        $mainCategoryId = (int) (
                            $subcategoryParentMap[$subcategoryId]
                            ?? $service['main_category_id']
                            ?? 0
                        );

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
(function () {

    function initializeServicesFilters() {

        const grid = document.getElementById('svServiceGrid');

        if (!grid) return;

        const cards = Array.from(
            grid.querySelectorAll('[data-service-card]')
        );

        const mainCategorySelect =
            document.getElementById('svMainCategory');

        const subcategorySection =
            document.getElementById('svSubcategorySection');

        const subcategoryList =
            document.getElementById('svSubcategoryList');

        const categoryButtons =
            document.querySelectorAll('.sv-category-pill');

        const priceFilters =
            document.querySelectorAll('input[name="svPriceFilter"]');

        const ratingFilters =
            document.querySelectorAll('input[name="svRatingFilter"]');

        const sortSelect =
            document.getElementById('svSortSelect');

        const resetButton =
            document.getElementById('svResetFilters');

        const countElement =
            document.getElementById('svVisibleCount');

        const emptyElement =
            document.getElementById('svFilterEmpty');

        const selectedCategoryText =
            document.getElementById('svSelectedCategoryText');

        const categoryStrip =
            document.getElementById('svCategoryStrip');

        const leftButton =
            document.getElementById('svCategoryLeft');

        const rightButton =
            document.getElementById('svCategoryRight');

        // Category data generated by PHP.
        const categoryData = <?= $categoryJson; ?>;
        const mainCategoryNames = <?= $mainCategoryJson; ?>;

        let selectedMainCategory = 'all';
        let selectedSubcategories = [];

        // Preserve the original order for Recommended sorting.
        const originalOrder = new Map(
            cards.map((card, index) => [card, index])
        );

        /*
        |--------------------------------------------------------------------------
        | Get selected radio button value
        |--------------------------------------------------------------------------
        */

        function getRadioValue(elements) {

            const checked = Array.from(elements).find(
                item => item.checked
            );

            return checked ? checked.value : 'all';
        }

        /*
        |--------------------------------------------------------------------------
        | Load subcategories
        |--------------------------------------------------------------------------
        */

        function loadSubcategories(mainId) {

            subcategoryList.innerHTML = '';
            selectedSubcategories = [];

            if (!mainId) {

                subcategorySection.classList.add('d-none');

                return;
            }

            const subcategories =
                categoryData[String(mainId)] || [];

            subcategorySection.classList.remove('d-none');

            if (subcategories.length === 0) {

                const message = document.createElement('div');

                message.className = 'sv-subcategory-empty';
                message.textContent = 'No subcategories available.';

                subcategoryList.appendChild(message);

                return;
            }

            subcategories.forEach(function (subcategory) {

                const label = document.createElement('label');

                label.className = 'sv-subcategory-option';

                const checkbox = document.createElement('input');

                checkbox.type = 'checkbox';
                checkbox.className = 'sv-subcategory-checkbox';
                checkbox.value = String(subcategory.id);

                const text = document.createElement('span');

                text.textContent = subcategory.name;

                label.appendChild(checkbox);
                label.appendChild(text);

                subcategoryList.appendChild(label);

            });
        }

        /*
        |--------------------------------------------------------------------------
        | Update selected category text
        |--------------------------------------------------------------------------
        */

        function updateCategoryText() {

            if (!selectedCategoryText) return;

            if (selectedMainCategory === 'all') {

                selectedCategoryText.textContent =
                    'Showing services in all categories';

                return;
            }

            const name =
                mainCategoryNames[String(selectedMainCategory)] ||
                'Selected category';

            selectedCategoryText.textContent =
                'Showing services in ' + name;
        }

        /*
        |--------------------------------------------------------------------------
        | Apply filters and sorting
        |--------------------------------------------------------------------------
        */

        function applyFilters() {

            const selectedPrice = getRadioValue(priceFilters);
            const selectedRating = getRadioValue(ratingFilters);

            const visibleCards = [];

            cards.forEach(function (card) {

                const mainId =
                    String(card.dataset.mainCategory || '0');

                const subId =
                    String(card.dataset.subcategory || '0');

                const price =
                    parseFloat(card.dataset.price || '0');

                const priceType =
                    card.dataset.priceType || '';

                const rating =
                    parseFloat(card.dataset.rating || '0');

                let visible = true;

                // Main category.
                if (
                    selectedMainCategory !== 'all' &&
                    mainId !== String(selectedMainCategory)
                ) {
                    visible = false;
                }

                // Selected subcategories.
                if (
                    visible &&
                    selectedSubcategories.length > 0 &&
                    !selectedSubcategories.includes(subId)
                ) {
                    visible = false;
                }

                // Price range.
                if (visible && selectedPrice !== 'all') {

                    if (
                        priceType === 'negotiable' ||
                        price <= 0
                    ) {
                        visible = false;

                    } else if (selectedPrice === 'under500') {

                        visible = price < 500;

                    } else if (selectedPrice === '500to1500') {

                        visible = price >= 500 && price <= 1500;

                    } else if (selectedPrice === 'above1500') {

                        visible = price > 1500;
                    }
                }

                // Minimum rating.
                if (visible && selectedRating !== 'all') {

                    visible =
                        rating >= parseFloat(selectedRating);
                }

                card.style.display = visible ? '' : 'none';

                if (visible) {
                    visibleCards.push(card);
                }

            });

            /*
            |--------------------------------------------------------------------------
            | Sorting
            |--------------------------------------------------------------------------
            */

            const sortValue = sortSelect
                ? sortSelect.value
                : 'recommended';

            if (sortValue === 'price-low') {

                visibleCards.sort(function (a, b) {

                    return (
                        parseFloat(a.dataset.price || '0') -
                        parseFloat(b.dataset.price || '0')
                    );

                });

            } else if (sortValue === 'rating-high') {

                visibleCards.sort(function (a, b) {

                    return (
                        parseFloat(b.dataset.rating || '0') -
                        parseFloat(a.dataset.rating || '0')
                    );

                });

            } else {

                // Restore original order for Recommended.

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
(function () {

    function initializeServicesFilters() {

        const grid = document.getElementById('svServiceGrid');

        if (!grid) return;

        const cards = Array.from(
            grid.querySelectorAll('[data-service-card]')
        );

        const mainCategorySelect =
            document.getElementById('svMainCategory');

        const subcategorySection =
            document.getElementById('svSubcategorySection');

        const subcategoryList =
            document.getElementById('svSubcategoryList');

        const categoryButtons =
            document.querySelectorAll('.sv-category-pill');

        const priceFilters =
            document.querySelectorAll('input[name="svPriceFilter"]');

        const ratingFilters =
            document.querySelectorAll('input[name="svRatingFilter"]');

        const sortSelect =
            document.getElementById('svSortSelect');

        const resetButton =
            document.getElementById('svResetFilters');

        const countElement =
            document.getElementById('svVisibleCount');

        const emptyElement =
            document.getElementById('svFilterEmpty');

        const selectedCategoryText =
            document.getElementById('svSelectedCategoryText');

        const categoryStrip =
            document.getElementById('svCategoryStrip');

        const leftButton =
            document.getElementById('svCategoryLeft');

        const rightButton =
            document.getElementById('svCategoryRight');

        // Category data generated by PHP.
        const categoryData = <?= $categoryJson; ?>;
        const mainCategoryNames = <?= $mainCategoryJson; ?>;

        let selectedMainCategory = 'all';
        let selectedSubcategories = [];

        // Preserve the original order for Recommended sorting.
        const originalOrder = new Map(
            cards.map((card, index) => [card, index])
        );

        /*
        |--------------------------------------------------------------------------
        | Get selected radio button value
        |--------------------------------------------------------------------------
        */

        function getRadioValue(elements) {

            const checked = Array.from(elements).find(
                item => item.checked
            );

            return checked ? checked.value : 'all';
        }

        /*
        |--------------------------------------------------------------------------
        | Load subcategories
        |--------------------------------------------------------------------------
        */

        function loadSubcategories(mainId) {

            subcategoryList.innerHTML = '';
            selectedSubcategories = [];

            if (!mainId) {

                subcategorySection.classList.add('d-none');

                return;
            }

            const subcategories =
                categoryData[String(mainId)] || [];

            subcategorySection.classList.remove('d-none');

            if (subcategories.length === 0) {

                const message = document.createElement('div');

                message.className = 'sv-subcategory-empty';
                message.textContent = 'No subcategories available.';

                subcategoryList.appendChild(message);

                return;
            }

            subcategories.forEach(function (subcategory) {

                const label = document.createElement('label');

                label.className = 'sv-subcategory-option';

                const checkbox = document.createElement('input');

                checkbox.type = 'checkbox';
                checkbox.className = 'sv-subcategory-checkbox';
                checkbox.value = String(subcategory.id);

                const text = document.createElement('span');

                text.textContent = subcategory.name;

                label.appendChild(checkbox);
                label.appendChild(text);

                subcategoryList.appendChild(label);

            });
        }

        /*
        |--------------------------------------------------------------------------
        | Update selected category text
        |--------------------------------------------------------------------------
        */

        function updateCategoryText() {

            if (!selectedCategoryText) return;

            if (selectedMainCategory === 'all') {

                selectedCategoryText.textContent =
                    'Showing services in all categories';

                return;
            }

            const name =
                mainCategoryNames[String(selectedMainCategory)] ||
                'Selected category';

            selectedCategoryText.textContent =
                'Showing services in ' + name;
        }

        /*
        |--------------------------------------------------------------------------
        | Apply filters and sorting
        |--------------------------------------------------------------------------
        */

        function applyFilters() {

            const selectedPrice = getRadioValue(priceFilters);
            const selectedRating = getRadioValue(ratingFilters);

            const visibleCards = [];

            cards.forEach(function (card) {

                const mainId =
                    String(card.dataset.mainCategory || '0');

                const subId =
                    String(card.dataset.subcategory || '0');

                const price =
                    parseFloat(card.dataset.price || '0');

                const priceType =
                    card.dataset.priceType || '';

                const rating =
                    parseFloat(card.dataset.rating || '0');

                let visible = true;

                // Main category.
                if (
                    selectedMainCategory !== 'all' &&
                    mainId !== String(selectedMainCategory)
                ) {
                    visible = false;
                }

                // Selected subcategories.
                if (
                    visible &&
                    selectedSubcategories.length > 0 &&
                    !selectedSubcategories.includes(subId)
                ) {
                    visible = false;
                }

                // Price range.
                if (visible && selectedPrice !== 'all') {

                    if (
                        priceType === 'negotiable' ||
                        price <= 0
                    ) {
                        visible = false;

                    } else if (selectedPrice === 'under500') {

                        visible = price < 500;

                    } else if (selectedPrice === '500to1500') {

                        visible = price >= 500 && price <= 1500;

                    } else if (selectedPrice === 'above1500') {

                        visible = price > 1500;
                    }
                }

                // Minimum rating.
                if (visible && selectedRating !== 'all') {

                    visible =
                        rating >= parseFloat(selectedRating);
                }

                card.style.display = visible ? '' : 'none';

                if (visible) {
                    visibleCards.push(card);
                }

            });

            /*
            |--------------------------------------------------------------------------
            | Sorting
            |--------------------------------------------------------------------------
            */

            const sortValue = sortSelect
                ? sortSelect.value
                : 'recommended';

            if (sortValue === 'price-low') {

                visibleCards.sort(function (a, b) {

                    return (
                        parseFloat(a.dataset.price || '0') -
                        parseFloat(b.dataset.price || '0')
                    );

                });

            } else if (sortValue === 'rating-high') {

                visibleCards.sort(function (a, b) {

                    return (
                        parseFloat(b.dataset.rating || '0') -
                        parseFloat(a.dataset.rating || '0')
                    );

                });

            } else {

                // Restore original order for Recommended.

                visibleCards.sort(function (a, b) {

                    return originalOrder.get(a) -
                        originalOrder.get(b);

                });
            }

            // Put visible cards into their sorted order.
            visibleCards.forEach(function (card) {
                grid.appendChild(card);
            });

            // Update result count.
            if (countElement) {

                countElement.textContent =
                    '(' + visibleCards.length + ')';
            }

            // Show empty message only when filters return no results.
            if (emptyElement) {

                emptyElement.style.display =
                    cards.length > 0 && visibleCards.length === 0
                        ? 'block'
                        : 'none';
            }

            updateCategoryText();
        }

        /*
        |--------------------------------------------------------------------------
        | Main category selection
        |--------------------------------------------------------------------------
        */

        if (mainCategorySelect) {

            mainCategorySelect.addEventListener('change', function () {

                selectedMainCategory = this.value || 'all';

                loadSubcategories(this.value);

                categoryButtons.forEach(function (button) {
                    button.classList.remove('active');
                });

                applyFilters();

            });
        }

        /*
        |--------------------------------------------------------------------------
        | Subcategory selection
        |--------------------------------------------------------------------------
        */

        if (subcategoryList) {

            subcategoryList.addEventListener('change', function (event) {

                if (
                    !event.target.matches(
                        '.sv-subcategory-checkbox'
                    )
                ) {
                    return;
                }

                selectedSubcategories = Array.from(
                    subcategoryList.querySelectorAll(
                        '.sv-subcategory-checkbox:checked'
                    )
                ).map(function (checkbox) {
                    return String(checkbox.value);
                });

                categoryButtons.forEach(function (button) {
                    button.classList.remove('active');
                });

                applyFilters();

            });
        }

        /*
        |--------------------------------------------------------------------------
        | Horizontal category buttons
        |--------------------------------------------------------------------------
        */

        categoryButtons.forEach(function (button) {

            button.addEventListener('click', function () {

                const mainId =
                    this.dataset.filterMain || 'all';

                const subId =
                    this.dataset.filterSub || 'all';

                categoryButtons.forEach(function (item) {
                    item.classList.remove('active');
                });

                this.classList.add('active');

                if (mainId === 'all') {

                    selectedMainCategory = 'all';
                    selectedSubcategories = [];

                    if (mainCategorySelect) {
                        mainCategorySelect.value = '';
                    }

                    subcategorySection.classList.add('d-none');
                    subcategoryList.innerHTML = '';

                } else {

                    selectedMainCategory = mainId;

                    if (mainCategorySelect) {
                        mainCategorySelect.value = mainId;
                    }

                    loadSubcategories(mainId);

                    if (subId !== 'all') {

                        selectedSubcategories = [String(subId)];

                        const checkbox = subcategoryList.querySelector(
                            '.sv-subcategory-checkbox[value="' +
                            subId +
                            '"]'
                        );

                        if (checkbox) {
                            checkbox.checked = true;
                        }
                    }
                }

                applyFilters();

            });

        });

        /*
        |--------------------------------------------------------------------------
        | Price and rating filters
        |--------------------------------------------------------------------------
        */

        priceFilters.forEach(function (input) {

            input.addEventListener('change', applyFilters);

        });

        ratingFilters.forEach(function (input) {

            input.addEventListener('change', applyFilters);

        });

        /*
        |--------------------------------------------------------------------------
        | Sorting
        |--------------------------------------------------------------------------
        */

        if (sortSelect) {

            sortSelect.addEventListener('change', applyFilters);

        }

        /*
        |--------------------------------------------------------------------------
        | Reset filters
        |--------------------------------------------------------------------------
        */

        if (resetButton) {

            resetButton.addEventListener('click', function () {

                selectedMainCategory = 'all';
                selectedSubcategories = [];

                if (mainCategorySelect) {
                    mainCategorySelect.value = '';
                }

                subcategorySection.classList.add('d-none');
                subcategoryList.innerHTML = '';

                categoryButtons.forEach(function (button) {
                    button.classList.remove('active');
                });

                const allButton = document.querySelector(
                    '.sv-category-pill[data-filter-main="all"]'
                );

                if (allButton) {
                    allButton.classList.add('active');
                }

                const allPrice = document.querySelector(
                    'input[name="svPriceFilter"][value="all"]'
                );

                const allRating = document.querySelector(
                    'input[name="svRatingFilter"][value="all"]'
                );

                if (allPrice) {
                    allPrice.checked = true;
                }

                if (allRating) {
                    allRating.checked = true;
                }

                if (sortSelect) {
                    sortSelect.value = 'recommended';
                }

                applyFilters();

            });
        }

        /*
        |--------------------------------------------------------------------------
        | Category navigation arrows
        |--------------------------------------------------------------------------
        */

        if (categoryStrip && leftButton) {

            leftButton.addEventListener('click', function () {

                categoryStrip.scrollBy({
                    left: -250,
                    behavior: 'smooth'
                });

            });
        }

        if (categoryStrip && rightButton) {

            rightButton.addEventListener('click', function () {

                categoryStrip.scrollBy({
                    left: 250,
                    behavior: 'smooth'
                });

            });
        }

        /*
        |--------------------------------------------------------------------------
        | Mouse drag scrolling
        |--------------------------------------------------------------------------
        */

        if (categoryStrip) {

            let isDragging = false;
            let dragStartX = 0;
            let initialScrollLeft = 0;

            categoryStrip.addEventListener('mousedown', function (event) {

                isDragging = true;
                dragStartX = event.pageX;
                initialScrollLeft = categoryStrip.scrollLeft;

                categoryStrip.classList.add('is-dragging');

            });

            document.addEventListener('mouseup', function () {

                isDragging = false;

                categoryStrip.classList.remove('is-dragging');

            });

            categoryStrip.addEventListener('mouseleave', function () {

                isDragging = false;

                categoryStrip.classList.remove('is-dragging');

            });

            categoryStrip.addEventListener('mousemove', function (event) {

                if (!isDragging) return;

                event.preventDefault();

                categoryStrip.scrollLeft =
                    initialScrollLeft -
                    (event.pageX - dragStartX);

            });
        }

        // Apply filters once when the page loads.
        applyFilters();

    }

    // Initialize safely whether this script loads before or after DOMContentLoaded.
    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initializeServicesFilters
        );

    } else {

        initializeServicesFilters();

    }

const searchForm = document.getElementById('svCompactSearchForm');
const serviceInput = document.getElementById('svServiceSearch');
const locationInput = document.getElementById('svLocationSearch');
const validationMessage = document.getElementById('svSearchValidationMessage');

if (searchForm && serviceInput && locationInput) {

    // Show or hide the clear button according to field content.
    function updateClearButton(input) {
        const clearButton = document.querySelector(
            '[data-clear-target="' + input.id + '"]'
        );

        if (clearButton) {
            clearButton.hidden = input.value.length === 0;
        }
    }

    // Initialize clear buttons and handle typing.
    [serviceInput, locationInput].forEach(function (input) {

        updateClearButton(input);

        input.addEventListener('input', function () {
            updateClearButton(input);

            if (input === serviceInput && input.value.trim() !== '') {
                serviceInput.closest('.sv-compact-search-field')
                    .classList.remove('sv-search-invalid');

                if (validationMessage) {
                    validationMessage.hidden = true;
                }
            }
        });
    });

    // Clear the complete field when the cross icon is clicked.
    document.querySelectorAll('.sv-search-clear').forEach(function (button) {

        button.addEventListener('click', function () {
            const targetId = button.getAttribute('data-clear-target');
            const targetInput = document.getElementById(targetId);

            if (!targetInput) return;

            targetInput.value = '';
            updateClearButton(targetInput);
            targetInput.focus();

            if (targetInput === serviceInput) {
                serviceInput.closest('.sv-compact-search-field')
                    .classList.remove('sv-search-invalid');

                if (validationMessage) {
                    validationMessage.hidden = true;
                }
            }
        });
    });

    // Require a service whenever a location has been entered.
    searchForm.addEventListener('submit', function (event) {

        const service = serviceInput.value.trim();
        const location = locationInput.value.trim();

        if (location !== '' && service === '') {
            event.preventDefault();

            if (validationMessage) {
                validationMessage.hidden = false;
            }

            serviceInput.closest('.sv-compact-search-field')
                .classList.add('sv-search-invalid');

            serviceInput.focus();
            return;
        }

        serviceInput.closest('.sv-compact-search-field')
            .classList.remove('sv-search-invalid');

        if (validationMessage) {
            validationMessage.hidden = true;
        }
    });
}

})();
</script>

<?php

/*
|--------------------------------------------------------------------------
| Close the correct layout
|--------------------------------------------------------------------------
| Dashboard users must not receive the public website footer.
| Public visitors continue to receive the normal website footer.
|--------------------------------------------------------------------------
*/

if ($isCustomerWorkspace) {

    require APP_ROOT . '/app/views/dashboard/_shell-end.php';

} else {

    require APP_ROOT . '/app/views/layouts/footer.php';

}

?>
