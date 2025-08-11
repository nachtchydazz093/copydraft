<?php
// filepath: /admin-portal/admin-portal/screens/SKTerm.php
include '../components/AdminHeader.php';
include '../components/AdminNavigation.php';

// Check if the user is logged in and has the right permissions
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

// Handle form submission for creating, activating, or archiving SK terms
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Process the form data here
    // Example: Create, activate, or archive SK term based on the submitted data
}

// Fetch existing SK terms from the database
// Example: $skTerms = fetchSKTermsFromDatabase();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SK Terms Management</title>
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
        <h2 class="main-header">SK Terms Management</h2>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="termName" class="form-label">Term Name</label>
                <input type="text" class="form-control" id="termName" name="termName" required>
            </div>
            <div class="mb-3">
                <label for="termDuration" class="form-label">Duration (in months)</label>
                <input type="number" class="form-control" id="termDuration" name="termDuration" required>
            </div>
            <button type="submit" class="btn btn-primary">Create/Activate Term</button>
        </form>

        <h3 class="mt-4">Existing SK Terms</h3>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Term Name</th>
                    <th scope="col">Duration</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Example: Loop through $skTerms and display them
                // foreach ($skTerms as $term) {
                //     echo "<tr>
                //             <td>{$term['name']}</td>
                //             <td>{$term['duration']}</td>
                //             <td>{$term['status']}</td>
                //             <td>
                //                 <a href='edit.php?id={$term['id']}' class='btn btn-warning'>Edit</a>
                //                 <a href='archive.php?id={$term['id']}' class='btn btn-danger'>Archive</a>
                //             </td>
                //           </tr>";
                // }
                ?>
            </tbody>
        </table>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>