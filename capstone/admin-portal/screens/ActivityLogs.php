<?php
// filepath: /admin-portal/admin-portal/screens/ActivityLogs.php
include '../components/AdminHeader.php';
include '../components/AdminNavigation.php';

// Sample data for activity logs
$activityLogs = [
    ['timestamp' => '2023-10-01 10:00:00', 'action' => 'User logged in', 'user' => 'Admin'],
    ['timestamp' => '2023-10-01 10:05:00', 'action' => 'Updated profile', 'user' => 'Admin'],
    ['timestamp' => '2023-10-01 10:10:00', 'action' => 'Added new SK official', 'user' => 'Admin'],
    ['timestamp' => '2023-10-01 10:15:00', 'action' => 'Closed survey batch', 'user' => 'Admin'],
    ['timestamp' => '2023-10-01 10:20:00', 'action' => 'Validated survey response', 'user' => 'Admin'],
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../components/AdminHeader.php'; ?>
    <?php include '../components/AdminNavigation.php'; ?>

    <div class="main-content" id="mainContent">
        <h2 class="main-header">Activity Logs</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Action</th>
                    <th>User</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($activityLogs as $log): ?>
                    <tr>
                        <td><?php echo $log['timestamp']; ?></td>
                        <td><?php echo $log['action']; ?></td>
                        <td><?php echo $log['user']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>