<?php
// index.php
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Youth Governance System</title>
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css"
    />
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <link rel="stylesheet" href="../css/index.css" />
    <link rel="stylesheet" href="../css/nav.css" />
</head>
<body>
   <!-- Setting Layer -->
    <div class="setting-layer py-1 px-3 d-flex justify-content-between align-items-center border-bottom small"
         style="background-color: #0022AC; color: #fff;">
        <div>
            <a href="#" class="text-decoration-none" style="color: #fff;">
                <i class="fas fa-cog me-1"></i>Settings
            </a>
        </div>
        <div>
            <a href="#" class="me-3 text-decoration-none" style="color: #fff;">
                <i class="fas fa-phone-alt me-1"></i>Contact
            </a>
            <a href="#" class="text-decoration-none" style="color: #fff;">
                <i class="fas fa-question-circle me-1"></i>Help
            </a>
        </div>
    </div>

    <!-- Important Notice Layer -->
    <div class="important-notice-layer bg-warning py-1 border-bottom">
        <div class="container position-relative">
            <span class="fw-bold me-2"><i class="fas fa-bullhorn"></i> News:</span>
            <div class="news-ticker d-inline-block w-75" style="overflow:hidden;vertical-align:middle;">
                <div class="ticker-text" style="white-space:nowrap;display:inline-block;animation: ticker 15s linear infinite alternate;">
                    Welcome to the Local Youth Development Office! | Upcoming: Youth Leadership Summit 2024 | Stay tuned for more updates and announcements!
                </div>
            </div>
        </div>
    </div>
    <!-- Removed the <style>...</style> block containing @keyframes ticker -->

    <!-- Header Layer -->
    <div class="header-layer py-3 bg-white border-bottom">
        <div class="container d-flex flex-wrap align-items-center justify-content-between">
            <!-- Left: LYDO Logo and Office Name -->
            <div class="d-flex align-items-center gap-3">
                <img src="../img/temp-lydo.png" alt="LYDO Logo" style="height:56px;width:auto;">
                <div class="text-left">
                    <div class="fw-bold fs-4 mb-0">Local Youth Development Office</div>
                    <div class="text-muted small">Municipality of San Jose, Batangas</div>
                </div>
            </div>
            <!-- Right: Search bar and SK Logo -->
            <div class="d-flex align-items-center gap-3">
                <form class="d-none d-md-block">
                    <input type="text" class="form-control" placeholder="Search..." style="width:200px;">
                </form>
                <img src="../img/sk.png" alt="SK Logo" style="height:48px;width:auto;">
            </div>
        </div>
    </div>

    <!-- Navigation Bar Layer -->
    <nav class="navbar navbar-expand-lg sticky-top" style="background-color: #0022AC; font-family: 'Segoe UI', 'Arial', sans-serif; color: #fff;" aria-label="Primary navigation">
        <div class="container">
            <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 text-center" style="list-style: none; padding-left: 0;">
                    <li class="nav-item">
                        <a class="nav-link fw-bold text-white px-3" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white px-3" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white px-3" href="lydo-council.php">LYDO Council</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white px-3" href="sk-official.php">SK Officials</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white px-3" href="programs.php">Project, Programs and Activities</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white px-3" href="kk-profiling.php">KK Profiling Survey</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-lg-4 text-center" style="list-style: none; padding-left: 0;">
                    <li class="nav-item me-2 mb-2 mb-lg-0">
                        <a class="btn custom-auth-btn rounded-pill px-4 fw-semibold w-100" href="sign-in.php">Sign In</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn custom-auth-btn rounded-pill px-4 fw-semibold w-100" href="sign-up.php">Sign Up</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="council-hero text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Empowering the Youth for a Better Tomorrow</h1>
            <p class="lead mb-5">
                Join our movement to foster youth leadership and active community participation.
            </p>
            <a href="#mission-vision" class="btn btn-light btn-lg">Get Started</a>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section
        id="mission-vision"
        class="py-5"
        style="background-color: #f8f9fa"
        aria-label="Mission and Vision"
    >
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-6 text-center">
                    <h2 class="fw-bold mb-4" style="color: var(--primary)">Mission & Vision</h2>
                    <div class="section-divider mx-auto"></div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Mission -->
                <div class="col-lg-6">
                    <div class="card mission-vision-card h-100">
                        <div class="card-body p-4 p-lg-5">
                            <div class="d-flex align-items-center mb-4">
                                <div class="icon-circle">
                                    <i class="fas fa-bullseye fa-2x check-icon"></i>
                                </div>
                                <h3 class="fw-bold mb-0">Mission</h3>
                            </div>
                            <p class="lead mb-4">
                                To ignite youth involvement in public and civic affairs that ought
                                to inculcate patriotism, nationalism, and other desirable values in
                                the youth. Empowering them to play a vital role in their own
                                development as well as in our community.
                            </p>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle me-2 check-icon"></i> Foster meaningful
                                    youth engagement in governance
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle me-2 check-icon"></i> Develop future
                                    leaders through mentorship and programs
                                </li>
                                <li>
                                    <i class="fas fa-check-circle me-2 check-icon"></i> Create sustainable
                                    solutions for community challenges
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Vision -->
                <div class="col-lg-6">
                    <div class="card mission-vision-card h-100">
                        <div class="card-body p-4 p-lg-5">
                            <div class="d-flex align-items-center mb-4">
                                <div class="icon-circle">
                                    <i class="fas fa-eye fa-2x check-icon"></i>
                                </div>
                                <h3 class="fw-bold mb-0">Vision</h3>
                            </div>
                            <p class="lead mb-4">
                                To establish adequate, effective, responsive, and enabling mechanisms
                                and support systems that will empower the youth and ensure their
                                meaningful participation in governance.
                            </p>
                            <div class="vision-goals">
                                <h5 class="fw-bold mb-3">By 2030, we envision:</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <i class="fas fa-arrow-right me-2 arrow-icon"></i> 100% youth
                                        participation in community planning
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-arrow-right me-2 arrow-icon"></i> Youth-led
                                        initiatives in all barangays
                                    </li>
                                    <li>
                                        <i class="fas fa-arrow-right me-2 arrow-icon"></i> Recognition as
                                        a model for youth governance in the Philippines
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mandate Section -->
    <section
        class="py-5"
        style="background-color: #f8f9fa"
        aria-label="Mandate"
    >
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-6 text-center">
                    <h2 class="fw-bold mb-4" style="color: var(--primary)">Mandate</h2>
                    <div class="section-divider mx-auto"></div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card mission-vision-card h-100">
                        <div class="card-body p-4 p-lg-5">
                            <div class="d-flex align-items-center mb-4">
                                <div class="icon-circle">
                                    <i class="fas fa-gavel fa-2x check-icon"></i>
                                </div>
                                <h3 class="fw-bold mb-0">Our Mandate</h3>
                            </div>
                            <p class="lead mb-4">
                                Implement youth empowerment and development programs in accordance
                                with Republic Act No. 10742, as amended by Republic Act No. 11768.
                            </p>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle me-2 check-icon"></i> Coordinate youth
                                    development programs and activities
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle me-2 check-icon"></i> Protect and
                                    promote the rights of the youth
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle me-2 check-icon"></i> Facilitate youth
                                    leadership and civic engagement
                                </li>
                                <li>
                                    <i class="fas fa-check-circle me-2 check-icon"></i> Ensure alignment
                                    with national and local youth policies
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" aria-label="Features">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="fw-bold mb-3">How We Empower Youth</h2>
                    <p class="text-muted">
                        Discover the key pillars of our governance platform
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <!-- Feature 1 -->
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Community Building</h3>
                        <p>
                            Connect with like-minded youth leaders and participate in building
                            stronger communities through collaboration.
                        </p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h3>Innovation Hub</h3>
                        <p>
                            Share your ideas and transform them into impactful projects that
                            address local challenges and needs.
                        </p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3>Transparent Governance</h3>
                        <p>
                            Access real-time updates on youth programs, budget allocation, and
                            project implementation status.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section
        class="text-center py-5 bg-primary text-white"
        aria-label="Call to action"
    >
        <div class="container">
            <h2>Ready to Empower Yourself?</h2>
            <a href="#signup" class="btn btn-light btn-lg mt-3">Join Now</a>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <!-- Optional: Smooth scroll script -->
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener("click", function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute("href"));
                if (target) {
                    target.scrollIntoView({ behavior: "smooth" });
                }
            });
        });
    </script>
</body>
</html>
