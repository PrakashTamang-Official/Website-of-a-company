<?php
// This is the full updated code for feedback.php (similar updates as about.php for consistency)
require_once '../config/database.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_feedback'])) {
    $quote = $conn->real_escape_string($_POST['quote']);
    $name = $conn->real_escape_string($_POST['name']);
    $company = $conn->real_escape_string($_POST['company']);
    $rating = intval($_POST['rating']);

    if ($rating >= 0 && $rating <= 5) {
        $stmt = $conn->prepare("INSERT INTO feedback_pending (quote, name, company, rating) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $quote, $name, $company, $rating);
        if ($stmt->execute()) {
            $_SESSION['feedback_success'] = "Thank you! Your feedback is awaiting approval.";
        } else {
            $_SESSION['feedback_error'] = "Error submitting feedback. Please try again.";
        }
        $stmt->close();
    } else {
        $_SESSION['feedback_error'] = "Rating must be between 0 and 5.";
    }
    header("Location: feedback.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - AI-Solutions</title>
    <?php include '../includes/header.php'; ?>
    <style>
        .slideshow {
            width: 100%;
            overflow: hidden;
            position: relative;
        }
        .slide {
            display: none;
            text-align: center;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .slide.active {
            display: block;
        }
        .rating {
            color: #f4a261;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Customer Feedback</h2>

        <!-- Feedback Form -->
        <div class="bg-white p-6 rounded-lg shadow-lg mb-8">
            <h3 class="text-lg sm:text-xl font-semibold mb-4">Leave Your Feedback</h3>
            <form method="POST" action="feedback.php" class="space-y-4">
                <textarea name="quote" required placeholder="Your comment..." class="w-full p-2 border rounded" rows="4"></textarea>
                <input type="text" name="name" required placeholder="Your name" class="w-full p-2 border rounded">
                <input type="text" name="company" required placeholder="Your company" class="w-full p-2 border rounded">
                <select name="rating" required class="w-full p-2 border rounded">
                    <option value="">Select Rating (0-5)</option>
                    <?php for ($i = 0; $i <= 5; $i++) echo "<option value='$i'>$i</option>"; ?>
                </select>
                <button type="submit" name="submit_feedback" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Submit Feedback</button>
            </form>
        </div>

<?php
// Display popup if session message exists
if (isset($_SESSION['feedback_success'])) {
    echo '<script>alert("' . addslashes($_SESSION['feedback_success']) . '");</script>';
    unset($_SESSION['feedback_success']);
}
if (isset($_SESSION['feedback_error'])) {
    echo '<script>alert("' . addslashes($_SESSION['feedback_error']) . '");</script>';
    unset($_SESSION['feedback_error']);
}
?>

        <!-- Feedback Slideshow -->
        <div class="slideshow">
            <?php
            $result = $conn->query("SELECT * FROM feedback WHERE approved = 1");
            if ($result === false) {
                echo '<p class="text-red-600 text-center">Error: Could not retrieve feedback data. Please check the database. Error: ' . $conn->error . '</p>';
            } elseif ($result->num_rows > 0) {
                $index = 0;
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="slide' . ($index === 0 ? ' active' : '') . '">';
                    echo '<p class="italic text-gray-600">"'. htmlspecialchars($row['quote']) . '"</p>';
                    echo '<p class="mt-2 font-semibold text-gray-800">' . htmlspecialchars($row['name']) . ', ' . htmlspecialchars($row['company']) . '</p>';
                    echo '<p class="rating">' . str_repeat('★', $row['rating']) . str_repeat('☆', 5 - $row['rating']) . '</p>';
                    echo '</div>';
                    $index++;
                }
            } else {
                echo '<p class="text-gray-600 text-center">No approved feedback available at the moment.</p>';
            }
            ?>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script>
        let slideIndex = 0;
        const slides = document.getElementsByClassName("slide");
        function showSlides() {
            for (let i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
            }
            slideIndex++;
            if (slideIndex > slides.length) { slideIndex = 1; }
            slides[slideIndex - 1].style.display = "block";
            setTimeout(showSlides, 5000); // Change slide every 5 seconds
        }
        showSlides();
    </script>
</body>
</html>