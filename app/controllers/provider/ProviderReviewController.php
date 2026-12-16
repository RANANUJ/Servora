
<?php

/**
 * Handles customer reviews displayed on the provider dashboard.
 */
class ProviderReviewController extends ProviderBaseController
{
    /**
     * Display published reviews and the provider's rating summary.
     */
    public function reviews()
    {
        $provider = $this->getProviderForServiceManagement();

        if (!$provider) {
            return;
        }

        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        $reviewModel = new Review();

        $reviews = $reviewModel->getPublishedByProviderId(
            $provider['id']
        );

        $ratingSummary = $reviewModel->getProviderRatingSummary(
            $provider['id']
        );

        $this->view('provider.reviews.index', [
            'user' => $user,
            'provider' => $provider,
            'reviews' => $reviews,
            'ratingSummary' => $ratingSummary,
            'pageTitle' => 'Customer Reviews'
        ]);
    }
}
