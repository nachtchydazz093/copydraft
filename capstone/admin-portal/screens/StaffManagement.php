<?php
// filepath: /admin-portal/admin-portal/screens/StaffManagement.php
include '../components/AdminHeader.php';
include '../components/AdminNavigation.php';

// Sample data for LYDO staff
$lydoStaff = [
    ['id' => 1, 'name' => 'John Doe', 'status' => 'Active'],
    ['id' => 2, 'name' => 'Jane Smith', 'status' => 'Inactive'],
    ['id' => 3, 'name' => 'Alice Johnson', 'status' => 'Active'],
];

$current = 'StaffManagement';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Management - Admin Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../components/AdminHeader.php'; ?>
    <?php include '../components/AdminNavigation.php'; ?>

    <div class="main-content" id="mainContent">
        <h2 class="main-header">Staff Management</h2>
        <div class="card-group">
            <div class="feature-card">
                <h5>Manage LYDO Staff Accounts</h5>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lydoStaff as $staff): ?>
                            <tr>
                                <td><?php echo $staff['id']; ?></td>
                                <td><?php echo $staff['name']; ?></td>
                                <td><?php echo $staff['status']; ?></td>
                                <td>
                                    <a href="editStaff.php?id=<?php echo $staff['id']; ?>" class="btn btn-primary">Edit</a>
                                    <a href="activateDeactivateStaff.php?id=<?php echo $staff['id']; ?>" class="btn btn-warning">
                                        <?php echo $staff['status'] === 'Active' ? 'Deactivate' : 'Activate'; ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <a href="addStaff.php" class="btn btn-success">Add New Staff</a>
            </div>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>