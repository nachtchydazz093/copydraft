<?php
// filepath: /admin-portal/admin-portal/screens/SurveyBatches.php
include '../components/AdminHeader.php';
include '../components/AdminNavigation.php';

// Sample data for survey batches
$surveyBatches = [
    ['id' => 1, 'name' => 'Batch 1', 'status' => 'Open', 'created_at' => '2023-01-15'],
    ['id' => 2, 'name' => 'Batch 2', 'status' => 'Closed', 'created_at' => '2023-02-20'],
    ['id' => 3, 'name' => 'Batch 3', 'status' => 'Open', 'created_at' => '2023-03-10'],
];

$current = 'SurveyBatches';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey Batches</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php AdminHeader(); ?>
    <div class="admin-sidebar">
        <?php AdminNavigation(); ?>
    </div>
    <div class="main-content" id="mainContent">
        <h2 class="main-header">Survey Batches</h2>
        <div class="card-group">
            <?php foreach ($surveyBatches as $batch): ?>
                <div class="feature-card">
                    <h5><?php echo $batch['name']; ?></h5>
                    <p>Status: <?php echo $batch['status']; ?></p>
                    <p>Created At: <?php echo $batch['created_at']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>