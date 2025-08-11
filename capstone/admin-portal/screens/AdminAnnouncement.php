<?php
// filepath: /admin-portal/admin-portal/screens/AdminAnnouncement.php
include '../components/AdminHeader.php';
include '../components/AdminNavigation.php';

// Assuming a function to fetch announcements from a database
function fetchAnnouncements() {
    // Placeholder for fetching announcements
    return [
        ['title' => 'Youth Program Launch', 'date' => '2023-10-01', 'content' => 'Join us for the launch of our new youth program!'],
        ['title' => 'Community Clean-Up Day', 'date' => '2023-10-15', 'content' => 'Participate in our community clean-up day and make a difference!'],
    ];
}

$announcements = fetchAnnouncements();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Announcements</title>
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
        <h2 class="main-header">Announcements</h2>
        <div class="announcement-list">
            <?php foreach ($announcements as $announcement): ?>
                <div class="announcement-item">
                    <h3><?php echo $announcement['title']; ?></h3>
                    <p><strong>Date:</strong> <?php echo $announcement['date']; ?></p>
                    <p><?php echo $announcement['content']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="announcement-form">
            <h3>Add New Announcement</h3>
            <form action="add_announcement.php" method="POST">
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="mb-3">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" class="form-control" id="date" name="date" required>
                </div>
                <div class="mb-3">
                    <label for="content" class="form-label">Content</label>
                    <textarea class="form-control" id="content" name="content" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Add Announcement</button>
            </form>
        </div>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>