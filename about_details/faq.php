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
    <title>FAQ - AI-Solutions</title>
    <?php include '../includes/header.php'; ?>
</head>
<body>
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center mb-6 sm:mb-8 text-gray-800">FAQ</h2>
        <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg">
            <?php
            $result = $conn->query("SELECT * FROM faq");
            if ($result === false) {
                echo '<p class="text-red-600 text-center">Error: Could not retrieve FAQ data. Please check the database connection or table. Error: ' . $conn->error . '</p>';
            } elseif ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<h3 class="text-lg sm:text-xl font-semibold mb-4">' . htmlspecialchars($row['question']) . '</h3>';
                    echo '<p class="text-gray-600 text-sm sm:text-base">' . nl2br(htmlspecialchars($row['answer'])) . '</p>';
                }
            } else {
                echo '<p class="text-gray-600 text-center">No FAQs available at the moment.</p>';
            }
            ?>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>
</html>