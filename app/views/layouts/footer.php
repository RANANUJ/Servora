
<?php

// Generate a version number for the custom JavaScript file.
// This changes automatically whenever script.js is modified.

$scriptFilePath = APP_ROOT . '/public/assets/js/script.js';

clearstatcache(true, $scriptFilePath);

$scriptVersion = is_file($scriptFilePath)
    ? (string) filemtime($scriptFilePath)
    : '1';

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$appBasePath = rtrim(parse_url(APP_URL, PHP_URL_PATH) ?: '', '/');

$providerRoutePrefix = $appBasePath . '/provider/';

$isProviderWorkspacePage =
    strpos($requestPath, $providerRoutePrefix) === 0 &&
    strpos($requestPath, $providerRoutePrefix . 'application/') !== 0;

if ($isProviderWorkspacePage) {
    require APP_ROOT . '/app/views/provider/layouts/footer.php';
    return;
}
?>

<!-- FOOTER -->
<footer class="main-footer">

    <div class="container">

        <div class="row g-4 footer-main">

            <!-- BRAND -->
            <div class="col-lg-4 col-md-6">

                <a href="<?= APP_URL ?>/" class="footer-brand">
                    <i class="bi bi-geo-alt-fill"></i>
                    servora<span>.</span>
                </a>

                <p class="footer-description">
                    Your trusted local service marketplace.
                    Discover skilled professionals and make
                    everyday tasks easier with Servora.
                </p>

                <div class="footer-socials">

                    <a href="#" aria-label="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>

                    <a href="#" aria-label="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>

                    <a href="#" aria-label="LinkedIn">
                        <i class="bi bi-linkedin"></i>
                    </a>

                    <a href="#" aria-label="Twitter">
                        <i class="bi bi-twitter-x"></i>
                    </a>

                </div>

            </div>

            <!-- QUICK LINKS -->
            <div class="col-lg-2 col-md-6">

                <h5>Quick Links</h5>

                <ul class="footer-links">
                    <li><a href="<?= APP_URL ?>/">Home</a></li>
                    <li><a href="<?= APP_URL ?>/#services">Explore Services</a></li>
                    <li><a href="<?= APP_URL ?>/#how-it-works">How It Works</a></li>
                    <li><a href="<?= APP_URL ?>/#about">About Us</a></li>
                    <li><a href="<?= APP_URL ?>/#contact">Contact</a></li>
                </ul>

            </div>

            <!-- FOR CUSTOMERS -->
            <div class="col-lg-3 col-md-6">

                <h5>For Customers</h5>

                <ul class="footer-links">
                    <li><a href="<?= APP_URL ?>/register">Create Account</a></li>
                    <li><a href="<?= APP_URL ?>/login">Customer Login</a></li>
                    <li><a href="<?= APP_URL ?>/services">Browse Services</a></li>
                    <li><a href="<?= APP_URL ?>/#contact">Get Help</a></li>
                </ul>

            </div>

            <!-- FOR PROFESSIONALS -->
            <div class="col-lg-3 col-md-6">

                <h5>For Professionals</h5>

                <ul class="footer-links">
                    <li><a href="<?= APP_URL ?>/login">Become a Service Provider</a></li>
                    <li><a href="<?= APP_URL ?>/#contact">Contact Support</a></li>
                </ul>

            </div>

        </div>

        <!-- FOOTER BOTTOM -->
        <div class="footer-bottom">

            <p>
                &copy; <?= date('Y'); ?> Servora.
                All rights reserved.
            </p>

            <div>
                <a href="<?= APP_URL ?>/privacy-policy">Privacy Policy</a>
                <a href="<?= APP_URL ?>/terms">Terms of Service</a>
            </div>

        </div>

    </div>

</footer>

<!-- JQUERY: LOAD BEFORE CUSTOM JAVASCRIPT -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- BOOTSTRAP JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SERVORA CUSTOM JAVASCRIPT: AUTOMATIC CACHE VERSIONING -->
<script src="<?= APP_URL ?>/assets/js/script.js?v=<?= htmlspecialchars($scriptVersion, ENT_QUOTES, 'UTF-8') ?>"></script>

<!-- Bravos AI Chatbot Widget -->
<script src="https://api.bravos-ai.com/widget/wgt_AU1V37mZD4kKdhT32y0kNQ.js"></script>

</body>
</html>
