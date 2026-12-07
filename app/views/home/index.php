
<?php include __DIR__ . '/../layouts/header.php'; ?>

<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/homepage-guest-services.css?v=8">

<!-- =========================================================
     1. HERO SECTION
========================================================= -->
<section class="servora-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="servora-hero-content">

                    <span class="servora-eyebrow">
                        <span class="servora-eyebrow-dot"></span>
                        Your Local Service Marketplace
                    </span>

                    <h1>
                        Your Everyday Tasks,
                        <span>Handled by Experts.</span>
                    </h1>

                    <p class="servora-hero-description">
                        From home repairs to everyday essentials, discover
                        trusted local professionals ready to make your life easier.
                    </p>

                    <form
                        action="<?= APP_URL ?>/services"
                        method="GET"
                        class="servora-search-form"
                        id="serviceSearchForm"
                    >
                        <div class="servora-search-fields">

                            <div class="servora-search-field">
                                <i class="bi bi-search"></i>
                                <input
                                    type="text"
                                    id="serviceSearch"
                                    name="q"
                                    placeholder="What service do you need?"
                                    maxlength="100"
                                    autocomplete="off"
                                    required
                                >
                            </div>

                            <div class="servora-search-field location-field">
                                <i class="bi bi-geo-alt"></i>
                                <input
                                    type="text"
                                    id="locationSearch"
                                    name="location"
                                    placeholder="Your location"
                                    maxlength="100"
                                    autocomplete="address-level2"
                                    required
                                >
                            </div>

                            <button type="submit" id="searchServices">
                                Search
                                <i class="bi bi-arrow-right"></i>
                            </button>

                        </div>
                    </form>

                    <div class="servora-popular-searches">
                        <strong>Popular Searches:</strong>

                        <a href="<?= APP_URL ?>/services?q=Cleaning">Cleaning</a>
                        <a href="<?= APP_URL ?>/services?q=Tutor">Tutor</a>
                        <a href="<?= APP_URL ?>/services?q=House%20for%20Rent">House for Rent</a>
                        <a href="<?= APP_URL ?>/services?q=AC%20Repair">AC Repair</a>
                    </div>

                    <div class="servora-hero-trust">
                        <div>
                            <i class="bi bi-shield-check"></i>
                            <span>Reviewed Provider Applications</span>
                        </div>

                        <div>
                            <i class="bi bi-lock-fill"></i>
                            <span>Reliable Services</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>


<!-- =========================================================
     2. TRUST STRIP
========================================================= -->
<section class="trust-strip">
    <div class="container">
        <div class="row align-items-center text-center gy-3">

            <div class="col-md-3">
                <div class="trust-strip-item">
                    <i class="bi bi-people-fill"></i>
                    <span>Local Professionals</span>
                </div>
            </div>

            <div class="col-md-3">
                <div class="trust-strip-item">
                    <i class="bi bi-shield-lock-fill"></i>
                    <span>Secure Bookings</span>
                </div>
            </div>

            <div class="col-md-3">
                <div class="trust-strip-item">
                    <i class="bi bi-star-fill"></i>
                    <span>Quality Services</span>
                </div>
            </div>

            <div class="col-md-3">
                <div class="trust-strip-item">
                    <i class="bi bi-headset"></i>
                    <span>Customer Support</span>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- =========================================================
     3. POPULAR SERVICES - HORIZONTAL CAROUSEL
