<?php
require_once '../config/database.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Check if admin is logged in (assumed authentication logic)
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin.php?error=Please log in as admin");
    exit();
}

// Handle photo upload
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_photo'])) {
    $gallery_id = intval($_POST['gallery_id']);
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $max_size = 5 * 1024 * 1024; // 5MB
    $upload_dir = '../Uploads/';
    
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $file_name = $_FILES['photo']['name'];
        $file_tmp = $_FILES['photo']['tmp_name'];
        $file_type = $_FILES['photo']['type'];
        $file_size = $_FILES['photo']['size'];

        // Validate file
        if (!in_array($file_type, $allowed_types)) {
            $_SESSION['photo_error'] = "Invalid file type. Only JPEG, PNG, and GIF are allowed.";
        } elseif ($file_size > $max_size) {
            $_SESSION['photo_error'] = "File size exceeds 5MB limit.";
        } else {
            // Sanitize file name
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $sanitized_name = 'photo_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
            $file_path = $upload_dir . $sanitized_name;

            // Move file to Uploads directory
            if (move_uploaded_file($file_tmp, $file_path)) {
                // Insert into photos table
                $stmt = $conn->prepare("INSERT INTO photos (gallery_id, photo_url) VALUES (?, ?)");
                $photo_url = 'Uploads/' . $sanitized_name;
                $stmt->bind_param("is", $gallery_id, $photo_url);
                if ($stmt->execute()) {
                    $_SESSION['photo_success'] = "Photo uploaded successfully!";
                } else {
                    $_SESSION['photo_error'] = "Error saving photo to database.";
                    unlink($file_path); // Remove file if DB insert fails
                }
                $stmt->close();
            } else {
                $_SESSION['photo_error'] = "Error uploading file.";
            }
        }
    } else {
        $_SESSION['photo_error'] = "No file uploaded or an error occurred.";
    }
    header("Location: admin_add_photo.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Gallery Photo - AI-Solutions Admin</title>
    <link rel="shortcut icon" href="../images/LOGOO.png" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .message {
            display: none;
            padding: 1rem;
            border-radius: 0.375rem;
            margin-bottom: 1rem;
            text-align: center;
            font-size: 1rem;
        }
        .success-message {
            background-color: #4caf50;
            color: white;
        }
        .error-message {
            background-color: #ef4444;
            color: white;
        }
    </style>
</head>
<body class="flex flex-col min-h-screen bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Add Photo to Gallery</h2>
        <div class="max-w-lg mx-auto bg-white p-6 sm:p-8 rounded-lg shadow-lg">
            <?php
            if (isset($_SESSION['photo_success'])) {
                echo '<div class="message success-message">' . htmlspecialchars($_SESSION['photo_success']) . '</div>';
                unset($_SESSION['photo_success']);
            }
            if (isset($_SESSION['photo_error'])) {
                echo '<div class="message error-message">' . htmlspecialchars($_SESSION['photo_error']) . '</div>';
                unset($_SESSION['photo_error']);
            }
            ?>
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label class="block text-gray-700 font-medium text-sm sm:text-base">Select Gallery</label>
                    <select name="gallery_id" required class="w-full p-2 sm:p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Choose a gallery</option>
                        <?php
                        $result = $conn->query("SELECT id, title FROM galleries");
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='{$row['id']}'>" . htmlspecialchars($row['title']) . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 font-medium text-sm sm:text-base">Upload Photo</label>
                    <input type="file" name="photo" accept="image/jpeg,image/png,image/gif" required class="w-full p-2 sm:p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-sm text-gray-500 mt-2">Allowed formats: JPEG, PNG, GIF. Max size: 5MB.</p>
                </div>
                <button type="submit" name="submit_photo" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 sm:py-3 rounded hover:from-blue-700 hover:to-indigo-700 transition">Upload Photo</button>
            </form>
            <div class="text-center mt-4">
                <a href="admin.php" class="text-blue-600 hover:underline">Back to Admin Dashboard</a>
            </div>
        </div>
    </div>

    <script>
        // Show success/error messages on page load
        window.addEventListener('load', () => {
            const messages = document.querySelectorAll('.message');
            messages.forEach(message => {
                message.style.display = 'block';
                setTimeout(() => {
                    message.style.display = 'none';
                }, 5000);
            });
        });
    </script>
</body>
</html>
<?php
$conn->close();
?>