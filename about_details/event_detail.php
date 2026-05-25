<?php
require_once '../config/database.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Get the ID from the URL, with validation
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die('Invalid event ID.');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Detail - AI-Solutions</title>
    <?php include '../includes/header.php'; ?>
</head>
<body>
    <div class="container mx-auto px-4 py-8">
        <a href="events.php" class="text-blue-600 hover:underline mb-4 inline-block">Back to Events</a>
        <?php
        // Prepare and execute the query
        $stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result === false) {
            echo '<p class="text-red-600 text-center">Error: Could not retrieve event data. Please check the database. Error: ' . $conn->error . '</p>';
        } elseif ($result->num_rows == 0) {
            echo '<p class="text-gray-600 text-center">Event not found.</p>';
        } else {
            $row = $result->fetch_assoc();
            echo '<h2 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-6 text-gray-800">' . htmlspecialchars($row['title']) . '</h2>';
            echo '<p class="text-gray-600 text-sm sm:text-base"><strong>Date:</strong> ' . htmlspecialchars($row['date']) . '</p>';
            echo '<p class="text-gray-600 text-sm sm:text-base">' . nl2br(htmlspecialchars($row['description'])) . '</p>';
        }
        $stmt->close();
        ?>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>
</html>