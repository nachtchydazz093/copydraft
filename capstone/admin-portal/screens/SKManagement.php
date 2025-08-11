<?php
// filepath: /admin-portal/admin-portal/screens/SKManagement.php
include '../components/AdminHeader.php';
include '../components/AdminNavigation.php';

// Sample data for SK officials (this would typically come from a database)
$skOfficials = [
    ['name' => 'John Doe', 'barangay' => 'Barangay 1', 'status' => 'Active'],
    ['name' => 'Jane Smith', 'barangay' => 'Barangay 2', 'status' => 'Inactive'],
    ['name' => 'Alice Johnson', 'barangay' => 'Barangay 3', 'status' => 'Active'],
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SK Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-header">
        <?php include '../components/AdminHeader.php'; ?>
    </div>
    <div class="admin-navigation">
        <?php include '../components/AdminNavigation.php'; ?>
    </div>
    <div class="main-content" id="mainContent">
        <h2 class="main-header">SK Management</h2>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Barangay</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($skOfficials as $official): ?>
                        <tr>
                            <td><?php echo $official['name']; ?></td>
                            <td><?php echo $official['barangay']; ?></td>
                            <td><?php echo $official['status']; ?></td>
                            <td>
                                <a href="editOfficial.php?id=<?php echo $official['id']; ?>" class="btn btn-warning">Edit</a>
                                <a href="deleteOfficial.php?id=<?php echo $official['id']; ?>" class="btn btn-danger">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <a href="addOfficial.php" class="btn btn-primary">Add New Official</a>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>