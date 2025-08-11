<?php
$sk_name = "SK Name";
$sk_position = "SK Position";
$profile_img = "https://via.placeholder.com/80";
$current = isset($_GET['page']) ? $_GET['page'] : 'sk_portal.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SK Portal Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #0022AC;
            --secondary: #ffc107;
            --accent: #ff5722;
            --dark: #212529;
            --light: #f8f9fa;
            --sidebar-width: 260px;
            --sidebar-dark: #181f3a;
            --sidebar-light: #fff;
            --sidebar-collapsed-width: 56px;
            --sidebar-icon-size: 0.85rem;
            --sidebar-accent: #2563eb;
            --sidebar-hover: #f1f5f9;
            --sidebar-active-bg: #e0e7ff;
            --sidebar-active-border: #2563eb;
        }

        body {
            background: linear-gradient(120deg, var(--light) 0%, #e3eafc 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', 'Arial', sans-serif;
        }

        .admin-sidebar-container {
            display: flex;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 200;
        }

        .sidebar-darkbar {
            background: var(--sidebar-dark);
            width: var(--sidebar-collapsed-width);
            min-width: var(--sidebar-collapsed-width);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 0.7rem 0 0.7rem 0;
            gap: 0.7rem;
            height: 100vh;
            box-shadow: 2px 0 16px rgba(52, 58, 64, 0.04);
        }

        .sidebar-darkbar .sidebar-logo {
            color: #fff;
            font-size: 0.85rem;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 1.2rem;
            text-align: center;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .sidebar-darkbar .sidebar-icon-btn {
            background: none;
            border: none;
            color: #fff;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: var(--sidebar-icon-size);
            margin-bottom: 0.3rem;
            transition: background 0.18s;
            cursor: pointer;
        }

        .sidebar-darkbar .sidebar-icon-btn.active,
        .sidebar-darkbar .sidebar-icon-btn:hover {
            background: var(--sidebar-accent);
            color: #fff;
        }

        .sidebar-lightbar {
            background: var(--sidebar-light);
            color: #222;
            width: var(--sidebar-width);
            min-width: 0;
            max-width: var(--sidebar-width);
            height: 100vh;
            overflow-y: auto;
            border-right: 1px solid #e5e7eb;
            box-shadow: 2px 0 16px rgba(52, 58, 64, 0.04);
            padding: 0.7rem 0.7rem 0.7rem 0.7rem;
            font-size: 0.75rem;
            transition: width 0.25s cubic-bezier(.4, 0, .2, 1), min-width 0.25s cubic-bezier(.4, 0, .2, 1), padding 0.25s;
            position: relative;
        }

        .sidebar-lightbar.collapsed {
            width: 0;
            min-width: 0;
            overflow: hidden;
            padding: 0;
            border-right: none;
        }

        .sidebar-lightbar .sidebar-title {
            font-size: 0.95rem;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 1rem;
            color: #181f3a;
            text-align: left;
            white-space: nowrap;
            font-family: 'Segoe UI', Arial, sans-serif;
            padding-left: 0.1rem;
            transition: opacity 0.2s;
        }

        .sidebar-lightbar.collapsed .sidebar-title,
        .sidebar-lightbar.collapsed .nav-section-title,
        .sidebar-lightbar.collapsed .nav-link span:not(:first-child) {
            opacity: 0;
            width: 0;
            pointer-events: none;
            transition: opacity 0.2s, width 0.2s;
        }

        .nav-section-title {
            color: #9ca3af;
            font-size: 0.58rem;
            margin-top: 0.7rem;
            margin-bottom: 0.2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            white-space: nowrap;
            padding-left: 0.1rem;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        #sidebarNav .nav-link {
            color: #374151;
            background: transparent;
            border-radius: 6px;
            padding: 0.28rem 0.3rem;
            margin-bottom: 2px;
            transition: background 0.15s, color 0.15s;
            font-weight: 500;
            display: flex;
            gap: 0.3rem;
            align-items: flex-start;
            min-height: 22px;
            white-space: nowrap;
            overflow: hidden;
        }

        #sidebarNav .nav-link i {
            width: 16px;
            height: 16px;
            background-color: #e0e7ff;
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            font-size: 0.85rem;
            transition: background 0.3s, color 0.3s;
            flex-shrink: 0;
        }

        #sidebarNav .nav-link.active,
        #sidebarNav .nav-link:focus {
            background: var(--sidebar-active-bg);
            color: var(--sidebar-accent);
            font-weight: 700;
            box-shadow: inset 2px 0 0 var(--sidebar-active-border);
        }

        #sidebarNav .nav-link.active i {
            background-color: #c7d2fe;
            color: #1e3a8a;
        }

        #sidebarNav .nav-link:hover {
            background: var(--sidebar-hover);
            color: var(--sidebar-accent);
        }

        #sidebarNav .nav-link.text-danger {
            color: #dc2626 !important;
        }

        #sidebarNav .nav-link.text-danger:hover {
            background: #fee2e2;
            color: #b91c1c !important;
        }

        #sidebarNav .fw-semibold {
            font-weight: 600;
        }

        #sidebarNav .small.text-secondary {
            color: #6b7280 !important;
            font-size: 0.6rem;
        }

        .sidebar-toggle-btn {
            background: #e0e7ff;
            border: none;
            border-radius: 8px;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.7rem auto;
            cursor: pointer;
            transition: background 0.2s;
            font-size: 0.85rem;
        }

        .sidebar-toggle-btn:hover {
            background: #c7d2fe;
        }

        .profile-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 10px;
            border: 3px solid var(--secondary);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.10);
        }

        .profile-section {
            background: rgba(255, 255, 255, 0.07);
            border-radius: 12px;
            padding: 1rem 0.5rem 0.7rem 0.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            text-align: center;
        }

        .profile-section h6 {
            font-size: 0.9rem;
            font-weight: 700;
            color: #fff;
            margin: 0.3rem 0 0.1rem 0;
        }

        .profile-section p {
            font-size: 0.75rem;
            color: var(--secondary);
            margin: 0;
        }

        ::-webkit-scrollbar {
            width: 3px;
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #e5e7eb;
            border-radius: 4px;
        }

        .main-content {
            margin-left: calc(var(--sidebar-collapsed-width) + var(--sidebar-width));
            padding: 2.5rem 2rem 2rem 2rem;
            min-height: 100vh;
            transition: margin-left 0.25s cubic-bezier(.4, 0, .2, 1);
        }

        .main-content.sidebar-collapsed {
            margin-left: var(--sidebar-collapsed-width);
        }

        .main-header {
            font-weight: 800;
            letter-spacing: 1.2px;
            margin-bottom: 0.7rem;
            color: var(--primary);
            font-size: 2.1rem;
        }

        .lead {
            color: var(--dark);
            font-size: 1.15rem;
        }

        .dashboard-cards .card {
            border: none;
            border-radius: 18px;
            transition: transform 0.18s, box-shadow 0.18s;
            box-shadow: 0 2px 16px rgba(52, 58, 64, 0.09);
            background: #fff;
            position: relative;
            overflow: hidden;
        }

        .dashboard-cards .card:hover {
            transform: translateY(-6px) scale(1.035);
            box-shadow: 0 8px 32px rgba(52, 58, 64, 0.16);
        }

        .dashboard-cards .card-title {
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.7rem;
        }

        .dashboard-cards .icon-bg {
            position: absolute;
            top: -18px;
            right: -18px;
            font-size: 3.5rem;
            color: var(--secondary);
            opacity: 0.13;
            z-index: 0;
        }

        .dashboard-cards .btn {
            position: relative;
            z-index: 1;
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: var(--accent);
            border-color: var(--accent);
        }

        .btn-success {
            background-color: var(--secondary);
            border-color: var(--secondary);
            color: var(--primary);
        }

        .btn-success:hover,
        .btn-success:focus {
            background-color: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }

        .btn-info {
            background-color: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }

        .btn-info:hover,
        .btn-info:focus {
            background-color: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar-container {
                position: static;
                width: 100vw;
                max-width: 100vw;
                height: auto;
            }

            .sidebar-darkbar {
                height: 32px;
                flex-direction: row;
                width: 100vw;
                min-width: 0;
                padding: 0.2rem 0;
                gap: 0.2rem;
            }

            .sidebar-lightbar {
                position: absolute;
                left: 0;
                top: 32px;
                z-index: 300;
                height: calc(100vh - 32px);
            }

            .main-content {
                margin-left: 0;
                padding: 1.5rem 0.5rem;
            }
        }

        @media (max-width: 767.98px) {
            .main-header {
                font-size: 1.3rem;
            }
        }
    </style>
