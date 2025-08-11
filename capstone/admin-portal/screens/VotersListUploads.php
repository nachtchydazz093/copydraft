<?php
// filepath: /admin-portal/admin-portal/screens/VotersListUploads.php
include '../components/AdminHeader.php';
include '../components/AdminNavigation.php';

// Check if the user is logged in and has the right permissions
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['voter_list'])) {
    $file = $_FILES['voter_list'];
    $upload_dir = '../uploads/';
    $upload_file = $upload_dir . basename($file['name']);

    // Check for errors
    if ($file['error'] === UPLOAD_ERR_OK) {
        // Move the uploaded file to the designated directory
        if (move_uploaded_file($file['tmp_name'], $upload_file)) {
            $message = "File uploaded successfully.";
        } else {
            $message = "File upload failed.";
        }
    } else {
        $message = "Error during file upload.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voters List Uploads</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../components/AdminHeader.php'; ?>
    <?php include '../components/AdminNavigation.php'; ?>

    <div class="main-content" id="mainContent">
        <h2 class="main-header">Voters List Uploads</h2>
        
        <?php if (isset($message)): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="voter_list" class="form-label">Upload Voter List</label>
                <input type="file" class="form-control" id="voter_list" name="voter_list" required>
            </div>
            <button type="submit" class="btn btn-primary">Upload</button>
        </form>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>