========================================================= -->
<section class="featured-services-section homepage-guest-services" id="services">
    <div class="container">

        <div class="featured-services-heading">

            <div>
                <span class="section-label">DISCOVER SERVORA</span>

                <h2>
                    Popular <span>Services</span>
                </h2>

                <p>
                    Explore services offered by professionals
                    and find the right help for your needs.
                </p>
            </div>

            <!-- Only View All Services appears in the heading -->
            <a href="<?= APP_URL ?>/services" class="featured-view-all">
                View All Services
                <i class="bi bi-arrow-up-right"></i>
            </a>

        </div>


        <?php if (!empty($featuredServices)): ?>

            <div class="featured-services-carousel">

                <!-- LEFT SCROLL BUTTON -->
                <button
                    type="button"
                    class="featured-scroll-btn featured-scroll-prev"
                    id="popularServicesPrev"
                    aria-label="Scroll services left"
                    disabled
                >
                    <i class="bi bi-chevron-left"></i>
                </button>


                <!-- SERVICE CARDS VIEWPORT -->
                <div class="featured-services-viewport" id="popularServicesViewport">

                    <div class="row g-3 featured-services-track" id="popularServicesTrack">

                        <?php foreach ($featuredServices as $service): ?>

                            <?php
                            $serviceUrl = APP_URL .
                                '/service/details?id=' .
                                urlencode($service['id']);

                            $priceLabel = 'Contact for price';

                            if ($service['price_type'] === 'fixed') {

                                $priceLabel = '₹' .
                                    number_format((float) $service['price'], 0);

                            } elseif ($service['price_type'] === 'starting_from') {

                                $priceLabel = 'From ₹' .
                                    number_format((float) $service['price'], 0);

                            } elseif ($service['price_type'] === 'hourly') {

                                $priceLabel = '₹' .
                                    number_format((float) $service['price'], 0) .
                                    ' / hour';

                            } elseif ($service['price_type'] === 'negotiable') {

                                $priceLabel = 'Negotiable';

                            }

                            $providerName = !empty($service['business_name'])
                                ? $service['business_name']
                                : ($service['provider_name'] ?? 'Local professional');

                            $serviceImage = !empty($service['service_image'])
                                ? APP_URL . '/' . ltrim($service['service_image'], '/')
                                : null;
                            ?>

                            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">

                                <a
                                    href="<?= htmlspecialchars($serviceUrl, ENT_QUOTES, 'UTF-8') ?>"
                                    class="featured-service-card"
                                >

                                    <div class="featured-service-image">

                                        <?php if ($serviceImage): ?>

                                            <img
                                                src="<?= htmlspecialchars($serviceImage, ENT_QUOTES, 'UTF-8') ?>"
                                                alt="<?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>"
                                                loading="lazy"
                                                decoding="async"
                                            >

                                        <?php else: ?>

                                            <div class="service-image-placeholder">
                                                <i class="bi bi-tools"></i>
                                            </div>

                                        <?php endif; ?>

                                    </div>


                                    <div class="featured-service-content">

                                        <span class="featured-service-category">
                                            <?= htmlspecialchars($service['subcategory_name'] ?? 'Service', ENT_QUOTES, 'UTF-8') ?>
                                        </span>

                                        <h4>
                                            <?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>
                                        </h4>

                                        <div class="featured-service-provider">
                                            <i class="bi bi-person-circle"></i>

                                            <span>
                                                <?= htmlspecialchars($providerName, ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </div>


                                        <?php if (!empty($service['review_count'])): ?>

                                            <div class="featured-service-rating">
                                                <i class="bi bi-star-fill"></i>

                                                <strong>
                                                    <?= htmlspecialchars((string) $service['average_rating'], ENT_QUOTES, 'UTF-8') ?>
                                                </strong>

                                                <span>
                                                    (<?= (int) $service['review_count'] ?> reviews)
                                                </span>
                                            </div>

                                        <?php else: ?>

                                            <div class="featured-service-rating no-rating">
                                                <i class="bi bi-star"></i>
                                                <span>New service</span>
                                            </div>

                                        <?php endif; ?>


                                        <div class="featured-service-footer">
                                            <strong>
                                                <?= htmlspecialchars($priceLabel, ENT_QUOTES, 'UTF-8') ?>
                                            </strong>

                                            <span class="featured-service-arrow">
                                                <i class="bi bi-arrow-right"></i>
                                            </span>
                                        </div>

                                    </div>

                                </a>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>


                <!-- RIGHT SCROLL BUTTON -->
                <button
                    type="button"
                    class="featured-scroll-btn featured-scroll-next"
                    id="popularServicesNext"
                    aria-label="Scroll services right"
                >
                    <i class="bi bi-chevron-right"></i>
                </button>

            </div>

        <?php else: ?>

            <div class="featured-services-empty">
                <i class="bi bi-search"></i>

                <h4>Services are coming soon</h4>

                <p>
                    We are working on bringing more
                    local professionals to Servora.
                </p>
            </div>

        <?php endif; ?>

    </div>
</section>


<!-- =========================================================
     4. HOW SERVORA WORKS
========================================================= -->
<section class="how-it-works-section" id="how-it-works">
    <div class="container">

        <div class="text-center works-heading">
            <span class="section-label">
                SIMPLE & CONVENIENT
            </span>

            <h2>
                Getting help is <span>easy.</span>
            </h2>

            <p>
                Finding the right professional for your needs
                takes just three simple steps.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="works-card">

                    <div class="works-icon">
                        <i class="bi bi-search"></i>
                        <span>01</span>
                    </div>

                    <h5>Find a Service</h5>

                    <p>
                        Explore available services and discover
                        professionals in your area.
                    </p>

                </div>
            </div>

            <div class="col-md-4">
                <div class="works-card">

                    <div class="works-icon">
                        <i class="bi bi-person-check"></i>
                        <span>02</span>
                    </div>

                    <h5>Choose Your Expert</h5>

                    <p>
                        Compare professional profiles and select
                        the right person for your requirements.
                    </p>

                </div>
            </div>

            <div class="col-md-4">
                <div class="works-card">

                    <div class="works-icon">
                        <i class="bi bi-calendar-check"></i>
                        <span>03</span>
                    </div>

                    <h5>Book Your Service</h5>

                    <p>
                        Send your booking request and get the help
                        you need at your convenience.
                    </p>

                </div>
            </div>

        </div>
    </div>
</section>


<!-- =========================================================
     5. WHY CHOOSE SERVORA
========================================================= -->
<section class="why-servora-section" id="about">
    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-5">

                <span class="section-label">
                    WHY SERVORA?
                </span>

                <h2 class="why-heading">
                    Making everyday services
                    <span>simple and reliable.</span>
                </h2>

                <p class="why-description">
                    We connect you with skilled local professionals
                    so you can get everyday tasks done with confidence
                    and convenience.
                </p>

                <a href="<?= APP_URL ?>/services" class="btn why-button">
                    Discover Servora
                    <i class="bi bi-arrow-up-right ms-2"></i>
                </a>

            </div>

            <div class="col-lg-7">

                <div class="row g-4">

                    <div class="col-md-6">
                        <div class="why-feature-card">

                            <div class="why-feature-icon">
                                <i class="bi bi-patch-check"></i>
                            </div>

                            <h5>Verified Professionals</h5>

                            <p>
                                Find professionals whose profiles
                                are reviewed by our team.
                            </p>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="why-feature-card">

                            <div class="why-feature-icon">
                                <i class="bi bi-clock"></i>
                            </div>

                            <h5>Convenient Booking</h5>

                            <p>
                                Discover services and send booking
                                requests with ease.
                            </p>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="why-feature-card">

                            <div class="why-feature-icon">
                                <i class="bi bi-shield-check"></i>
                            </div>

                            <h5>Reliable Experience</h5>

                            <p>
                                Access clear professional profiles
                                and service information.
                            </p>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="why-feature-card">

                            <div class="why-feature-icon">
                                <i class="bi bi-headset"></i>
                            </div>

                            <h5>Customer Support</h5>

                            <p>
                                Get assistance when you need help
                                with your service experience.
                            </p>

                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>


<!-- =========================================================
     6. YOUR NEXT STEP STARTS HERE
========================================================= -->
<section class="join-servora-section">
    <div class="container">

        <div class="join-servora-content">

            <span class="join-badge">
                YOUR NEXT STEP STARTS HERE
            </span>

            <h2>
                Great service is just
                <span>around the corner.</span>
            </h2>

            <p>
                Whether you need a helping hand or want to grow
                your service business, Servora brings opportunities
                closer to you.
            </p>

            <div class="join-buttons">

                <a
                    href="<?= APP_URL ?>/services"
                    class="join-primary-btn"
                >
                    Find a Professional
                    <i class="bi bi-arrow-right"></i>
                </a>

                <a
                    href="<?= APP_URL ?>/register"
                    class="join-secondary-btn"
                >
                    Become a Service Provider
                    <i class="bi bi-arrow-up-right"></i>
                </a>

            </div>

        </div>
    </div>
</section>


<!-- =========================================================
     7. CONTACT SECTION
========================================================= -->
<section class="contact-section" id="contact">
    <div class="container">

        <div class="row g-5 align-items-center">

            <div class="col-lg-5">

                <span class="section-label">
                    GET IN TOUCH
                </span>

                <h2 class="contact-heading">
                    We're here to
                    <span>help you.</span>
                </h2>

                <p class="contact-description">
                    Have a question about Servora? Need assistance?
                    Send us a message and our team will get back to you.
                </p>

                <div class="contact-info-item">

                    <div class="contact-info-icon">
                        <i class="bi bi-envelope"></i>
                    </div>

                    <div>
                        <h6>Email Us</h6>
                        <p>support@servora.in</p>
                    </div>

                </div>

                <div class="contact-info-item">

                    <div class="contact-info-icon">
                        <i class="bi bi-headset"></i>
                    </div>

                    <div>
                        <h6>Customer Support</h6>
                        <p>We're here to assist you.</p>
                    </div>

                </div>

            </div>


            <!-- CONTACT FORM -->
            <div class="col-lg-7">

                <div class="contact-form-card">

                    <h4>Send us a message</h4>

                    <p>
                        Fill in the details below and we'll be in touch.
                    </p>

                    <form
                        id="contactForm"
                        action="<?= APP_URL ?>/contact/store"
                        method="POST"
                    >

                        <div
                            id="contactFormMessage"
                            class="alert d-none"
                            role="alert"
                            aria-live="polite"
                        ></div>

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(Csrf::token()) ?>"
                        >

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="contactName">
                                    Your Name
                                </label>

                                <input
                                    type="text"
                                    id="contactName"
                                    name="name"
                                    class="form-control"
                                    placeholder="Enter your name"
                                    maxlength="120"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="contactEmail">
                                    Email Address
                                </label>

                                <input
                                    type="email"
                                    id="contactEmail"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter your email"
                                    maxlength="190"
                                    required
                                >
                            </div>

                            <div class="col-12">
                                <label for="contactSubject">
                                    Subject
                                </label>

                                <input
                                    type="text"
                                    id="contactSubject"
                                    name="subject"
                                    class="form-control"
                                    placeholder="How can we help?"
                                    maxlength="180"
                                    required
                                >
                            </div>

                            <div class="col-12">
                                <label for="contactMessage">
                                    Your Message
                                </label>

                                <textarea
                                    id="contactMessage"
                                    name="message"
                                    class="form-control"
                                    rows="5"
                                    maxlength="10000"
                                    placeholder="Write your message..."
                                    required
                                ></textarea>
                            </div>

                            <div class="col-12">
                                <button
                                    type="submit"
                                    id="contactSubmitButton"
                                    class="contact-submit-btn"
                                >
                                    Send Message
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </button>
                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>
</section>


<!-- =========================================================
     8. HOMEPAGE JAVASCRIPT
========================================================= -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =====================================================
       1. CONTACT FORM AJAX
    ===================================================== */

    const contactForm = document.getElementById('contactForm');
    const messageBox = document.getElementById('contactFormMessage');
    const submitButton = document.getElementById('contactSubmitButton');

    if (contactForm && messageBox && submitButton) {

        contactForm.addEventListener('submit', async function (event) {

            event.preventDefault();

            if (!contactForm.checkValidity()) {
                contactForm.reportValidity();
                return;
            }

            const originalButtonContent = submitButton.innerHTML;
            const formData = new FormData(contactForm);

            messageBox.className = 'alert alert-info';
            messageBox.textContent = 'Sending your message...';

            submitButton.disabled = true;
            submitButton.innerHTML = 'Sending...';

            try {

                const response = await fetch(contactForm.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                let result;

                try {
                    result = await response.json();
                } catch (jsonError) {
                    throw new Error('Invalid server response.');
                }

                if (!response.ok || !result.success) {

                    messageBox.className = 'alert alert-danger';

                    messageBox.textContent = result.message
                        || 'Unable to send your message. Please try again.';

                    return;
                }

                messageBox.className = 'alert alert-success';

                messageBox.textContent = result.message
                    || 'Thank you! Your message has been sent successfully.';

                contactForm.reset();

            } catch (error) {

                messageBox.className = 'alert alert-danger';

                messageBox.textContent =
                    'Something went wrong. Please try again.';

            } finally {

                submitButton.disabled = false;
                submitButton.innerHTML = originalButtonContent;

            }

        });

    }


    /* =====================================================
       2. POPULAR SERVICES HORIZONTAL SCROLL
    ===================================================== */

    const viewport = document.getElementById('popularServicesViewport');
    const track = document.getElementById('popularServicesTrack');

    const prevButton = document.getElementById('popularServicesPrev');
    const nextButton = document.getElementById('popularServicesNext');

    if (viewport && track && prevButton && nextButton) {

        function updateScrollButtons() {

            const maxScroll = viewport.scrollWidth - viewport.clientWidth;
            const currentScroll = viewport.scrollLeft;

            // Disable left arrow at the beginning.
            prevButton.disabled = currentScroll <= 2;

            // Disable right arrow at the end.
            nextButton.disabled = currentScroll >= maxScroll - 2;

            // Keep both buttons visible whenever service cards exist.
            prevButton.style.display = 'flex';
            nextButton.style.display = 'flex';
        }


        function getScrollAmount() {

            const firstCard = track.querySelector(':scope > div');

            if (!firstCard) {
                return viewport.clientWidth;
            }

            // Include the card width and its horizontal spacing.
            const cardWidth = firstCard.getBoundingClientRect().width;

            return cardWidth;
        }


        function scrollServices(direction) {

            const amount = getScrollAmount();

            viewport.scrollBy({
                left: direction * amount,
                behavior: 'smooth'
            });

        }


        // Scroll left.
        prevButton.addEventListener('click', function () {
            scrollServices(-1);
        });


        // Scroll right.
        nextButton.addEventListener('click', function () {
            scrollServices(1);
        });


        // Update button states while scrolling.
        viewport.addEventListener('scroll', updateScrollButtons, {
            passive: true
        });


        // Recalculate after window resizing.
        window.addEventListener('resize', updateScrollButtons);


        // Recalculate after images and layout have loaded.
        window.addEventListener('load', updateScrollButtons);


        // Initial button state.
        updateScrollButtons();

    }

});
</script>


<!-- =========================================================
     9. FOOTER
     INCLUDE ONLY ONCE, AT THE VERY END
========================================================= -->
<?php include APP_ROOT . '/app/views/layouts/footer.php'; ?>
