<!-- Smart Cab Booking System - Modern Animated Home Page -->
<!-- Location: views/home.php -->

<!-- 1. Hero Section with Live Interactive NCR Coverage Map Preview -->
<section class="hero-section d-flex align-items-center">
    <div class="hero-bg-grid"></div>
    <div class="hero-orb orb-1"></div>
    <div class="hero-orb orb-2"></div>

    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center g-5">

            <!-- Left Headline & CTA -->
            <div class="col-lg-6 text-center text-lg-start">
                <div class="hero-pill-badge mb-3">
                    <span class="pulse-indicator me-0"></span>
                    <span>100% Offline GPS &amp; Live Ride Simulator</span>
                </div>

                <h1 class="display-3 text-dark fw-bold mb-3 brand-font" style="line-height: 1.08;">
                    Move Smarter Across <span class="text-primary">Delhi NCR</span>
                </h1>

                <p class="lead text-muted mb-4 fs-5" style="line-height: 1.65;">
                    Book rides across <strong>16 live hubs</strong>, add mid-ride stops or friend pickups, and track every turn in real time with our smooth HTML5 Canvas GPS engine.
                </p>

                <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3 mb-4">
                    <a href="index.php?controller=auth&action=register" class="btn btn-primary-custom btn-lg px-4 py-3">
                        <i class="bi bi-taxi-front-fill"></i> Book A Ride
                    </a>
                    <a href="index.php?controller=auth&action=driverRegister" class="btn btn-accent-custom btn-lg px-4 py-3">
                        <i class="bi bi-car-front-fill"></i> Become a Driver
                    </a>
                    <a href="index.php?controller=auth&action=login" class="btn btn-ghost-custom btn-lg px-4 py-3">
                        <i class="bi bi-box-arrow-in-right"></i> Sign In
                    </a>
                </div>

                <!-- Mini Stats Strip -->
                <div class="row g-2 pt-2">
                    <div class="col-4">
                        <div class="hero-stat-chip">
                            <div class="stat-val text-primary">16+</div>
                            <div class="stat-lbl">NCR Hubs</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="hero-stat-chip">
                            <div class="stat-val text-warning">3</div>
                            <div class="stat-lbl">Ride Types</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="hero-stat-chip">
                            <div class="stat-val text-success">Live</div>
                            <div class="stat-lbl">GPS Tracking</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Interactive Coverage Map Preview -->
            <div class="col-lg-6">
                <div class="hero-preview-shell">
                    <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                        <div>
                            <h6 class="brand-font text-dark mb-0">
                                <i class="bi bi-broadcast text-primary me-1"></i> Live NCR Coverage Network
                            </h6>
                            <small class="text-muted">Hover any pin to explore routes &amp; coordinates</small>
                        </div>
                        <button type="button" id="homeHeroThemeBtn" class="map-theme-toggle">
                            <i class="bi bi-moon-stars"></i> Night
                        </button>
                    </div>

                    <div class="map-canvas-container" style="height: 310px;">
                        <div class="map-hud-top">
                            <span class="map-hud-chip light">
                                <i class="bi bi-signpost-2-fill text-primary"></i> Sample: IGI Airport &rarr; Noida IT Park
                            </span>
                            <span class="map-hud-chip">
                                <i class="bi bi-geo-alt-fill text-warning"></i> 16 Hubs
                            </span>
                        </div>
                        <canvas id="homePreviewMap"></canvas>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 px-1 small">
                        <span class="text-muted"><i class="bi bi-shield-check text-success me-1"></i>Multi-driver broadcast &bull; OTP verification &bull; Auto fare calc</span>
                        <a href="index.php?controller=auth&action=register" class="fw-bold text-primary text-decoration-none">
                            Explore Map <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 2. Why SmartCab Features -->
<section class="home-section bg-white">
    <div class="container">
        <div class="text-center mb-5 reveal-on-scroll">
            <span class="section-eyebrow">Why SmartCab?</span>
            <h2 class="section-title">Everything You Need for a Smarter Ride</h2>
            <p class="text-muted mb-0">Built for fast bookings, transparent pricing, and real-time visibility for both riders and drivers.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3 reveal-on-scroll">
                <div class="feature-tile">
                    <div class="feature-icon-box bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>
                    <h5 class="brand-font text-dark mb-2">Instant Booking</h5>
                    <p class="text-muted small mb-0">Pick from 16 NCR hubs right on the map, add stops in between, and request a ride in seconds.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal-on-scroll">
                <div class="feature-tile">
                    <div class="feature-icon-box bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <h5 class="brand-font text-dark mb-2">Live GPS Tracker</h5>
                    <p class="text-muted small mb-0">Smoothly animated cab movement with ETA, remaining distance, speed, and Day/Night map mode.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal-on-scroll">
                <div class="feature-tile">
                    <div class="feature-icon-box bg-success bg-opacity-10 text-success">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <h5 class="brand-font text-dark mb-2">Transparent Fares</h5>
                    <p class="text-muted small mb-0">Upfront base fare, per-km breakdown, and stop charges with UPI, Card, and Cash simulation.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal-on-scroll">
                <div class="feature-tile">
                    <div class="feature-icon-box bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <h5 class="brand-font text-dark mb-2">OTP Verified Safety</h5>
                    <p class="text-muted small mb-0">Approved drivers only, 4-digit ride start OTP, and real-time in-app notifications for every step.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Fleet / Ride Options -->
