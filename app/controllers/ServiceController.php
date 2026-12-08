
<?php

class ServiceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Load main categories and their subcategories
    |--------------------------------------------------------------------------
    */

    private function getCategoryData()
    {
        global $pdo;

        $query = $pdo->prepare("
            SELECT id, name, slug, parent_id
            FROM categories
            ORDER BY name ASC
        ");

        $query->execute();

        $allCategories = $query->fetchAll(PDO::FETCH_ASSOC);

        $mainCategories = [];
        $subcategories = [];

        foreach ($allCategories as $category) {

            $parentId = (int) ($category['parent_id'] ?? 0);

            if ($parentId === 0) {

                $category['id'] = (int) $category['id'];
                $category['parent_id'] = 0;
                $category['subcategories'] = [];

                $mainCategories[$category['id']] = $category;
            }
        }

        foreach ($allCategories as $category) {

            $parentId = (int) ($category['parent_id'] ?? 0);

            if ($parentId > 0) {

                $category['id'] = (int) $category['id'];
                $category['parent_id'] = $parentId;

                $subcategories[] = $category;

                if (isset($mainCategories[$parentId])) {
                    $mainCategories[$parentId]['subcategories'][] = $category;
                }
            }
        }

        return [
            'categories' => array_values($mainCategories),
            'subcategories' => $subcategories
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | Render the correct services listing
    |--------------------------------------------------------------------------
    | Visitors receive the redesigned public listing.
    | Logged-in users retain the existing services.index view.
    |--------------------------------------------------------------------------
    */

    private function renderServicesListing($data)
    {
        if (empty($_SESSION['user_id'])) {

            $this->view('services.public-index', $data);

            return;
        }

        $this->view('services.index', $data);
    }


    /*
    |--------------------------------------------------------------------------
    | Display services, search results and category results
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $searchQuery = trim($_GET['q'] ?? '');
        $location = trim($_GET['location'] ?? '');
        $categorySlug = trim($_GET['category'] ?? '');

        $categoryData = $this->getCategoryData();

        $categories = $categoryData['categories'];
        $mainCategories = $categories;
        $subcategories = $categoryData['subcategories'];


        /*
        |--------------------------------------------------------------------------
        | SEARCH SERVICES
        |--------------------------------------------------------------------------
        */

        if ($searchQuery !== '' || $location !== '') {

            $searchQuery = substr($searchQuery, 0, 100);
            $location = substr($location, 0, 100);

            $serviceModel = new Service();

            // A location can be searched on its own, without a service name.
            $services = $serviceModel->searchServices(
                $searchQuery,
                $location
            );

            $suggestion = null;

            // Spelling suggestions apply only when the user entered a service query.
            if ($searchQuery !== '' && empty($services)) {

                $searchableTerms = $serviceModel->getSearchableTerms();

                $normalizedQuery = strtolower($searchQuery);

                $bestDistance = PHP_INT_MAX;
                $bestSuggestion = null;

                foreach ($searchableTerms as $term) {

                    if (is_array($term)) {

                        $term = $term['title']
                            ?? $term['name']
                            ?? $term['term']
                            ?? '';
                    }

                    $term = trim((string) $term);

                    if ($term === '') {
                        continue;
                    }

                    $normalizedTerm = strtolower($term);

                    if ($normalizedTerm === $normalizedQuery) {
                        continue;
                    }

                    if (
                        abs(
                            strlen($normalizedQuery) -
                            strlen($normalizedTerm)
                        ) > 3
                    ) {
                        continue;
                    }

                    $distance = levenshtein(
                        $normalizedQuery,
                        $normalizedTerm
                    );

                    $words = preg_split('/\s+/', $normalizedTerm);

                    foreach ($words as $word) {

                        if ($word === '') {
                            continue;
                        }

                        $wordDistance = levenshtein(
                            $normalizedQuery,
                            $word
                        );

                        $distance = min($distance, $wordDistance);
                    }

                    if ($distance < $bestDistance) {

                        $bestDistance = $distance;
                        $bestSuggestion = $term;
                    }
                }

                $queryLength = strlen($normalizedQuery);

                if ($queryLength <= 3) {
                    $allowedDistance = 1;
                } elseif ($queryLength <= 6) {
                    $allowedDistance = 2;
                } else {
                    $allowedDistance = 3;
                }

                if (
                    $bestSuggestion !== null &&
                    $bestDistance <= $allowedDistance
                ) {

                    $suggestion = $bestSuggestion;

                    $services = $serviceModel->searchServices(
                        $suggestion,
                        $location
                    );
                }
            }

            $this->renderServicesListing([

                'pageTitle' => $searchQuery !== '' ? 'Search Services' : 'Services in ' . $location,

                'category' => null,

                'categories' => $categories,
                'mainCategories' => $mainCategories,
                'subcategories' => $subcategories,

                'services' => $services,

                'searchQuery' => $searchQuery,
                'searchLocation' => $location,

                'suggestion' => $suggestion

            ]);

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | ALL SERVICES
        |--------------------------------------------------------------------------
        */

        if ($categorySlug === '') {

            $serviceModel = new Service();

            $services = $serviceModel->searchServices('', '');

            $this->renderServicesListing([

                'pageTitle' => 'Explore Services',

                'category' => null,

                'categories' => $categories,
                'mainCategories' => $mainCategories,
                'subcategories' => $subcategories,

                'services' => $services,

                'searchQuery' => '',
                'searchLocation' => ''

            ]);

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | CATEGORY PAGE
        |--------------------------------------------------------------------------
        */

        $categoryModel = new Category();

        $category = $categoryModel->findMainCategoryBySlug(
            $categorySlug
        );

        if (!$category) {

            http_response_code(404);

            $this->view('services.not-found', [
                'pageTitle' => 'Category Not Found'
            ]);

            return;
        }

        $serviceModel = new Service();

        $services = $serviceModel->getServicesByMainCategory(
            $category['id']
        );

        $this->renderServicesListing([

            'pageTitle' => $category['name'] . ' Services',

            'category' => $category,

            'categories' => $categories,
            'mainCategories' => $mainCategories,
            'subcategories' => $subcategories,

            'services' => $services,

            'searchQuery' => '',
            'searchLocation' => ''

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Display service details
    |--------------------------------------------------------------------------
    */

    public function details()
    {
        $serviceId = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$serviceId || $serviceId < 1) {

            http_response_code(404);

            $this->view('services.not-found', [
                'pageTitle' => 'Service Not Found'
            ]);

            return;
        }

        $serviceModel = new Service();

        $service = $serviceModel->findActiveById($serviceId);

        if (!$service) {

            http_response_code(404);

            $this->view('services.not-found', [
                'pageTitle' => 'Service Not Found'
            ]);

            return;
        }

        $reviewModel = new Review();

        $reviews = $reviewModel->getPublishedByServiceId($serviceId);

        $ratingSummary = $reviewModel->getServiceRatingSummary($serviceId);

        $this->view('services.details', [

            'pageTitle' => $service['title'],

            'service' => $service,

            'reviews' => $reviews,

            'ratingSummary' => $ratingSummary,

            'csrfToken' => Csrf::token()

        ]);
    }
}
