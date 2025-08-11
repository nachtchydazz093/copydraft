<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sign Up - LYDO San Jose</title>
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css"
        rel="stylesheet"
    />
    <link rel="stylesheet" href="../css/sign-up.css" />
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

    <!-- Sign Up Form Layer -->
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-6 col-lg-4">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <img src="../img/temp-lydo.png" alt="LYDO Logo" style="height:40px;width:auto;" class="mb-2">
                            <h2 class="fw-bold mb-1" style="color:#0022AC;">Create Your Account</h2>
                            <p class="text-muted small">Join the Local Youth Development Office community</p>
                        </div>
                        <form action="sign-up.php" method="POST" id="signupForm" novalidate>
                            <div class="mb-3">
                                <label for="fullname" class="form-label fw-semibold">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control" id="fullname" name="fullname" required placeholder="Juan Dela Cruz" autofocus>
                                    <div class="invalid-feedback">Please enter your full name.</div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" required placeholder="you@email.com">
                                    <div class="invalid-feedback">Please enter a valid email address.</div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="username" class="form-label fw-semibold">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-user-circle"></i></span>
                                    <input type="text" class="form-control" id="username" name="username" required placeholder="Username">
                                    <div class="invalid-feedback">Please choose a username.</div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" id="password" name="password" minlength="6" required placeholder="Password">
                                    <div class="invalid-feedback">Password must be at least 6 characters.</div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label fw-semibold">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required placeholder="Confirm Password">
                                    <div class="invalid-feedback">Passwords do not match.</div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill fw-semibold" style="background-color:#0022AC;border:none;">
                                <i class="fas fa-user-plus me-2"></i>Sign Up
                            </button>
                        </form>
                        <div class="mt-4 text-center">
                            <span class="text-muted">Already have an account?</span>
                            <a href="sign-in.php" class="fw-semibold" style="color:#0022AC;">Sign In</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Sign Up Form Layer -->

    <!-- Font Awesome CDN for icons (if not already included) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

    <!-- Custom JS for form validation -->
    <script>
    // Bootstrap validation
    (function () {
        'use strict'
        var forms = document.querySelectorAll('#signupForm')
        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    // Password match check
                    var pwd = form.querySelector('#password');
                    var cpwd = form.querySelector('#confirm_password');
                    if (pwd.value !== cpwd.value) {
                        cpwd.setCustomValidity("Passwords do not match");
                    } else {
                        cpwd.setCustomValidity("");
                    }
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
    })()
    </script>