<section class="home-section muted">
    <div class="container">
        <div class="text-center mb-5 reveal-on-scroll">
            <span class="section-eyebrow">Choose Your Ride</span>
            <h2 class="section-title">Options for Every Budget &amp; Trip</h2>
            <p class="text-muted mb-0">Pick the vehicle that matches your comfort, speed, and budget.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4 reveal-on-scroll">
                <div class="fleet-card popular d-flex flex-column">
                    <span class="badge bg-primary rounded-pill position-absolute top-0 end-0 m-3 px-3">Most Popular</span>
                    <div class="feature-icon-box bg-primary bg-opacity-10 text-primary mb-3">
                        <i class="bi bi-car-front-fill"></i>
                    </div>
                    <h4 class="brand-font text-dark mb-1">Smart Car</h4>
                    <p class="text-muted small mb-3 flex-grow-1">Comfortable AC sedans ideal for airport trips, office commutes, and group rides with stops.</p>
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto">
                        <span class="small text-muted fw-medium">4 Seats &bull; AC</span>
                        <a href="index.php?controller=auth&action=register" class="btn btn-primary-custom btn-sm px-3">
                            Book Car <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 reveal-on-scroll">
                <div class="fleet-card d-flex flex-column">
                    <div class="feature-icon-box bg-success bg-opacity-10 text-success mb-3">
                        <i class="bi bi-ev-front-fill"></i>
                    </div>
                    <h4 class="brand-font text-dark mb-1">Smart Auto</h4>
                    <p class="text-muted small mb-3 flex-grow-1">Budget-friendly everyday rides perfect for metro connections, markets, and college trips.</p>
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto">
                        <span class="small text-muted fw-medium">3 Seats &bull; Value</span>
                        <a href="index.php?controller=auth&action=register" class="btn btn-accent-custom btn-sm px-3">
                            Book Auto <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 reveal-on-scroll">
                <div class="fleet-card d-flex flex-column">
                    <div class="feature-icon-box bg-warning bg-opacity-10 text-warning mb-3">
                        <i class="bi bi-bicycle"></i>
                    </div>
                    <h4 class="brand-font text-dark mb-1">Smart Bike</h4>
                    <p class="text-muted small mb-3 flex-grow-1">Fast solo rides that zip through peak city traffic at the lowest per-kilometer cost.</p>
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto">
                        <span class="small text-muted fw-medium">1 Seat &bull; Express</span>
                        <a href="index.php?controller=auth&action=register" class="btn btn-ghost-custom btn-sm px-3">
                            Book Bike <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. How It Works -->
<section class="home-section bg-white">
    <div class="container">
        <div class="text-center mb-5 reveal-on-scroll">
            <span class="section-eyebrow">How It Works</span>
            <h2 class="section-title">Book &amp; Track in 3 Simple Steps</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4 reveal-on-scroll">
                <div class="step-card">
                    <div class="step-num-circle">01</div>
                    <h5 class="brand-font text-dark mb-2">Pick Your Locations</h5>
                    <p class="text-muted small mb-0">Select Pickup and Drop-off from the dropdown or click directly on any pin on the interactive Coverage Map.</p>
                </div>
            </div>
            <div class="col-md-4 reveal-on-scroll">
                <div class="step-card">
                    <div class="step-num-circle">02</div>
                    <h5 class="brand-font text-dark mb-2">Choose Cab &amp; Stops</h5>
                    <p class="text-muted small mb-0">Compare Car, Auto, and Bike fares. Add up to 3 intermediate stops for quick errands or picking up friends.</p>
                </div>
            </div>
            <div class="col-md-4 reveal-on-scroll">
                <div class="step-card">
                    <div class="step-num-circle">03</div>
                    <h5 class="brand-font text-dark mb-2">Verify OTP &amp; Track Live</h5>
                    <p class="text-muted small mb-0">Share your 4-digit OTP with the driver, watch your cab glide live on the map with ETA, and pay seamlessly.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. Popular Delhi NCR Routes (Matches Coverage Map) -->
