<?php
// filepath: /admin-portal/admin-portal/screens/AdminBatchReports.php
include '../components/AdminHeader.php';
include '../components/AdminNavigation.php';

// Sample data for batch reports
$batchReports = [
    ['id' => 1, 'name' => 'Batch 1', 'date' => '2023-01-15', 'status' => 'Completed'],
    ['id' => 2, 'name' => 'Batch 2', 'date' => '2023-02-20', 'status' => 'In Progress'],
    ['id' => 3, 'name' => 'Batch 3', 'date' => '2023-03-10', 'status' => 'Pending'],
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Batch Reports - Admin Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-header">
        <?php include '../components/AdminHeader.php'; ?>
    </div>
    <div class="admin-navigation">
        <?php include '../components/AdminNavigation.php'; ?>
    </div>
    <div class="main-content">
        <h2 class="main-header">Batch Reports</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($batchReports as $report): ?>
                    <tr>
                        <td><?php echo $report['id']; ?></td>
                        <td><?php echo $report['name']; ?></td>
                        <td><?php echo $report['date']; ?></td>
                        <td><?php echo $report['status']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>