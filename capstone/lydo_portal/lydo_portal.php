<?php
$lydo_name = "LYDO Staff Name";
$lydo_position = "LYDO Staff Position";
$profile_img = "https://via.placeholder.com/80";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LYDO Portal Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #0022AC;
            --secondary: #ffc107;
            --accent: #ff5722;
            --dark: #212529;
            --light: #f8f9fa;
            --sidebar-width: 260px;
            --sidebar-active: #2546c7;
            --sidebar-hover: #3c5edc;
        }
        body {
            background: linear-gradient(120deg, var(--light) 0%, #e3eafc 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', 'Arial', sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            background: var(--primary);
            color: #fff;
            width: var(--sidebar-width);
            position: fixed;
            left: 0;
            top: 0;
            z-index: 100;
            transition: width 0.2s;
            box-shadow: 2px 0 16px rgba(0,0,0,0.07);
        }
        .sidebar .sidebar-title {
            font-size: 2rem;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin-bottom: 2rem;
            color: var(--secondary);
            text-shadow: 1px 2px 8px rgba(0,0,0,0.08);
        }
        .sidebar .profile-section {
            background: rgba(255,255,255,0.07);
            border-radius: 16px;
            padding: 1.5rem 0.5rem 1rem 0.5rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .profile-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 10px;
            border: 4px solid var(--secondary);
            box-shadow: 0 4px 16px rgba(0,0,0,0.10);
        }
        .sidebar .profile-section h5 {
            font-size: 1.2rem;
            font-weight: 700;
        }
        .sidebar .profile-section p {
            font-size: 0.98rem;
            color: var(--secondary);
        }
        .sidebar .nav-section-title {
            font-size: 0.95rem;
            color: #b7c6f7;
            margin: 1.2rem 0 0.4rem 1.2rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .sidebar .nav-link {
            color: #fff;
            text-decoration: none;
            transition: background 0.2s, color 0.2s;
            padding: 0.75rem 1.2rem;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            font-size: 1.08rem;
            margin-bottom: 2px;
            font-weight: 500;
        }
        .sidebar .nav-link.active, .sidebar .nav-link:focus {
            background: var(--sidebar-active);
            color: #fff;
            font-weight: 700;
        }
        .sidebar .nav-link:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }
        .nav-link.text-danger {
            color: var(--accent) !important;
        }
        .nav-link.text-danger:hover {
            background: var(--accent);
            color: #fff !important;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2.5rem 2rem 2rem 2rem;
            min-height: 100vh;
            transition: margin-left 0.2s;
            background: #f4f6fb;
        }
        .main-header {
            font-weight: 800;
            letter-spacing: 1.2px;
            margin-bottom: 0.7rem;
            color: var(--primary);
            font-size: 2.1rem;
        }
        .section-buttons {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .section-btn {
            background: #fff;
            border: none;
            border-radius: 18px;
            box-shadow: 0 2px 8px rgba(52,58,64,0.09);
            padding: 0.7rem 1.5rem;
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--primary);
            transition: box-shadow 0.18s, background 0.18s;
            cursor: pointer;
        }
        .section-btn.active, .section-btn:hover {
            background: var(--secondary);
            color: var(--primary);
            box-shadow: 0 4px 16px rgba(52,58,64,0.13);
        }
        .dashboard-cards .card {
            border: none;
            border-radius: 18px;
            transition: transform 0.18s, box-shadow 0.18s;
            box-shadow: 0 2px 16px rgba(52,58,64,0.09);
            background: #fff;
            position: relative;
            overflow: hidden;
        }
        .dashboard-cards .card:hover {
            transform: translateY(-6px) scale(1.035);
            box-shadow: 0 8px 32px rgba(52,58,64,0.16);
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
        @media (max-width: 991.98px) {
            .sidebar {
                position: static;
                width: 100%;
                min-height: auto;
                margin-bottom: 2rem;
            }
            .main-content {
                margin-left: 0;
                padding: 1.5rem 0.5rem;
            }
        }
        @media (max-width: 767.98px) {
            .sidebar .sidebar-title {
                font-size: 1.3rem;
            }
            .sidebar .profile-section {
                padding: 1rem 0.2rem 0.7rem 0.2rem;
            }
            .main-header {
                font-size: 1.3rem;
            }
            .section-buttons {
                flex-direction: column;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>
<div class="sidebar d-flex flex-column align-items-center py-4 px-3">
    <div class="sidebar-title mb-3 text-center w-100">LYDO Portal</div>
    <div class="profile-section text-center w-100">
        <img src="<?php echo $profile_img; ?>" class="profile-img" alt="Profile">
        <h5 class="mt-2 mb-0"><?php echo htmlspecialchars($lydo_name); ?></h5>
        <p class="small mb-0"><?php echo htmlspecialchars($lydo_position); ?></p>
    </div>
    <div class="w-100">
        <ul class="nav flex-column gap-1 w-100" id="sidebarNavStaff">
            <li class="nav-item"><a class="nav-link active" href="#" data-section="staff-dashboard"><i class="bi bi-bar-chart-fill"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-section="staff-announcements"><i class="bi bi-megaphone-fill"></i> Announcements</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-section="sk-directory"><i class="bi bi-people-fill"></i> SK Directory</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-section="kk-insights"><i class="bi bi-clipboard-data-fill"></i> KK Survey Insights</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-section="staff-recommendations"><i class="bi bi-graph-up-arrow"></i> Recommendations</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-section="lydo-council"><i class="bi bi-person-badge-fill"></i> LYDO Council</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-section="website-content"><i class="bi bi-globe"></i> Website Content</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-section="staff-notifications"><i class="bi bi-bell-fill"></i> Notifications</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-section="staff-settings"><i class="bi bi-gear-fill"></i> Settings</a></li>
        </ul>
        <ul class="nav flex-column gap-1 w-100 mt-4">
            <li class="nav-item">
                <a class="nav-link text-danger" href="#"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </li>
        </ul>
    </div>
</div>
<div class="main-content" id="mainContent">
    <!-- LYDO Staff Dashboard -->
    <div id="section-staff-dashboard">
        <h2 class="main-header">LYDO Staff Dashboard</h2>
        <div class="row g-4 dashboard-cards">
            <div class="col-md-4">
                <div class="card shadow-sm h-100 position-relative">
                    <i class="bi bi-bar-chart-fill icon-bg"></i>
                    <div class="card-body">
                        <h5 class="card-title">Youth Participation</h5>
                        <p class="card-text">Overview of youth participation across barangays.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm h-100 position-relative">
                    <i class="bi bi-clock-history icon-bg"></i>
                    <div class="card-body">
                        <h5 class="card-title">Quick Stats</h5>
                        <p class="card-text">Active batches: <b>3</b><br>Pending validations: <b>5</b></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- LYDO Staff Announcements -->
    <div id="section-staff-announcements" style="display:none;">
        <h2 class="main-header">Announcements</h2>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Manage Programs</h5>
                <p class="card-text">Post, edit, and schedule youth development announcements.</p>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Event Calendar</h5>
                <p class="card-text">View upcoming programs and deadlines.</p>
            </div>
        </div>
    </div>
    <!-- SK Directory -->
    <div id="section-sk-directory" style="display:none;">
        <h2 class="main-header">SK Directory</h2>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">SK Officials List</h5>
                <p class="card-text">View current SK officials by barangay and term.</p>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Term Overview</h5>
                <p class="card-text">Read-only access to SK term timelines.</p>
            </div>
        </div>
    </div>
    <!-- KK Survey Insights -->
    <div id="section-kk-insights" style="display:none;">
        <h2 class="main-header">KK Survey Insights</h2>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Survey Batches</h5>
                <p class="card-text">View open/closed batches and participation summaries.</p>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Response Analytics</h5>
                <p class="card-text">Filter responses by barangay, age group, or batch.</p>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Validation Monitor</h5>
                <p class="card-text">Track manual validation progress (read-only).</p>
            </div>
        </div>
    </div>
    <!-- Staff Recommendations -->
    <div id="section-staff-recommendations" style="display:none;">
        <h2 class="main-header">Recommendations</h2>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">View Reports</h5>
                <p class="card-text">Access system-generated recommendations per barangay.</p>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Compare Trends</h5>
                <p class="card-text">Analyze needs and participation across batches.</p>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Download Reports</h5>
                <p class="card-text">Export data for planning or documentation.</p>
            </div>
        </div>
    </div>
    <!-- LYDO Council -->
    <div id="section-lydo-council" style="display:none;">
        <h2 class="main-header">LYDO Council</h2>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Council Directory</h5>
                <p class="card-text">Manage LYDO member profiles and roles.</p>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">About Page Content</h5>
                <p class="card-text">Edit public-facing description of LYDO office.</p>
            </div>
        </div>
    </div>
    <!-- Website Content -->
    <div id="section-website-content" style="display:none;">
        <h2 class="main-header">Website Content</h2>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Home Page Editor</h5>
                <p class="card-text">Update welcome message or featured content.</p>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">About Page</h5>
                <p class="card-text">Manage mission, vision, and office description.</p>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">SK List Page</h5>
                <p class="card-text">Sync SK officials list with public view.</p>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Programs Page</h5>
                <p class="card-text">Publish and archive youth program announcements.</p>
            </div>
        </div>
    </div>
    <!-- Staff Notifications -->
    <div id="section-staff-notifications" style="display:none;">
        <h2 class="main-header">Notifications</h2>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Alerts</h5>
                <p class="card-text">View alerts (e.g., low participation, new batch opened). Participation reminders per barangay.</p>
            </div>
        </div>
    </div>
    <!-- Staff Settings -->
    <div id="section-staff-settings" style="display:none;">
        <h2 class="main-header">Settings</h2>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Profile Settings</h5>
                <p class="card-text">Update password, contact info.</p>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Notification Preferences</h5>
                <p class="card-text">Enable/disable email alerts.</p>
            </div>
        </div>
    </div>
</div>
<script>
    // Sidebar navigation logic for LYDO Staff
    document.querySelectorAll('#sidebarNavStaff .nav-link').forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelectorAll('#sidebarNavStaff .nav-link').forEach(function(l) {
                l.classList.remove('active');
            });
            link.classList.add('active');
            var section = link.getAttribute('data-section');
            document.querySelectorAll('[id^="section-"]').forEach(function(sec) {
                sec.style.display = 'none';
            });
            document.getElementById('section-' + section).style.display = '';
        });
    });
</script>
</body>
</html>