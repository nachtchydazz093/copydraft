<?php
// filepath: /admin-portal/admin-portal/screens/AdminExportsReports.php
include '../components/AdminHeader.php';
include '../components/AdminNavigation.php';

// Assuming you have a function to fetch export reports
function fetchExportReports() {
    // Placeholder for fetching reports logic
    return [
        ['id' => 1, 'name' => 'Youth Participation Report', 'date' => '2023-10-01', 'download_link' => '#'],
        ['id' => 2, 'name' => 'Survey Results Report', 'date' => '2023-10-05', 'download_link' => '#'],
    ];
}

$reports = fetchExportReports();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Reports</title>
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
        <h2 class="main-header">Export Reports</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Report Name</th>
                    <th>Date Created</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $report): ?>
                    <tr>
                        <td><?php echo $report['id']; ?></td>
                        <td><?php echo $report['name']; ?></td>
                        <td><?php echo $report['date']; ?></td>
                        <td><a href="<?php echo $report['download_link']; ?>" class="btn btn-primary">Download</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>