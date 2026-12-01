
<?php

class HomeController extends Controller
{
    // Display the homepage
    public function index()
    {
        $categoryModel = new Category();
        $serviceModel = new Service();

        // Get all active main categories
        $categories = $categoryModel->getMainCategories();

        // Attach subcategories to each main category
        foreach ($categories as &$category) {

            $category['subcategories'] =
                $categoryModel->getSubcategories($category['id']);

        }

        unset($category);

        // Get actual services for the homepage
        $featuredServices = $serviceModel->getFeaturedServices(8);

        // Display homepage
        $this->view('home.index', [
            'categories' => $categories,
            'featuredServices' => $featuredServices
        ]);
    }
}
