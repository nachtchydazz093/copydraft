<?php
$current = isset($_GET['page']) ? $_GET['page'] : 'sk_portal.php';
?>
<style>
:root {
    --sidebar-dark: #181f3a;
    --sidebar-light: #fff;
    --sidebar-width: 210px; /* Increased width */
    --sidebar-collapsed-width: 56px; /* Slightly wider collapsed */
    --sidebar-icon-size: 0.85rem;
    --sidebar-accent: #2563eb;
    --sidebar-hover: #f1f5f9;
    --sidebar-active-bg: #e0e7ff;
    --sidebar-active-border: #2563eb;
}
.admin-sidebar-container {
    display: flex;
    height: 100vh;
    position: fixed;
    left: 0; top: 0;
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
    box-shadow: 2px 0 16px rgba(52,58,64,0.04);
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
    box-shadow: 2px 0 16px rgba(52,58,64,0.04);
    padding: 0.7rem 0.7rem 0.7rem 0.7rem; /* More padding for text */
    font-size: 0.75rem;
    transition: width 0.25s cubic-bezier(.4,0,.2,1), min-width 0.25s cubic-bezier(.4,0,.2,1), padding 0.25s;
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
::-webkit-scrollbar {
    width: 3px;
    background: transparent;
}
::-webkit-scrollbar-thumb {
    background: #e5e7eb;
    border-radius: 4px;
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
}
</style>

<div class="admin-sidebar-container" id="adminSidebarContainer">
    <!-- Dark Icon Bar -->
    <div class="sidebar-darkbar">
        <div class="sidebar-logo">AP</div>
        <button class="sidebar-icon-btn" id="sidebarToggleBtn" title="Toggle sidebar">
            <i class="bi bi-list"></i>
        </button>
        <a href="?page=AdminDashboard.php" class="sidebar-icon-btn<?php if($current == 'AdminDashboard.php') echo ' active'; ?>" title="Dashboard">
            <i class="bi bi-bar-chart-fill"></i>
        </a>
        <a href="?page=StaffManagement.php" class="sidebar-icon-btn<?php if($current == 'StaffManagement.php') echo ' active'; ?>" title="LYDO Staff">
            <i class="bi bi-person-badge-fill"></i>
        </a>
        <a href="?page=SKManagement.php" class="sidebar-icon-btn<?php if($current == 'SKManagement.php') echo ' active'; ?>" title="SK Officials">
            <i class="bi bi-people-fill"></i>
        </a>
        <a href="?page=SKTerm.php" class="sidebar-icon-btn<?php if($current == 'SKTerm.php') echo ' active'; ?>" title="SK Terms">
            <i class="bi bi-calendar-event"></i>
        </a>
        <a href="?page=AdminAnnouncement.php" class="sidebar-icon-btn<?php if($current == 'AdminAnnouncement.php') echo ' active'; ?>" title="Announcements">
            <i class="bi bi-megaphone-fill"></i>
        </a>
        <a href="logout.php" class="sidebar-icon-btn text-danger" title="Logout">
            <i class="bi bi-box-arrow-right"></i>
        </a>
    </div>
    <!-- Light Sidebar -->
    <div class="sidebar-lightbar" id="sidebarLightbar">
        <div class="sidebar-title">Admin Portal</div>
        <ul class="nav flex-column gap-2 w-100" id="sidebarNav">
            <li class="nav-section-title">Dashboard</li>
            <li class="nav-item mb-1">
                <a class="nav-link<?php if($current == 'AdminDashboard.php') echo ' active'; ?>" href="?page=AdminDashboard.php">
                    <i class="bi bi-bar-chart-fill"></i>
                    <span><span class="fw-semibold">Dashboard</span></span>
                </a>
            </li>
            <li class="nav-section-title">User Management</li>
            <li class="nav-item mb-1">
                <a class="nav-link<?php if($current == 'StaffManagement.php') echo ' active'; ?>" href="?page=StaffManagement.php">
                    <i class="bi bi-person-badge-fill"></i>
                    <span>
                        <span class="fw-semibold">LYDO Staff</span>
                    </span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link<?php if($current == 'SKManagement.php') echo ' active'; ?>" href="?page=SKManagement.php">
                    <i class="bi bi-people-fill"></i>
                    <span>
                        <span class="fw-semibold">SK Officials</span>
                    </span>
                </a>
            </li>
            <li class="nav-section-title">SK Governance</li>
            <li class="nav-item mb-1">
                <a class="nav-link<?php if($current == 'SKTerm.php') echo ' active'; ?>" href="?page=SKTerm.php">
                    <i class="bi bi-calendar-event"></i>
                    <span>
                        <span class="fw-semibold">SK Terms</span>
                    </span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link<?php if($current == 'AssignOfficial.php') echo ' active'; ?>" href="?page=AssignOfficial.php">
                    <i class="bi bi-person-plus-fill"></i>
                    <span>
                        <span class="fw-semibold">Assign Officials</span>
                    </span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link<?php if($current == 'TermHistory.php') echo ' active'; ?>" href="?page=TermHistory.php">
                    <i class="bi bi-clock-history"></i>
                    <span>
                        <span class="fw-semibold">Term History</span>
                    </span>
                </a>
            </li>
            <li class="nav-section-title">KK Survey Management</li>
            <li class="nav-item mb-1">
                <a class="nav-link<?php if($current == 'VotersListUploads.php') echo ' active'; ?>" href="?page=VotersListUploads.php">
                    <i class="bi bi-upload"></i>
                    <span>
                        <span class="fw-semibold">Voter List Upload</span>
                    </span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link<?php if($current == 'SurveyBatches.php') echo ' active'; ?>" href="?page=SurveyBatches.php">
                    <i class="bi bi-list-check"></i>
                    <span>
                        <span class="fw-semibold">Survey Batches</span>
                    </span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link<?php if($current == 'SurveyResponses.php') echo ' active'; ?>" href="?page=SurveyResponses.php">
                    <i class="bi bi-clipboard-data"></i>
                    <span>
                        <span class="fw-semibold">Survey Responses</span>
                    </span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link<?php if($current == 'ValidationQueue.php') echo ' active'; ?>" href="?page=ValidationQueue.php">
                    <i class="bi bi-hourglass-split"></i>
                    <span>
                        <span class="fw-semibold">Validation Queue</span>
                    </span>
                </a>
            </li>
            <li class="nav-section-title">Recommendations</li>
            <li class="nav-item mb-1">
                <a class="nav-link<?php if($current == 'AdminBatchReports.php') echo ' active'; ?>" href="?page=AdminBatchReports.php">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>
                        <span class="fw-semibold">Batch Reports</span>
                    </span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link<?php if($current == 'TrendAnalysis.php') echo ' active'; ?>" href="?page=TrendAnalysis.php">
                    <i class="bi bi-graph-up"></i>
                    <span>
                        <span class="fw-semibold">Trend Analysis</span>
                    </span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link<?php if($current == 'AdminExportReports.php') echo ' active'; ?>" href="?page=AdminExportReports.php">
                    <i class="bi bi-download"></i>
                    <span>
                        <span class="fw-semibold">Export Reports</span>
                    </span>
                </a>
            </li>
            <li class="nav-section-title">Announcements</li>
            <li class="nav-item mb-1">
                <a class="nav-link<?php if($current == 'AdminAnnouncement.php') echo ' active'; ?>" href="?page=AdminAnnouncement.php">
                    <i class="bi bi-megaphone-fill"></i>
                    <span>
                        <span class="fw-semibold">Announcement</span>
                    </span>
                </a>
            </li>
            <li class="nav-section-title">Audit & Logs</li>
            <li class="nav-item mb-1">
                <a class="nav-link<?php if($current == 'ActivityLogs.php') echo ' active'; ?>" href="?page=ActivityLogs.php">
                    <i class="bi bi-journal-text"></i>
                    <span>
                        <span class="fw-semibold">Activity Logs</span>
                    </span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link<?php if($current == 'ValidationLogs.php') echo ' active'; ?>" href="?page=ValidationLogs.php">
                    <i class="bi bi-check2-square"></i>
                    <span>
                        <span class="fw-semibold">Validation Logs</span>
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
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script>
const sidebarLightbar = document.getElementById('sidebarLightbar');
const toggleBtn = document.getElementById('sidebarToggleBtn');
let sidebarCollapsed = false;
toggleBtn.onclick = function() {
    sidebarCollapsed = !sidebarCollapsed;
    sidebarLightbar.classList.toggle('collapsed', sidebarCollapsed);
};
</script>