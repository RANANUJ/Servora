
<?php

class PageController extends Controller
{
    /**
     * How It Works page.
     */
    public function howItWorks()
    {
        $this->view('pages.how-it-works');
    }

    /**
     * About Servora page.
     */
    public function about()
    {
        $this->view('pages.about');
    }

    /**
     * Contact Servora page.
     */
    public function contact()
    {
        $this->view('pages.contact');
    }

    public function privacyPolicy()
    {
        $this->view('pages.privacy-policy');
    }

    public function terms()
    {
        $this->view('pages.terms');
    }
}