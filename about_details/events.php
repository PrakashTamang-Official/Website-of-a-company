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
    <title>Events - AI-Solutions</title>
    <?php include '../includes/header.php'; ?>
</head>
<body>
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Events Calendar</h2>
        <p class="text-center mb-6 sm:mb-8 text-gray-600 text-sm sm:text-base">Join us at upcoming events and webinars.</p>
        <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg">
            <ul class="list-disc pl-6 text-gray-600 text-sm sm:text-base">
                <?php
                $result = $conn->query("SELECT * FROM events ORDER BY date ASC");
                if ($result === false) {
                    echo '<p class="text-red-600 text-center">Error: Could not retrieve events data. Please check the database connection or table. Error: ' . $conn->error . '</p>';
                } elseif ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<li><a href="event_detail.php?id=' . $row['id'] . '" class="text-blue-600 hover:underline">' . htmlspecialchars($row['title']) . ' - ' . htmlspecialchars($row['date']) . '</a>: ' . nl2br(htmlspecialchars($row['description'])) . '</li>';
                    }
                } else {
                    echo '<p class="text-gray-600 text-center">No events available at the moment.</p>';
                }
                ?>
            </ul>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>
</html>