
<?php

class HomeController extends Controller
{
    /**
     * Display the Servora homepage.
     *
     * Guests see up to 20 popular services in a scrollable section.
     * Signed-in users retain the existing eight-service limit.
     */
    public function index()
    {
        $categoryModel = new Category();
        $serviceModel = new Service();

        // Get all active main categories.
        $categories = $categoryModel->getMainCategories();

        // Attach subcategories to each main category.
        foreach ($categories as &$category) {

            $category['subcategories'] =
                $categoryModel->getSubcategories($category['id']);

        }

        unset($category);

        // Check whether the visitor is logged in.
        $isGuest = empty($_SESSION['user_id']);

        /*
         * Guests: load up to 20 featured services for horizontal scrolling.
         * Logged-in users: retain the existing eight-service limit.
         */
        $featuredServices = $serviceModel->getFeaturedServices(
            $isGuest ? 20 : 8
        );

        // Send homepage data to the view.
        $this->view('home.index', [
            'categories' => $categories,
            'featuredServices' => $featuredServices,
            'isGuest' => $isGuest
        ]);
    }
}
