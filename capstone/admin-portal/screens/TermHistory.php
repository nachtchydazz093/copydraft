<?php
// filepath: /admin-portal/admin-portal/screens/TermHistory.php
include '../components/AdminHeader.php';
include '../components/AdminNavigation.php';

// Sample data for past SK terms and officials
$termHistory = [
    ['term' => '2021-2022', 'officials' => 'John Doe, Jane Smith'],
    ['term' => '2020-2021', 'officials' => 'Alice Johnson, Bob Brown'],
    ['term' => '2019-2020', 'officials' => 'Charlie White, Emily Davis'],
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Term History - Admin Portal</title>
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
        <h2 class="main-header">Term History</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Term</th>
                    <th>Officials</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($termHistory as $term): ?>
                    <tr>
                        <td><?php echo $term['term']; ?></td>
                        <td><?php echo $term['officials']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>