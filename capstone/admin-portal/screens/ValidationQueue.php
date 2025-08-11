<?php
// filepath: /admin-portal/admin-portal/screens/ValidationQueue.php
include '../components/AdminHeader.php';
include '../components/AdminNavigation.php';

// Fetch pending validations from the database (this is a placeholder, implement your actual data fetching logic)
$pendingValidations = [
    ['id' => 1, 'description' => 'Validation for SK Official A', 'status' => 'Pending'],
    ['id' => 2, 'description' => 'Validation for SK Official B', 'status' => 'Pending'],
    // Add more validations as needed
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validation Queue</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-header">
        <?php renderAdminHeader(); ?>
    </div>
    <div class="admin-navigation">
        <?php renderAdminNavigation(); ?>
    </div>
    <div class="main-content" id="mainContent">
        <h2 class="main-header">Validation Queue</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendingValidations as $validation): ?>
                    <tr>
                        <td><?php echo $validation['id']; ?></td>
                        <td><?php echo $validation['description']; ?></td>
                        <td><?php echo $validation['status']; ?></td>
                        <td>
                            <a href="approve.php?id=<?php echo $validation['id']; ?>" class="btn btn-success">Approve</a>
                            <a href="reject.php?id=<?php echo $validation['id']; ?>" class="btn btn-danger">Reject</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>