<section class="home-section muted">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 reveal-on-scroll">
            <div>
                <span class="section-eyebrow">Popular Routes</span>
                <h2 class="section-title mb-0">Top Delhi NCR Corridors</h2>
            </div>
            <a href="index.php?controller=auth&action=register" class="btn btn-ghost-custom">
                View All 16 Hubs <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-3">
            <div class="col-sm-6 col-lg-3 reveal-on-scroll">
                <a href="index.php?controller=auth&action=register" class="route-card">
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill mb-2">Airport Express</span>
                    <h6 class="brand-font text-dark mb-1">IGI Airport &rarr; Connaught Place</h6>
                    <div class="text-muted small">~15.2 km &bull; Fast AC Sedan</div>
                </a>
            </div>
            <div class="col-sm-6 col-lg-3 reveal-on-scroll">
                <a href="index.php?controller=auth&action=register" class="route-card">
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill mb-2">Tech Corridor</span>
                    <h6 class="brand-font text-dark mb-1">Connaught Place &rarr; Noida IT Park</h6>
                    <div class="text-muted small">~22.1 km &bull; Direct Highway</div>
                </a>
            </div>
            <div class="col-sm-6 col-lg-3 reveal-on-scroll">
                <a href="index.php?controller=auth&action=register" class="route-card">
                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill mb-2">Corporate Hub</span>
                    <h6 class="brand-font text-dark mb-1">AIIMS &rarr; Cyber City Gurgaon</h6>
                    <div class="text-muted small">~15.6 km &bull; Office Commute</div>
                </a>
            </div>
            <div class="col-sm-6 col-lg-3 reveal-on-scroll">
                <a href="index.php?controller=auth&action=register" class="route-card">
                    <span class="badge bg-info bg-opacity-10 text-info rounded-pill mb-2">Campus Route</span>
                    <h6 class="brand-font text-dark mb-1">Delhi University &rarr; Hauz Khas</h6>
                    <div class="text-muted small">~15.4 km &bull; Student Fav</div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 6. Promo Offer Banner -->
<section class="py-5 bg-white">
    <div class="container reveal-on-scroll">
        <div class="cta-dark-banner d-flex flex-wrap align-items-center justify-content-between gap-4">
            <div style="max-width: 600px;">
                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold mb-3">
                    <i class="bi bi-gift-fill me-1"></i> LIMITED TIME OFFER
                </span>
                <h2 class="brand-font fw-bold mb-2">Get 20% OFF on Your First Ride</h2>
                <p class="text-white-50 mb-3">
                    Sign up today and use promo code below to unlock instant savings on your first booking across Delhi NCR.
                </p>
                <button type="button" class="promo-code-btn" id="copyPromoBtn" data-code="FIRST20" title="Click to copy code">
                    <i class="bi bi-clipboard"></i> <span id="promoCodeLabel">FIRST20</span>
                </button>
            </div>
            <div>
                <a href="index.php?controller=auth&action=register" class="btn btn-accent-custom btn-lg px-4 py-3">
                    Claim Offer <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 7. Customer Reviews -->
<section class="home-section bg-white pt-4">
    <div class="container">
        <div class="text-center mb-5 reveal-on-scroll">
            <span class="section-eyebrow">Customer Reviews</span>
            <h2 class="section-title">What Our Riders Say</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4 reveal-on-scroll">
                <div class="review-card">
                    <div class="text-warning mb-2 fs-6">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                    <p class="text-muted flex-grow-1 mb-4" style="line-height: 1.7;">
                        “The live coverage map is super easy to use. I just clicked my pickup and drop pins, added a friend pickup stop, and tracked the cab in real time.”
                    </p>
                    <div class="d-flex align-items-center gap-3">
                        <div class="review-avatar" style="background: linear-gradient(135deg,#2563eb,#1d4ed8);">RP</div>
                        <div>
                            <strong class="text-dark d-block">Rahul Patel</strong>
                            <small class="text-muted">Connaught Place, Delhi</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 reveal-on-scroll">
                <div class="review-card">
                    <div class="text-warning mb-2 fs-6">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                    <p class="text-muted flex-grow-1 mb-4" style="line-height: 1.7;">
                        “Transparent fare breakdown with zero surprises. Having the live ETA, night map toggle, and OTP verification makes every trip feel safe.”
                    </p>
                    <div class="d-flex align-items-center gap-3">
                        <div class="review-avatar" style="background: linear-gradient(135deg,#10b981,#059669);">PS</div>
                        <div>
                            <strong class="text-dark d-block">Priya Shah</strong>
                            <small class="text-muted">Noida Sector 62</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 reveal-on-scroll">
                <div class="review-card">
                    <div class="text-warning mb-2 fs-6">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                    </div>
                    <p class="text-muted flex-grow-1 mb-4" style="line-height: 1.7;">
                        “As a driver partner, the navigation banner, speed simulation controls, and instant earnings tracking make managing rides effortless.”
                    </p>
                    <div class="d-flex align-items-center gap-3">
                        <div class="review-avatar" style="background: linear-gradient(135deg,#f59e0b,#d97706);">VJ</div>
                        <div>
                            <strong class="text-dark d-block">Vivek Joshi</strong>
                            <small class="text-muted">Gurugram Cyber City</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8. Driver Partner CTA -->
