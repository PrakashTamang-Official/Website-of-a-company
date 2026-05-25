<?php
require_once '../config/database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Case Studies - AI-Solutions</title>
    <?php include '../includes/header.php'; ?>
</head>
<body>
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Case Studies</h2>
        <p class="text-center mb-6 sm:mb-8 text-gray-600 text-sm sm:text-base">Explore how we've helped industries innovate with AI-driven solutions.</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            <?php
            $result = $conn->query("SELECT * FROM case_studies");
            while ($row = $result->fetch_assoc()) {
                echo '<div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition">';
                echo '<h3 class="text-lg sm:text-xl font-semibold mb-4"><a href="case_study_detail.php?id=' . $row['id'] . '" class="text-blue-600 hover:underline">' . htmlspecialchars($row['title']) . '</a></h3>';
                echo '<p class="text-gray-600 text-sm sm:text-base">' . nl2br(htmlspecialchars(substr($row['content'], 0, 200))) . '...</p>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>
</html>