<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>About - Youth Governance System</title>
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css"
    />
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <link rel="stylesheet" href="../css/about.css" />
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
    <section class="about-hero">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-4">
                About Our Youth Governance Initiative
            </h1>
            <p class="lead mb-5">
                Empowering the youth of San Jose, Batangas through inclusive
                participation and leadership development
            </p>
            <a href="#learn-more" class="btn btn-light btn-lg">Learn More</a>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-5" id="learn-more">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="fw-bold mb-3">Who We Are</h2>
                    <div class="section-divider mx-auto"></div>
                    <p class="lead">
                        LYDO (Local Youth Development Office) is the central coordinating
                        body for youth initiatives in San Jose, Batangas. We work in
                        partnership with the Sangguniang Kabataan (SK) to create meaningful
                        opportunities for youth participation in governance and community
                        development.
                    </p>
                </div>
            </div>

            <div class="row g-4 align-items-center mb-5">
                <div class="col-lg-6">
                    <h3 class="fw-bold mb-4">Our Commitment</h3>
                    <p>
                        The Youth Governance System of San Jose, Batangas is committed to
                        fostering an environment where young people can thrive as active
                        citizens and future leaders. We believe in the power of youth voices
                        and their potential to drive positive change in our community.
                    </p>
                    <p>Through our integrated approach to youth development, we aim to:</p>
                    <ul class="custom-list">
                        <li>
                            Provide platforms for meaningful youth participation in local
                            governance
                        </li>
                        <li>
                            Develop leadership skills among young people through mentorship
                            and training
                        </li>
                        <li>
                            Support youth-led initiatives that address community challenges
                        </li>
                        <li>
                            Ensure transparent and accountable management of youth
                            development resources
                        </li>
                        <li>
                            Create connections between youth groups across all barangays in
                            San Jose
                        </li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <img
                        src="../img/Pic.A.png"
                        alt="Youth meeting"
                        class="img-fluid rounded shadow"
                        loading="lazy"
                    />
                </div>
            </div>
        </div>
    </section>

    <!-- History Timeline -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="fw-bold mb-3">Our Journey</h2>
                    <div class="section-divider mx-auto"></div>
                    <p class="lead">
                        Since our establishment, we have continually evolved to better serve
                        the youth of San Jose, Batangas.
                    </p>
                </div>
            </div>

            <div class="timeline">
                <div class="timeline-container left">
                    <div class="timeline-content">
                        <h4>2019</h4>
                        <p>
                            Establishment of the Youth Governance Framework in San Jose,
                            Batangas with the creation of the Local Youth Development Office
                            (LYDO).
                        </p>
                    </div>
                </div>
                <div class="timeline-container right">
                    <div class="timeline-content">
                        <h4>2020</h4>
                        <p>
                            Launch of the first Youth Participatory Budgeting process, enabling
                            young people to directly influence allocation of resources for
                            youth programs.
                        </p>
                    </div>
                </div>
                <div class="timeline-container left">
                    <div class="timeline-content">
                        <h4>2021</h4>
                        <p>
                            Implementation of the Barangay Youth Council system across all 33
                            barangays of San Jose.
                        </p>
                    </div>
                </div>
                <div class="timeline-container right">
                    <div class="timeline-content">
                        <h4>2022</h4>
                        <p>
                            Development of the Youth Governance Digital Platform to enhance
                            transparency and youth engagement.
                        </p>
                    </div>
                </div>
                <div class="timeline-container left">
                    <div class="timeline-content">
                        <h4>2023</h4>
                        <p>
                            Recognition as one of the most youth-friendly municipalities in
                            CALABARZON Region.
                        </p>
                    </div>
                </div>
                <div class="timeline-container right">
                    <div class="timeline-content">
                        <h4>2024</h4>
                        <p>
                            Implementation of the comprehensive Youth Leadership Development
                            Program and expansion of youth governance initiatives.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="fw-bold mb-3">Meet Our Team</h2>
                    <div class="section-divider mx-auto"></div>
                    <p class="lead">The dedicated team behind our youth governance initiatives</p>
                </div>
            </div>

            <div class="row g-4 justify-content-center">
                <!-- Team Member 1 -->
                <div class="col-md-4 col-lg-3">
                    <div class="text-center">
                        <img
                            src="../img/SK2.png"
                            alt="Maria Santos, LYDO Head"
                            class="team-member-img mb-3"
                            loading="lazy"
                        />
                        <h4 class="fw-bold">Maria Santos</h4>
                        <p class="text-muted">LYDO Head</p>
                        <div class="social-icons">
                            <a href="#" class="text-secondary me-2"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="text-secondary me-2"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-secondary"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Team Member 2 -->
                <div class="col-md-4 col-lg-3">
                    <div class="text-center">
                        <img
                            src="../img/SK1.png"
                            alt="Juan Reyes, Program Coordinator"
                            class="team-member-img mb-3"
                            loading="lazy"
                        />
                        <h4 class="fw-bold">Juan Reyes</h4>
                        <p class="text-muted">Program Coordinator</p>
                        <div class="social-icons">
                            <a href="#" class="text-secondary me-2"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="text-secondary me-2"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-secondary"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Team Member 3 -->
                <div class="col-md-4 col-lg-3">
                    <div class="text-center">
                        <img
                            src="../img/SK6.png"
                            alt="Elena Gomez, Youth Engagement Officer"
                            class="team-member-img mb-3"
                            loading="lazy"
                        />
                        <h4 class="fw-bold">Elena Gomez</h4>
                        <p class="text-muted">Youth Engagement Officer</p>
                        <div class="social-icons">
                            <a href="#" class="text-secondary me-2"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="text-secondary me-2"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-secondary"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Team Member 4 -->
                <div class="col-md-4 col-lg-3">
                    <div class="text-center">
                        <img
                            src="../img/SK4.png"
                            alt="Carlos Lim, Digital Platform Manager"
                            class="team-member-img mb-3"
                            loading="lazy"
                        />
                        <h4 class="fw-bold">Carlos Lim</h4>
                        <p class="text-muted">Digital Platform Manager</p>
                        <div class="social-icons">
                            <a href="#" class="text-secondary me-2"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="text-secondary me-2"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-secondary"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="fw-bold mb-3">Get in Touch</h2>
                    <div class="section-divider mx-auto"></div>
                    <p class="lead mb-5">
                        We'd love to hear from you! Reach out to us with any questions or
                        suggestions.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-map-marker-alt fa-3x text-primary"></i>
                    </div>
                    <h4 class="fw-bold">Visit Us</h4>
                    <p>
                        Youth Development Office<br />
                        San Jose Municipal Hall<br />
                        San Jose, Batangas
                    </p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-phone fa-3x text-primary"></i>
                    </div>
                    <h4 class="fw-bold">Call Us</h4>
                    <p>+63 (43) 123 4567<br />Monday - Friday: 8am - 5pm</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-envelope fa-3x text-primary"></i>
                    </div>
                    <h4 class="fw-bold">Email Us</h4>
                    <p>lydo@sanjose.gov.ph<br />info@lydosanjose.ph</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p>© 2024 Youth Governance System - San Jose, Batangas</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="social-icons">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
