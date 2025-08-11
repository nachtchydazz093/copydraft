<?php
// filepath: /admin-portal/admin-portal/screens/SurveyResponses.php
include '../components/AdminHeader.php';
include '../components/AdminNavigation.php';

// Fetch survey responses from the database (this is a placeholder, implement actual data fetching)
$surveyResponses = [
    ['id' => 1, 'response' => 'Response 1', 'submitted_at' => '2023-10-01'],
    ['id' => 2, 'response' => 'Response 2', 'submitted_at' => '2023-10-02'],
    // Add more responses as needed
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey Responses</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-header">
        <?php renderAdminHeader(); ?>
    </div>
    <div class="admin-navigation">
        <?php renderAdminNavigation(); ?>
    </div>
    <div class="main-content">
        <h2 class="main-header">Survey Responses</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Response</th>
                    <th>Submitted At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($surveyResponses as $response): ?>
                    <tr>
                        <td><?php echo $response['id']; ?></td>
                        <td><?php echo $response['response']; ?></td>
                        <td><?php echo $response['submitted_at']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>