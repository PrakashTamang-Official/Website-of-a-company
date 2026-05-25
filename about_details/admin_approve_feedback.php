<?php
require_once '../config/database.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Check if admin is logged in (basic auth placeholder)
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    die("Access denied. Admin login required.");
}

// Handle approval
if (isset($_GET['id']) && isset($_GET['action']) && $_GET['action'] == 'approve') {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM feedback_pending WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stmt_insert = $conn->prepare("INSERT INTO feedback (quote, name, company, rating, created_at) VALUES (?, ?, ?, ?, ?)");
        $stmt_insert->bind_param("sssii", $row['quote'], $row['name'], $row['company'], $row['rating'], strtotime($row['created_at']));
        $stmt_insert->execute();
        $stmt_insert->close();

        $stmt_delete = $conn->prepare("DELETE FROM feedback_pending WHERE id = ?");
        $stmt_delete->bind_param("i", $id);
        $stmt_delete->execute();
        $stmt_delete->close();

        $_SESSION['admin_message'] = "Feedback approved successfully.";
    } else {
        $_SESSION['admin_message'] = "Feedback not found.";
    }
    $stmt->close();
    header("Location: admin_approve_feedback.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Approve Feedback</title>
    <?php include '../includes/header.php'; ?>
</head>
<body>
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-2xl sm:text-3xl font-bold mb-6">Admin - Approve Feedback</h2>
        <?php
        if (isset($_SESSION['admin_message'])) {
            echo '<p class="text-green-600">' . $_SESSION['admin_message'] . '</p>';
            unset($_SESSION['admin_message']);
        }
        $result = $conn->query("SELECT * FROM feedback_pending");
        if ($result === false) {
            echo '<p class="text-red-600">Error: Could not retrieve pending feedback. Error: ' . $conn->error . '</p>';
        } elseif ($result->num_rows > 0) {
            echo '<ul class="list-disc pl-6">';
            while ($row = $result->fetch_assoc()) {
                echo '<li>';
                echo htmlspecialchars($row['name']) . ' - "' . htmlspecialchars($row['quote']) . '" (Rating: ' . $row['rating'] . ')';
                echo ' <a href="?id=' . $row['id'] . '&action=approve" class="text-blue-600 hover:underline">Approve</a>';
                echo '</li>';
            }
            echo '</ul>';
        } else {
            echo '<p class="text-gray-600">No pending feedback.</p>';
        }
        ?>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>
</html>