<section class="home-section" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #fff;">
    <div class="container reveal-on-scroll">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold mb-3">DRIVER PARTNER</span>
                <h2 class="brand-font display-6 fw-bold mb-2">Drive With SmartCab &amp; Earn More</h2>
                <p class="text-white-50 mb-3 fs-6" style="max-width: 620px;">
                    Go online anytime, accept broadcast ride requests with full route &amp; stop details, and track your net wallet earnings in real time.
                </p>
                <div class="d-flex flex-wrap gap-3 small">
                    <span><i class="bi bi-check-circle-fill text-warning me-1"></i> 85% Driver Earnings</span>
                    <span><i class="bi bi-check-circle-fill text-warning me-1"></i> Flexible Hours</span>
                    <span><i class="bi bi-check-circle-fill text-warning me-1"></i> Live Navigation HUD</span>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="index.php?controller=auth&action=driverRegister" class="btn btn-accent-custom btn-lg px-4 py-3">
                    <i class="bi bi-car-front-fill"></i> Become a Driver <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 9. FAQ Section -->
<section class="home-section muted">
    <div class="container">
        <div class="text-center mb-5 reveal-on-scroll">
            <span class="section-eyebrow">FAQ</span>
            <h2 class="section-title">Frequently Asked Questions</h2>
        </div>

        <div class="mx-auto reveal-on-scroll" style="max-width: 820px;">
            <details class="faq-item" open>
                <summary>
                    <span>How can I book a cab?</span>
                    <i class="bi bi-chevron-down faq-chevron"></i>
                </summary>
                <div class="faq-body">
                    Register or sign in, pick your Pickup and Drop-off landmarks from the dropdown or directly click pins on the interactive Coverage Map, optionally add up to 3 stops, calculate your fare, and tap Request Cab.
                </div>
            </details>

            <details class="faq-item">
                <summary>
                    <span>Can I track where my ride is live after booking?</span>
                    <i class="bi bi-chevron-down faq-chevron"></i>
                </summary>
                <div class="faq-body">
                    Yes! After booking, the Live Journey Tracker shows a smooth moving cab icon, step-by-step progress bar, live ETA, remaining distance, speed, GPS coordinates, and Day/Night map mode.
                </div>
            </details>

            <details class="faq-item">
                <summary>
                    <span>Can I add a stop or friend pickup during the ride?</span>
                    <i class="bi bi-chevron-down faq-chevron"></i>
                </summary>
                <div class="faq-body">
                    Yes, you can add up to 3 stops while booking or mid-ride from the Live Tracking screen. The route, driver notification, and fare update automatically.
                </div>
            </details>

            <details class="faq-item">
                <summary>
                    <span>How is the fare calculated?</span>
                    <i class="bi bi-chevron-down faq-chevron"></i>
                </summary>
                <div class="faq-body">
                    Fare is calculated using the vehicle's base fare, total route distance multiplied by the per-km rate configured by the admin, plus any flat stop fees.
                </div>
            </details>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    // 1. Live Interactive Coverage Map preview inside Hero
    let heroDark = false;
    if (document.getElementById('homePreviewMap') && window.SmartCabCoverageMap) {
        const heroMap = new window.SmartCabCoverageMap('homePreviewMap', {
            height: 310,
            onPinClick: () => {
                window.location.href = 'index.php?controller=auth&action=register';
            }
        });
        heroMap.setSelection('Airport', 'IT Park', [{ location: 'Metro Station' }]);

        $('#homeHeroThemeBtn').on('click', function() {
            heroDark = !heroDark;
            heroMap.setDarkMode(heroDark);
            $(this).toggleClass('dark-on', heroDark)
                .html(heroDark ? '<i class="bi bi-sun"></i> Light' : '<i class="bi bi-moon-stars"></i> Night');
        });
    }

    // 2. Copy Promo Code button
    $('#copyPromoBtn').on('click', function() {
        const code = $(this).data('code');
        const label = $('#promoCodeLabel');
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(code).catch(() => {});
        }
        label.text('COPIED: ' + code);
        if (window.showToast) {
            window.showToast('Promo Copied', `Use code ${code} while booking your first ride.`, 'success');
        }
        setTimeout(() => label.text(code), 2200);
    });

    // 3. Smooth Scroll Reveal Observer
    const revealEls = document.querySelectorAll('.reveal-on-scroll');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        revealEls.forEach(el => observer.observe(el));
    } else {
        revealEls.forEach(el => el.classList.add('revealed'));
    }
});
</script>
