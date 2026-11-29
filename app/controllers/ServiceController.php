
<?php

class ServiceController extends Controller
{
    // Display category services or search results
    public function index()
    {
        $searchQuery = trim($_GET['q'] ?? '');
        $location = trim($_GET['location'] ?? '');
        $categorySlug = trim($_GET['category'] ?? '');

        // SEARCH SERVICES
        if ($searchQuery !== '') {

            // Basic input limits
            if (strlen($searchQuery) > 100) {
                $searchQuery = substr($searchQuery, 0, 100);
            }

            if (strlen($location) > 100) {
                $location = substr($location, 0, 100);
            }

            $serviceModel = new Service();

            // Search active services using original spelling
            $services = $serviceModel->searchServices(
                $searchQuery,
                $location
            );

            // Prepare spelling suggestion
            $suggestion = null;

            if (empty($services)) {

                $searchableTerms = $serviceModel->getSearchableTerms();

                $normalizedQuery = strtolower($searchQuery);

                $bestDistance = PHP_INT_MAX;
                $bestSuggestion = null;

                foreach ($searchableTerms as $term) {

                    // Support both string terms and database rows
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

                    // Ignore exact matches
                    if ($normalizedTerm === $normalizedQuery) {
                        continue;
                    }

                    // Ignore very different term lengths
                    $lengthDifference = abs(
                        strlen($normalizedQuery) -
                        strlen($normalizedTerm)
                    );

                    if ($lengthDifference > 3) {
                        continue;
                    }

                    // Compare complete search term
                    $distance = levenshtein(
                        $normalizedQuery,
                        $normalizedTerm
                    );

                    // Also compare individual words
                    // Example: "AC repir" -> "AC Repair"
                    $words = preg_split(
                        '/\s+/',
                        $normalizedTerm
                    );

                    foreach ($words as $word) {

                        if ($word === '') {
                            continue;
                        }

                        $wordDistance = levenshtein(
                            $normalizedQuery,
                            $word
                        );

                        if ($wordDistance < $distance) {
                            $distance = $wordDistance;
                        }
                    }

                    // Keep the closest matching term
                    if ($distance < $bestDistance) {
                        $bestDistance = $distance;
                        $bestSuggestion = $term;
                    }
                }

                // Allow reasonable spelling mistakes
                $queryLength = strlen($normalizedQuery);

                if ($queryLength <= 3) {
                    $allowedDistance = 1;
                } elseif ($queryLength <= 6) {
                    $allowedDistance = 2;
                } else {
                    $allowedDistance = 3;
                }

                // Set suggestion if it is close enough
                if (
                    $bestSuggestion !== null &&
                    $bestDistance <= $allowedDistance &&
                    strtolower($bestSuggestion) !== $normalizedQuery
                ) {
                    $suggestion = $bestSuggestion;
                }

                /*
                 * IMPORTANT:
                 * Search again using the suggested term.
                 * This is what allows typo searches to show results.
                 */
                if (!empty($suggestion)) {

                    $services = $serviceModel->searchServices(
                        $suggestion,
                        $location
                    );
                }
            }

            // Display search results
            $this->view('services.search', [
                'pageTitle' => 'Search Services',
                'searchQuery' => $searchQuery,
                'location' => $location,
                'services' => $services,
                'suggestion' => $suggestion
            ]);

            return;
        }

        // EXISTING CATEGORY BROWSING
        if ($categorySlug === '') {

            $this->view('services.index', [
                'pageTitle' => 'Browse Services',
                'category' => null,
                'services' => []
            ]);

            return;
        }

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

        $this->view('services.index', [
            'pageTitle' => $category['name'] . ' Services',
            'category' => $category,
            'services' => $services
        ]);
    }


    // Display complete details of one service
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

        // Fetch published customer reviews
        $reviewModel = new Review();

        $reviews = $reviewModel->getPublishedByServiceId(
            $serviceId
        );

        // Fetch average rating and review count
        $ratingSummary = $reviewModel->getServiceRatingSummary(
            $serviceId
        );

        // Display service details and customer reviews
        $this->view('services.details', [
            'pageTitle' => $service['title'],
            'service' => $service,
            'reviews' => $reviews,
            'ratingSummary' => $ratingSummary,
            'csrfToken' => Csrf::token()
        ]);
    }
}
