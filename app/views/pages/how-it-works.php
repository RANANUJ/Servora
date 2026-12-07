
<?php include APP_ROOT . '/app/views/layouts/header.php'; ?>

<main class="srv-page srv-how-page">

    <!-- HERO -->
    <section class="how-hero">
        <div class="container">
            <div class="how-hero-grid">

                <div class="how-hero-copy">
                    <span class="srv-eyebrow">
                        <i class="bi bi-lightning-charge-fill"></i>
                        SIMPLE. CLEAR. CONVENIENT.
                    </span>

                    <h1>
                        Getting things done
                        <span>should be easy.</span>
                    </h1>

                    <p>
                        Find the right professional, explore services
                        and send a booking request. Servora makes
                        discovering local services simpler.
                    </p>

                    <div class="how-hero-actions">
                        <a href="<?= APP_URL ?>/services"
                           class="srv-btn srv-btn-red">
                            Explore Services
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="#customer-journey"
                           class="srv-btn srv-btn-light">
                            See How It Works
                        </a>
                    </div>

                    <div class="how-hero-points">
                        <span><i class="bi bi-check-circle-fill"></i> Easy discovery</span>
                        <span><i class="bi bi-check-circle-fill"></i> Clear service details</span>
                        <span><i class="bi bi-check-circle-fill"></i> Simple booking requests</span>
                    </div>
                </div>

                <div class="how-hero-visual">
                    <div class="how-visual-main">
                        <div class="how-visual-top">
                            <span class="how-visual-dot"></span>
                            <span class="how-visual-dot"></span>
                            <span class="how-visual-dot"></span>
                            <span class="how-visual-label">YOUR SERVICE JOURNEY</span>
                        </div>

                        <div class="how-search-preview">
                            <i class="bi bi-search"></i>
                            <span>What service do you need?</span>
                            <i class="bi bi-sliders"></i>
                        </div>

                        <div class="how-preview-heading">
                            Discover services
                            <span>Find what you need</span>
                        </div>

                        <div class="how-preview-service">
                            <div class="how-preview-icon coral">
                                <i class="bi bi-lightning-charge"></i>
                            </div>
                            <div>
                                <strong>Electrical Services</strong>
                                <small>Explore available professionals</small>
                            </div>
                            <i class="bi bi-chevron-right"></i>
                        </div>

                        <div class="how-preview-service">
                            <div class="how-preview-icon navy">
                                <i class="bi bi-tools"></i>
                            </div>
                            <div>
                                <strong>Home Repairs</strong>
                                <small>Find services for your home</small>
                            </div>
                            <i class="bi bi-chevron-right"></i>
                        </div>

                        <div class="how-preview-service">
                            <div class="how-preview-icon red">
                                <i class="bi bi-house-check"></i>
                            </div>
                            <div>
                                <strong>Home Services</strong>
                                <small>Discover local service options</small>
                            </div>
                            <i class="bi bi-chevron-right"></i>
                        </div>

                        <div class="how-preview-footer">
                            <i class="bi bi-check-circle-fill"></i>
                            Your next step starts here.
                        </div>
                    </div>

                    <div class="how-floating-note">
                        <i class="bi bi-calendar-check"></i>
                        <div>
                            <strong>Simple booking</strong>
                            <span>Send your request online</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- CUSTOMER PROCESS -->
    <section class="srv-section customer-journey-section"
             id="customer-journey">

        <div class="container">

            <div class="srv-heading">
                <span class="srv-eyebrow">FOR CUSTOMERS</span>
                <h2>From searching to booking.</h2>
                <p>
                    Follow these simple steps to find a service
                    that matches your needs.
                </p>
            </div>

            <div class="customer-process">

                <div class="customer-process-card">
                    <span class="process-step">01</span>
                    <div class="process-icon-box">
                        <i class="bi bi-search"></i>
                    </div>
                    <h3>Explore Services</h3>
                    <p>
                        Browse different service categories
                        or search for exactly what you need.
                    </p>
                    <span class="process-small-label">DISCOVER</span>
                </div>

                <div class="process-connector">
                    <i class="bi bi-arrow-right"></i>
                </div>

                <div class="customer-process-card">
                    <span class="process-step">02</span>
                    <div class="process-icon-box">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>
                    <h3>Compare Professionals</h3>
                    <p>
                        Review service descriptions, prices,
                        provider information and available reviews.
                    </p>
                    <span class="process-small-label">CHOOSE</span>
                </div>

                <div class="process-connector">
                    <i class="bi bi-arrow-right"></i>
                </div>

                <div class="customer-process-card">
                    <span class="process-step">03</span>
                    <div class="process-icon-box">
                        <i class="bi bi-calendar2-check"></i>
                    </div>
                    <h3>Send a Booking</h3>
                    <p>
                        Select your service, provide the required
                        details and submit your booking request.
                    </p>
                    <span class="process-small-label">BOOK</span>
                </div>

                <div class="process-connector">
                    <i class="bi bi-arrow-right"></i>
                </div>

                <div class="customer-process-card">
                    <span class="process-step">04</span>
                    <div class="process-icon-box">
                        <i class="bi bi-house-check"></i>
                    </div>
                    <h3>Manage Your Service</h3>
                    <p>
                        Track booking updates, view booking
                        information and review completed services.
                    </p>
                    <span class="process-small-label">COMPLETE</span>
                </div>

            </div>

            <div class="how-customer-note">
                <i class="bi bi-info-circle"></i>
                <p>
                    Booking requests are subject to the provider's
                    response and confirmation. You can follow
                    your booking status through your account.
                </p>
            </div>

        </div>
    </section>


    <!-- PROVIDER PROCESS -->
    <section class="provider-journey-section">

        <div class="container">

            <div class="provider-journey-grid">

                <div class="provider-journey-intro">
                    <span class="srv-eyebrow">
                        FOR SERVICE PROFESSIONALS
                    </span>

                    <h2>
                        Bring your services
                        <span>to more customers.</span>
                    </h2>

                    <p>
                        Are you a professional offering local
                        services? Join Servora and create a business
                        profile to showcase your services.
                    </p>

                    <a href="<?= APP_URL ?>/register"
                       class="srv-btn srv-btn-red">
                        Join as a Provider
                        <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>

                <div class="provider-journey-steps">

                    <div class="provider-process-item">
                        <div class="provider-process-number">01</div>
                        <div>
                            <h3>Create Your Provider Account</h3>
                            <p>
                                Register as a service provider and
                                enter your business information.
                            </p>
                        </div>
                    </div>

                    <div class="provider-process-item">
                        <div class="provider-process-number">02</div>
                        <div>
                            <h3>Submit Your Application</h3>
                            <p>
                                Provide your business details and
                                submit your application for admin review.
                            </p>
                        </div>
                    </div>

                    <div class="provider-process-item">
                        <div class="provider-process-number">03</div>
                        <div>
                            <h3>Wait for Application Review</h3>
                            <p>
                                The administration reviews your
                                application and updates its status.
                            </p>
                        </div>
                    </div>

                    <div class="provider-process-item">
                        <div class="provider-process-number">04</div>
                        <div>
                            <h3>Start Managing Your Services</h3>
                            <p>
                                Once approved, access your provider
                                dashboard and manage your business.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

            <div class="provider-review-note">
                <i class="bi bi-shield-check"></i>
                <div>
                    <strong>Application approval is required.</strong>
                    <p>
                        Provider dashboard access and service
                        management become available after approval.
                        If an application is rejected, the applicant
                        can review the feedback and resubmit it.
                    </p>
                </div>
            </div>

        </div>
    </section>


    <!-- BOOKING INFORMATION -->
    <section class="srv-section booking-info-section">

        <div class="container">

            <div class="srv-heading">
                <span class="srv-eyebrow">YOUR ACCOUNT</span>
                <h2>Everything in one place.</h2>
                <p>
                    Your Servora account helps you manage
                    your service activity.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="booking-info-card">
                        <i class="bi bi-calendar-week"></i>
                        <h3>Booking Management</h3>
                        <p>
                            View your booking history and
                            follow the latest booking updates.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="booking-info-card">
                        <i class="bi bi-bell"></i>
                        <h3>Notifications</h3>
                        <p>
                            Stay informed about relevant booking
                            and account notifications.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="booking-info-card">
                        <i class="bi bi-star"></i>
                        <h3>Reviews</h3>
                        <p>
                            Share your experience after
                            completing an eligible booking.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>


    <!-- FINAL CTA -->
    <section class="srv-final-cta">
        <div class="container">
            <div class="srv-final-cta-inner">
                <span class="srv-eyebrow">
                    MAKE YOUR NEXT STEP SIMPLE
                </span>

                <h2>Ready to discover Servora?</h2>

                <p>
                    Explore available services and find
                    professionals for your everyday needs.
                </p>

                <a href="<?= APP_URL ?>/services"
                   class="srv-btn srv-btn-white">
                    Explore All Services
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

</main>

<?php include APP_ROOT . '/app/views/layouts/footer.php'; ?>
