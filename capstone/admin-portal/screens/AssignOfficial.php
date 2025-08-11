<?php
// filepath: /admin-portal/admin-portal/screens/AssignOfficial.php
include '../components/AdminHeader.php';
include '../components/AdminNavigation.php';

// Assuming a function to fetch SK terms and officials
function fetchSKTerms() {
    // Placeholder for fetching SK terms from the database
    return [
        ['id' => 1, 'name' => 'Term 1'],
        ['id' => 2, 'name' => 'Term 2'],
    ];
}

function fetchOfficials() {
    // Placeholder for fetching officials from the database
    return [
        ['id' => 1, 'name' => 'Official A'],
        ['id' => 2, 'name' => 'Official B'],
    ];
}

$skTerms = fetchSKTerms();
$officials = fetchOfficials();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Officials</title>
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
        <h2 class="main-header">Assign Officials</h2>
        <form action="assign_official_action.php" method="POST">
            <div class="mb-3">
                <label for="skTerm" class="form-label">Select SK Term</label>
                <select id="skTerm" name="skTerm" class="form-select">
                    <?php foreach ($skTerms as $term): ?>
                        <option value="<?php echo $term['id']; ?>"><?php echo $term['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="official" class="form-label">Select Official</label>
                <select id="official" name="official" class="form-select">
                    <?php foreach ($officials as $official): ?>
                        <option value="<?php echo $official['id']; ?>"><?php echo $official['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Assign Official</button>
        </form>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>