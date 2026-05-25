<?php
require_once '../config/database.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resources - AI-Solutions</title>
    <?php include '../includes/header.php'; ?>
</head>
<body>
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Resources</h2>
        <p class="text-center mb-6 sm:mb-8 text-gray-600 text-sm sm:text-base">Download our whitepapers and guides.</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            <?php
            $result = $conn->query("SELECT * FROM resources");
            if ($result === false) {
                echo '<p class="text-red-600 text-center">Error: Could not retrieve resources data. Please check the database connection or table. Error: ' . $conn->error . '</p>';
            } elseif ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition">';
                    echo '<h3 class="text-lg sm:text-xl font-semibold mb-4"><a href="resource_detail.php?id=' . $row['id'] . '" class="text-blue-600 hover:underline">' . htmlspecialchars($row['title']) . '</a></h3>';
                    echo '<p class="text-gray-600 text-sm sm:text-base">' . nl2br(htmlspecialchars($row['description'])) . '</p>';
                    if ($row['file_url']) {
                        echo '<a href="' . htmlspecialchars($row['file_url']) . '" class="text-blue-600 hover:underline mt-2 inline-block">Download</a>';
                    }
                    echo '</div>';
                }
            } else {
                echo '<p class="text-gray-600 text-center">No resources available at the moment.</p>';
            }
            ?>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>
</html>