</head>

<body>
    <div class="admin-sidebar-container" id="adminSidebarContainer">
        <!-- Dark Icon Bar -->
        <div class="sidebar-darkbar">
            <div class="sidebar-logo">SK</div>
            <button class="sidebar-icon-btn" id="sidebarToggleBtn" title="Toggle sidebar">
                <i class="bi bi-list"></i>
            </button>
            <a href="?page=sk_portal.php" class="sidebar-icon-btn<?php if ($current == 'sk_portal.php')
                echo ' active'; ?>" title="Dashboard">
                <i class="bi bi-house-door-fill"></i>
            </a>
            <a href="?page=sk_profile.php" class="sidebar-icon-btn<?php if ($current == 'sk_profile.php')
                echo ' active'; ?>" title="Profile">
                <i class="bi bi-person-circle"></i>
            </a>
            <a href="?page=sk_announcements.php" class="sidebar-icon-btn<?php if ($current == 'sk_announcements.php')
                echo ' active'; ?>" title="Announcements">
                <i class="bi bi-megaphone-fill"></i>
            </a>
            <a href="?page=sk_projects.php" class="sidebar-icon-btn<?php if ($current == 'sk_projects.php')
                echo ' active'; ?>" title="Projects">
                <i class="bi bi-kanban-fill"></i>
            </a>
            <a href="logout.php" class="sidebar-icon-btn text-danger" title="Logout">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
        <!-- Light Sidebar -->
        <div class="sidebar-lightbar" id="sidebarLightbar">
            <div class="sidebar-title">SK Portal</div>

            <!-- Profile Section -->
            <div class="profile-section">
                <img src="<?php echo $profile_img; ?>" class="profile-img" alt="Profile">
                <h6><?php echo htmlspecialchars($sk_name); ?></h6>
                <p><?php echo htmlspecialchars($sk_position); ?></p>
            </div>

            <ul class="nav flex-column gap-2 w-100" id="sidebarNav">
                <li class="nav-section-title">Dashboard</li>
                <li class="nav-item mb-1">
                    <a class="nav-link<?php if ($current == 'sk_portal.php')
                        echo ' active'; ?>" href="?page=sk_portal.php">
                        <i class="bi bi-house-door-fill"></i>
                        <span><span class="fw-semibold">Dashboard</span></span>
                    </a>
                </li>
                <li class="nav-section-title">Personal</li>
                <li class="nav-item mb-1">
                    <a class="nav-link<?php if ($current == 'sk_profile.php')
                        echo ' active'; ?>" href="?page=sk_profile.php">
                        <i class="bi bi-person-circle"></i>
                        <span>
                            <span class="fw-semibold">Profile</span>
                        </span>
                    </a>
                </li>
                <li class="nav-item mb-1">
                    <a class="nav-link<?php if ($current == 'sk_settings.php')
                        echo ' active'; ?>" href="?page=sk_settings.php">
                        <i class="bi bi-gear-fill"></i>
                        <span>
                            <span class="fw-semibold">Settings</span>
                        </span>
                    </a>
                </li>
                <li class="nav-section-title">Communication</li>
                <li class="nav-item mb-1">
                    <a class="nav-link<?php if ($current == 'sk_announcements.php')
                        echo ' active'; ?>" href="?page=sk_announcements.php">
                        <i class="bi bi-megaphone-fill"></i>
                        <span>
                            <span class="fw-semibold">Announcements</span>
                        </span>
                    </a>
                </li>
                <li class="nav-item mb-1">
                    <a class="nav-link<?php if ($current == 'sk_messages.php')
                        echo ' active'; ?>" href="?page=sk_messages.php">
                        <i class="bi bi-chat-dots-fill"></i>
                        <span>
                            <span class="fw-semibold">Messages</span>
                        </span>
                    </a>
                </li>
                <li class="nav-section-title">Projects & Events</li>
                <li class="nav-item mb-1">
                    <a class="nav-link<?php if ($current == 'sk_projects.php')
                        echo ' active'; ?>" href="?page=sk_projects.php">
                        <i class="bi bi-kanban-fill"></i>
                        <span>
                            <span class="fw-semibold">Projects</span>
                        </span>
                    </a>
                </li>
                <li class="nav-item mb-1">
                    <a class="nav-link<?php if ($current == 'sk_events.php')
                        echo ' active'; ?>" href="?page=sk_events.php">
                        <i class="bi bi-calendar-event-fill"></i>
                        <span>
                            <span class="fw-semibold">Events</span>
                        </span>
                    </a>
                </li>
                <li class="nav-item mb-1">
                    <a class="nav-link<?php if ($current == 'sk_reports.php')
                        echo ' active'; ?>" href="?page=sk_reports.php">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>
                            <span class="fw-semibold">Reports</span>
                        </span>
                    </a>
                </li>
                <li class="nav-section-title">Community</li>
                <li class="nav-item mb-1">
                    <a class="nav-link<?php if ($current == 'sk_residents.php')
                        echo ' active'; ?>" href="?page=sk_residents.php">
                        <i class="bi bi-people-fill"></i>
                        <span>
                            <span class="fw-semibold">Residents</span>
                        </span>
                    </a>
                </li>
                <li class="nav-item mb-1">
                    <a class="nav-link<?php if ($current == 'sk_services.php')
                        echo ' active'; ?>" href="?page=sk_services.php">
                        <i class="bi bi-hand-index-thumb"></i>
                        <span>
                            <span class="fw-semibold">Services</span>
                        </span>
                    </a>
                </li>
                <li class="nav-item mt-4">
                    <a class="nav-link text-danger" href="logout.php">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="main-content" id="mainContent">
        <h2 class="main-header">Welcome to the SK Portal!</h2>
        <p class="lead mb-4">Manage your profile, view announcements, and access SK services.</p>
        <div class="row g-4 dashboard-cards">
            <div class="col-md-4">
                <div class="card shadow-sm h-100 position-relative">
                    <i class="bi bi-person-circle icon-bg"></i>
                    <div class="card-body">
                        <h5 class="card-title">Profile</h5>
                        <p class="card-text">View and update your SK profile information.</p>
                        <a href="?page=sk_profile.php" class="btn btn-primary">Go to Profile</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm h-100 position-relative">
                    <i class="bi bi-megaphone-fill icon-bg"></i>
                    <div class="card-body">
                        <h5 class="card-title">Announcements</h5>
                        <p class="card-text">Stay updated with the latest SK announcements.</p>
                        <a href="?page=sk_announcements.php" class="btn btn-success">View Announcements</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm h-100 position-relative">
                    <i class="bi bi-kanban-fill icon-bg"></i>
                    <div class="card-body">
                        <h5 class="card-title">Projects</h5>
                        <p class="card-text">Manage and track SK projects and initiatives.</p>
                        <a href="?page=sk_projects.php" class="btn btn-info">View Projects</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Add more dashboard widgets as needed -->
    </div>

    <script>
        const sidebarLightbar = document.getElementById('sidebarLightbar');
        const toggleBtn = document.getElementById('sidebarToggleBtn');
        const mainContent = document.getElementById('mainContent');
        let sidebarCollapsed = false;

        toggleBtn.onclick = function () {
            sidebarCollapsed = !sidebarCollapsed;
            sidebarLightbar.classList.toggle('collapsed', sidebarCollapsed);
            mainContent.classList.toggle('sidebar-collapsed', sidebarCollapsed);
        };
    </script>
</body>

</html>