<?php
// filepath: /admin-portal/admin-portal/screens/ProfileForm.php
include '../components/AdminHeader.php';
include '../components/AdminNavigation.php';

$current = 'AdminProfile'; // Set the current page for navigation highlighting

// Assuming you have a function to get the admin's profile data
$adminProfile = getAdminProfile(); // Fetch the admin profile data

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../components/AdminHeader.php'; ?>
    <div class="admin-sidebar">
        <?php include '../components/AdminNavigation.php'; ?>
    </div>
    <div class="main-content" id="mainContent">
        <h2 class="main-header">Edit Profile</h2>
        <form action="updateProfile.php" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($adminProfile['username']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($adminProfile['email']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Leave blank to keep current password">
            </div>
            <button type="submit" class="btn btn-primary">Update Profile</button>
        </form>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>