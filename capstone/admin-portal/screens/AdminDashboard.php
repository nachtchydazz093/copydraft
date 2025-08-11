<?php
// filepath: /admin-portal/admin-portal/screens/AdminDashboard.php
include '../components/AdminHeader.php';
include '../components/AdminNavigation.php';

// Sample data for dashboard metrics
$totalYouthResponses = 1234;
$activeSKTerms = 12;
$pendingValidations = 8;
$recentActivities = [
    'SK Official added',
    'Batch closed',
    'Validation completed'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../components/AdminHeader.php'; ?>
    <div class="admin-sidebar">
        <?php include '../components/AdminNavigation.php'; ?>
    </div>
    <div class="main-content" id="mainContent">
        <div id="section-dashboard">
            <h2 class="main-header">Dashboard</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-people-fill"></i>
                        <span><b>Total Youth Responses</b><br><?php echo $totalYouthResponses; ?></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-bank2"></i>
                        <span><b>Active SK Terms</b><br><?php echo $activeSKTerms; ?></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span><b>Pending Validations</b><br><?php echo $pendingValidations; ?></span>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="feature-card">
                        <i class="bi bi-lightning-fill"></i>
                        <span><b>Recent Activity</b><br>
                            <ul class="mb-0 ps-3">
                                <?php foreach ($recentActivities as $activity): ?>
                                    <li><?php echo $activity; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>