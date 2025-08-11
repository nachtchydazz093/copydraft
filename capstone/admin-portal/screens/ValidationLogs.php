<?php
// filepath: /admin-portal/admin-portal/screens/ValidationLogs.php
include '../components/AdminHeader.php';
include '../components/AdminNavigation.php';

// Fetch validation logs from the database (this is a placeholder, implement your own logic)
$validationLogs = [
    ['date' => '2023-10-01', 'admin' => 'Admin User', 'action' => 'Validated SK Official', 'details' => 'Validated John Doe for SK Term 2023'],
    ['date' => '2023-10-02', 'admin' => 'Admin User', 'action' => 'Rejected Application', 'details' => 'Rejected application for Jane Smith'],
    // Add more logs as needed
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validation Logs</title>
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
        <h2 class="main-header">Validation Logs</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Admin</th>
                    <th>Action</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($validationLogs as $log): ?>
                    <tr>
                        <td><?php echo $log['date']; ?></td>
                        <td><?php echo $log['admin']; ?></td>
                        <td><?php echo $log['action']; ?></td>
                        <td><?php echo $log['details']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>