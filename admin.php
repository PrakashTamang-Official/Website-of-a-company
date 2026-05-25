<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$login_error = handleAdminLogin($conn);
handleAdminActions($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI-Solutions Admin</title>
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
<body class="flex flex-col min-h-screen bg-gray-50 font-sans">
    <nav class="bg-blue-900 text-white p-4 sticky top-0 z-10">
        <div class="container mx-auto flex flex-col sm:flex-row justify-between items-center">
            <h1 class="text-xl sm:text-2xl font-bold mb-2 sm:mb-0">AI-Solutions Admin</h1>
            <a href="index.php" class="text-white hover:underline">Back to Home</a>
        </div>
    </nav>

    <main class="flex-grow py-8 sm:py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl sm:text-3xl font-bold text-center mb-6">Admin Area</h2>
            <?php if (!isset($_SESSION['admin_logged_in'])) { ?>
                <?php if (isset($login_error)) { ?>
                    <p class="text-red-600 text-center mb-4"><?php echo htmlspecialchars($login_error); ?></p>
                <?php } ?>
                <form method="POST" class="max-w-sm mx-auto bg-white p-6 rounded-lg shadow-lg">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium">Username</label>
                        <input type="text" name="username" required class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium">Password</label>
                        <input type="password" name="password" required class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <button type="submit" name="admin_login" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition">Login</button>
                    <p class="mt-4 text-center"><a href="forgot_password.php" class="text-blue-600 hover:underline">Forgot Password?</a></p>
                </form>
            <?php } else { ?>
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <div class="flex flex-wrap mb-6 border-b pb-4">
                        <a href="?manage=inquiries" class="mr-4 text-blue-600 hover:underline">Inquiries</a>
                        <a href="?manage=articles" class="mr-4 text-blue-600 hover:underline">Articles</a>
                        <a href="?manage=blog" class="mr-4 text-blue-600 hover:underline">Blog</a>
                        <a href="?manage=case_studies" class="mr-4 text-blue-600 hover:underline">Case Studies</a>
                        <a href="?manage=feedback" class="mr-4 text-blue-600 hover:underline">Feedback</a>
                        <a href="?manage=galleries" class="mr-4 text-blue-600 hover:underline">Galleries</a>
                        <a href="?manage=events" class="mr-4 text-blue-600 hover:underline">Events</a>
                        <a href="?manage=resources" class="mr-4 text-blue-600 hover:underline">Resources</a>
                        <a href="logout.php" class="text-red-600 hover:underline">Logout</a>
                    </div>
                    <?php
                    // Display success/error messages
                    if (isset($_SESSION['success_message'])) {
                        echo '<div class="message success-message">' . htmlspecialchars($_SESSION['success_message']) . '</div>';
                        unset($_SESSION['success_message']);
                    }
                    if (isset($_SESSION['error_message'])) {
                        echo '<div class="message error-message">' . htmlspecialchars($_SESSION['error_message']) . '</div>';
                        unset($_SESSION['error_message']);
                    }

                    $manage = $_GET['manage'] ?? 'inquiries';
                    if ($manage == 'inquiries') {
                        echo '<h3 class="text-lg sm:text-xl font-semibold mb-4">Customer Inquiries</h3>';
                        echo '<div class="overflow-x-auto"><table class="w-full border-collapse">';
                        echo '<thead><tr class="bg-gray-100"><th class="border p-2 text-left">Name</th><th class="border p-2 text-left">Email</th><th class="border p-2 text-left hidden sm:table-cell">Phone</th><th class="border p-2 text-left hidden md:table-cell">Company</th><th class="border p-2 text-left hidden md:table-cell">Country</th><th class="border p-2 text-left hidden lg:table-cell">Job Title</th><th class="border p-2 text-left hidden lg:table-cell">Job Details</th></tr></thead>';
                        echo '<tbody>';
                        $result = $conn->query("SELECT * FROM inquiries");
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td class='border p-2'>" . htmlspecialchars($row['name']) . "</td>";
                            echo "<td class='border p-2'>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td class='border p-2 hidden sm:table-cell'>" . htmlspecialchars($row['phone']) . "</td>";
                            echo "<td class='border p-2 hidden md:table-cell'>" . htmlspecialchars($row['company']) . "</td>";
                            echo "<td class='border p-2 hidden md:table-cell'>" . htmlspecialchars($row['country']) . "</td>";
                            echo "<td class='border p-2 hidden lg:table-cell'>" . htmlspecialchars($row['job_title']) . "</td>";
                            echo "<td class='border p-2 hidden lg:table-cell'>" . htmlspecialchars(substr($row['job_details'], 0, 50)) . "...</td>";
                            echo "</tr>";
                        }
                        echo '</tbody></table></div>';
                    } elseif ($manage == 'articles' || $manage == 'blog' || $manage == 'case_studies') {
                        $table = ($manage == 'blog') ? 'blog' : (($manage == 'case_studies') ? 'case_studies' : 'articles');
                        $add_key = 'add_' . substr($table, 0, -1);
                        $edit_key = 'edit_' . substr($table, 0, -1);
                        $delete_key = 'delete_' . substr($table, 0, -1);
                        $cap_manage = ucfirst($manage);
                        echo "<h3 class='text-lg sm:text-xl font-semibold mb-4'>Manage $cap_manage</h3>";
                        $edit_id = $_GET['edit'] ?? null;
                        $title = $content = $image_url = '';
                        if ($edit_id) {
                            $result = $conn->query("SELECT * FROM $table WHERE id=$edit_id");
                            $row = $result->fetch_assoc();
                            $title = $row['title'];
                            $content = $row['content'];
                            $image_url = $row['image'] ?? '';
                        }
                        echo '<form method="POST" enctype="multipart/form-data" class="mb-6">';
                        if ($edit_id) {
                            echo '<input type="hidden" name="id" value="' . $edit_id . '">';
                        }
                        echo '<div class="mb-4"><label class="block text-gray-700 font-medium">Title</label><input type="text" name="title" value="' . htmlspecialchars($title) . '" required class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"></div>';
                        echo '<div class="mb-4"><label class="block text-gray-700 font-medium">Content</label><textarea name="content" required class="w-full p-2 border rounded h-32 focus:outline-none focus:ring-2 focus:ring-blue-500">' . htmlspecialchars($content) . '</textarea></div>';
                        if ($table == 'articles') {
                            echo '<div class="mb-4"><label class="block text-gray-700 font-medium">Upload Image (JPEG, PNG, GIF, max 5MB)</label><input type="file" name="image" accept="image/jpeg,image/png,image/gif" class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">' . ($image_url ? '<p>Current: <img src="' . htmlspecialchars($image_url) . '" alt="Current Image" class="w-20 h-auto rounded inline-block"></p>' : '') . '</div>';
                        }
                        echo '<button type="submit" name="' . ($edit_id ? $edit_key : $add_key) . '" class="w-full sm:w-auto bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition">' . ($edit_id ? 'Update' : 'Add') . '</button>';
                        echo '</form>';
                        echo '<div class="overflow-x-auto"><table class="w-full border-collapse">';
                        echo '<thead><tr class="bg-gray-100"><th class="border p-2 text-left">Title</th><th class="border p-2 text-left hidden sm:table-cell">Content</th>' . ($table == 'articles' ? '<th class="border p-2 text-left hidden md:table-cell">Image</th>' : '') . '<th class="border p-2 text-left">Actions</th></tr></thead>';
                        echo '<tbody>';
                        $result = $conn->query("SELECT * FROM $table");
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td class='border p-2'>" . htmlspecialchars($row['title']) . "</td>";
                            echo "<td class='border p-2 hidden sm:table-cell'>" . nl2br(htmlspecialchars(substr($row['content'], 0, 100))) . "...</td>";
                            if ($table == 'articles') {
                                echo "<td class='border p-2 hidden md:table-cell'>" . (isset($row['image']) && $row['image'] ? '<img src="' . htmlspecialchars($row['image']) . '" alt="Article Image" class="w-20 h-auto rounded">' : 'No Image') . "</td>";
                            }
                            echo '<td class="border p-2"><a href="?manage=' . $manage . '&edit=' . $row['id'] . '" class="text-blue-600 hover:underline">Edit</a> | ';
                            echo '<form method="POST" class="inline"><input type="hidden" name="id" value="' . $row['id'] . '"><button type="submit" name="' . $delete_key . '" onclick="return confirm(\'Are you sure?\')" class="text-red-600 hover:underline">Delete</button></form></td>';
                            echo "</tr>";
                        }
                        echo '</tbody></table></div>';
                    } elseif ($manage == 'feedback') {
                        echo '<h3 class="text-lg sm:text-xl font-semibold mb-4">Manage Feedback</h3>';
                        // Pending Feedback Section
                        echo '<h4 class="text-md font-semibold mb-2">Pending Feedback</h4>';
                        echo '<div class="overflow-x-auto mb-6"><table class="w-full border-collapse">';
                        echo '<thead><tr class="bg-gray-100"><th class="border p-2 text-left">Name</th><th class="border p-2 text-left hidden sm:table-cell">Company</th><th class="border p-2 text-left hidden md:table-cell">Quote</th><th class="border p-2 text-left">Rating</th><th class="border p-2 text-left">Actions</th></tr></thead>';
                        echo '<tbody>';
                        $pending_result = $conn->query("SELECT * FROM feedback_pending WHERE approved = 0");
                        while ($pending_row = $pending_result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td class='border p-2'>" . htmlspecialchars($pending_row['name']) . "</td>";
                            echo "<td class='border p-2 hidden sm:table-cell'>" . htmlspecialchars($pending_row['company']) . "</td>";
                            echo "<td class='border p-2 hidden md:table-cell'>" . htmlspecialchars(substr($pending_row['quote'], 0, 50)) . "...</td>";
                            echo "<td class='border p-2'>" . $pending_row['rating'] . "</td>";
                            echo '<td class="border p-2">';
                            echo '<form method="POST" class="inline"><input type="hidden" name="pending_id" value="' . $pending_row['id'] . '"><button type="submit" name="approve_feedback" class="text-green-600 hover:underline">Approve</button></form> | ';
                            echo '<form method="POST" class="inline"><input type="hidden" name="pending_id" value="' . $pending_row['id'] . '"><button type="submit" name="delete_pending_feedback" onclick="return confirm(\'Are you sure?\')" class="text-red-600 hover:underline">Delete</button></form>';
                            echo '</td>';
                            echo "</tr>";
                        }
                        echo '</tbody></table></div>';

                        // Approved Feedback Section
                        $edit_id = $_GET['edit'] ?? null;
                        $name = $company = $quote = $rating = '';
                        if ($edit_id) {
                            $result = $conn->query("SELECT * FROM feedback WHERE id=$edit_id");
                            $row = $result->fetch_assoc();
                            $name = $row['name'];
                            $company = $row['company'];
                            $quote = $row['quote'];
                            $rating = $row['rating'];
                        }
                        echo '<form method="POST" class="mb-6">';
                        if ($edit_id) {
                            echo '<input type="hidden" name="id" value="' . $edit_id . '">';
                        }
                        echo '<div class="mb-4"><label class="block text-gray-700 font-medium">Name</label><input type="text" name="name" value="' . htmlspecialchars($name) . '" required class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"></div>';
                        echo '<div class="mb-4"><label class="block text-gray-700 font-medium">Company</label><input type="text" name="company" value="' . htmlspecialchars($company) . '" required class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"></div>';
                        echo '<div class="mb-4"><label class="block text-gray-700 font-medium">Quote</label><textarea name="quote" required class="w-full p-2 border rounded h-32 focus:outline-none focus:ring-2 focus:ring-blue-500">' . htmlspecialchars($quote) . '</textarea></div>';
                        echo '<div class="mb-4"><label class="block text-gray-700 font-medium">Rating</label><select name="rating" class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">';
                        for ($i = 1; $i <= 5; $i++) {
                            echo '<option value="' . $i . '"' . ($rating == $i ? ' selected' : '') . '>' . $i . '</option>';
                        }
                        echo '</select></div>';
                        echo '<button type="submit" name="' . ($edit_id ? 'edit_feedback' : 'add_feedback') . '" class="w-full sm:w-auto bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition">' . ($edit_id ? 'Update' : 'Add') . '</button>';
                        echo '</form>';
                        echo '<h4 class="text-md font-semibold mb-2">Approved Feedback</h4>';
                        echo '<div class="overflow-x-auto"><table class="w-full border-collapse">';
                        echo '<thead><tr class="bg-gray-100"><th class="border p-2 text-left">Name</th><th class="border p-2 text-left hidden sm:table-cell">Company</th><th class="border p-2 text-left hidden md:table-cell">Quote</th><th class="border p-2 text-left">Rating</th><th class="border p-2 text-left">Actions</th></tr></thead>';
                        echo '<tbody>';
                        $result = $conn->query("SELECT * FROM feedback");
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td class='border p-2'>" . htmlspecialchars($row['name']) . "</td>";
                            echo "<td class='border p-2 hidden sm:table-cell'>" . htmlspecialchars($row['company']) . "</td>";
                            echo "<td class='border p-2 hidden md:table-cell'>" . htmlspecialchars(substr($row['quote'], 0, 50)) . "...</td>";
                            echo "<td class='border p-2'>" . $row['rating'] . "</td>";
                            echo '<td class="border p-2"><a href="?manage=feedback&edit=' . $row['id'] . '" class="text-blue-600 hover:underline">Edit</a> | ';
                            echo '<form method="POST" class="inline"><input type="hidden" name="id" value="' . $row['id'] . '"><button type="submit" name="delete_feedback" onclick="return confirm(\'Are you sure?\')" class="text-red-600 hover:underline">Delete</button></form></td>';
                            echo "</tr>";
                        }
                        echo '</tbody></table></div>';
                    } elseif ($manage == 'galleries') {
                        echo '<h3 class="text-lg sm:text-xl font-semibold mb-4">Manage Galleries</h3>';
                        $edit_id = $_GET['edit'] ?? null;
                        $title = $description = '';
                        if ($edit_id) {
                            $result = $conn->query("SELECT * FROM galleries WHERE id=$edit_id");
                            if ($result->num_rows > 0) {
                                $row = $result->fetch_assoc();
                                $title = $row['title'];
                                $description = $row['description'];
                            }
                        }
                        echo '<form method="POST" enctype="multipart/form-data" class="mb-6">';
                        if ($edit_id) {
                            echo '<input type="hidden" name="id" value="' . $edit_id . '">';
                        }
                        echo '<div class="mb-4"><label class="block text-gray-700 font-medium">Title</label><input type="text" name="title" value="' . htmlspecialchars($title) . '" required class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"></div>';
                        echo '<div class="mb-4"><label class="block text-gray-700 font-medium">Description</label><textarea name="description" class="w-full p-2 border rounded h-32 focus:outline-none focus:ring-2 focus:ring-blue-500">' . htmlspecialchars($description) . '</textarea></div>';
                        echo '<div class="mb-4"><label class="block text-gray-700 font-medium">Upload Photo (JPEG, PNG, GIF, max 5MB)</label><input type="file" name="photo" accept="image/jpeg,image/png,image/gif" class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"></div>';
                        echo '<button type="submit" name="' . ($edit_id ? 'edit_gallery' : 'add_gallery') . '" class="w-full sm:w-auto bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition">' . ($edit_id ? 'Update Gallery' : 'Add Gallery') . '</button>';
                        echo '</form>';
                        echo '<div class="overflow-x-auto"><table class="w-full border-collapse">';
                        echo '<thead><tr class="bg-gray-100"><th class="border p-2 text-left">Title</th><th class="border p-2 text-left hidden sm:table-cell">Description</th><th class="border p-2 text-left">Actions</th></tr></thead>';
                        echo '<tbody>';
                        $result = $conn->query("SELECT * FROM galleries");
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td class='border p-2'>" . htmlspecialchars($row['title']) . "</td>";
                            echo "<td class='border p-2 hidden sm:table-cell'>" . htmlspecialchars(substr($row['description'], 0, 50)) . "...</td>";
                            echo '<td class="border p-2"><a href="?manage=galleries&edit=' . $row['id'] . '" class="text-blue-600 hover:underline">Edit</a> | ';
                            echo '<a href="?manage=photos&gallery_id=' . $row['id'] . '" class="text-green-600 hover:underline">Manage Photos</a> | ';
                            echo '<form method="POST" class="inline"><input type="hidden" name="id" value="' . $row['id'] . '"><button type="submit" name="delete_gallery" onclick="return confirm(\'Are you sure? This will delete all photos too.\')" class="text-red-600 hover:underline">Delete</button></form></td>';
                            echo "</tr>";
                        }
                        echo '</tbody></table></div>';
                    } elseif ($manage == 'photos') {
                        $gallery_id = $_GET['gallery_id'] ?? null;
                        if (!$gallery_id) {
                            echo '<p class="text-red-600">No gallery selected.</p>';
                        } else {
                            echo '<h3 class="text-lg sm:text-xl font-semibold mb-4">Manage Photos for Gallery ID: ' . htmlspecialchars($gallery_id) . '</h3>';
                            echo '<form method="POST" enctype="multipart/form-data" class="mb-6">';
                            echo '<input type="hidden" name="gallery_id" value="' . htmlspecialchars($gallery_id) . '">';
                            echo '<div class="mb-4"><label class="block text-gray-700 font-medium">Upload Photo</label><input type="file" name="photo" accept="image/jpeg,image/png,image/gif" required class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"></div>';
                            echo '<button type="submit" name="add_photo" class="w-full sm:w-auto bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition">Add Photo</button>';
                            echo '</form>';
                            echo '<div class="overflow-x-auto"><table class="w-full border-collapse">';
                            echo '<thead><tr class="bg-gray-100"><th class="border p-2 text-left">Photo URL</th><th class="border p-2 text-left">Preview</th><th class="border p-2 text-left">Actions</th></tr></thead>';
                            echo '<tbody>';
                            $result = $conn->query("SELECT * FROM photos WHERE gallery_id=" . intval($gallery_id));
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td class='border p-2'>" . htmlspecialchars($row['photo_url']) . "</td>";
                                echo "<td class='border p-2'><img src='" . htmlspecialchars($row['photo_url']) . "' alt='Photo' class='w-20 h-auto rounded'></td>";
                                echo '<td class="border p-2"><form method="POST" class="inline"><input type="hidden" name="id" value="' . $row['id'] . '"><button type="submit" name="delete_photo" onclick="return confirm(\'Are you sure?\')" class="text-red-600 hover:underline">Delete</button></form></td>';
                                echo "</tr>";
                            }
                            echo '</tbody></table></div>';
                        }
                    } elseif ($manage == 'events') {
                        echo '<h3 class="text-lg sm:text-xl font-semibold mb-4">Manage Events</h3>';
                        $edit_id = $_GET['edit'] ?? null;
                        $title = $date = $description = '';
                        if ($edit_id) {
                            $result = $conn->query("SELECT * FROM events WHERE id=$edit_id");
                            $row = $result->fetch_assoc();
                            $title = $row['title'];
                            $date = $row['date'];
                            $description = $row['description'];
                        }
                        echo '<form method="POST" class="mb-6">';
                        if ($edit_id) {
                            echo '<input type="hidden" name="id" value="' . $edit_id . '">';
                        }
                        echo '<div class="mb-4"><label class="block text-gray-700 font-medium">Title</label><input type="text" name="title" value="' . htmlspecialchars($title) . '" required class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"></div>';
                        echo '<div class="mb-4"><label class="block text-gray-700 font-medium">Date</label><input type="date" name="date" value="' . htmlspecialchars($date) . '" required class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"></div>';
                        echo '<div class="mb-4"><label class="block text-gray-700 font-medium">Description</label><textarea name="description" class="w-full p-2 border rounded h-32 focus:outline-none focus:ring-2 focus:ring-blue-500">' . htmlspecialchars($description) . '</textarea></div>';
                        echo '<button type="submit" name="' . ($edit_id ? 'edit_event' : 'add_event') . '" class="w-full sm:w-auto bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition">' . ($edit_id ? 'Update' : 'Add') . '</button>';
                        echo '</form>';
                        echo '<div class="overflow-x-auto"><table class="w-full border-collapse">';
                        echo '<thead><tr class="bg-gray-100"><th class="border p-2 text-left">Title</th><th class="border p-2 text-left">Date</th><th class="border p-2 text-left hidden sm:table-cell">Description</th><th class="border p-2 text-left">Actions</th></tr></thead>';
                        echo '<tbody>';
                        $result = $conn->query("SELECT * FROM events");
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td class='border p-2'>" . htmlspecialchars($row['title']) . "</td>";
                            echo "<td class='border p-2'>" . htmlspecialchars($row['date']) . "</td>";
                            echo "<td class='border p-2 hidden sm:table-cell'>" . htmlspecialchars(substr($row['description'], 0, 50)) . "...</td>";
                            echo '<td class="border p-2"><a href="?manage=events&edit=' . $row['id'] . '" class="text-blue-600 hover:underline">Edit</a> | ';
                            echo '<form method="POST" class="inline"><input type="hidden" name="id" value="' . $row['id'] . '"><button type="submit" name="delete_event" onclick="return confirm(\'Are you sure?\')" class="text-red-600 hover:underline">Delete</button></form></td>';
                            echo "</tr>";
                        }
                        echo '</tbody></table></div>';
                    } elseif ($manage == 'resources') {
                        echo '<h3 class="text-lg sm:text-xl font-semibold mb-4">Manage Resources</h3>';
                        $edit_id = $_GET['edit'] ?? null;
                        $title = $description = $file_url = '';
                        if ($edit_id) {
                            $result = $conn->query("SELECT * FROM resources WHERE id=$edit_id");
                            $row = $result->fetch_assoc();
                            $title = $row['title'];
                            $description = $row['description'];
                            $file_url = $row['file_url'];
                        }
                        echo '<form method="POST" enctype="multipart/form-data" class="mb-6">';
                        if ($edit_id) {
                            echo '<input type="hidden" name="id" value="' . $edit_id . '"><input type="hidden" name="existing_file_url" value="' . htmlspecialchars($file_url) . '">';
                        }
                        echo '<div class="mb-4"><label class="block text-gray-700 font-medium">Title</label><input type="text" name="title" value="' . htmlspecialchars($title) . '" required class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"></div>';
                        echo '<div class="mb-4"><label class="block text-gray-700 font-medium">Description</label><textarea name="description" class="w-full p-2 border rounded h-32 focus:outline-none focus:ring-2 focus:ring-blue-500">' . htmlspecialchars($description) . '</textarea></div>';
                        echo '<div class="mb-4"><label class="block text-gray-700 font-medium">File (PDF/Whitepaper)</label><input type="file" name="file" class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">' . ($file_url ? '<p>Current: ' . htmlspecialchars($file_url) . '</p>' : '') . '</div>';
                        echo '<button type="submit" name="' . ($edit_id ? 'edit_resource' : 'add_resource') . '" class="w-full sm:w-auto bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition">' . ($edit_id ? 'Update' : 'Add') . '</button>';
                        echo '</form>';
                        echo '<div class="overflow-x-auto"><table class="w-full border-collapse">';
                        echo '<thead><tr class="bg-gray-100"><th class="border p-2 text-left">Title</th><th class="border p-2 text-left hidden sm:table-cell">Description</th><th class="border p-2 text-left hidden md:table-cell">File URL</th><th class="border p-2 text-left">Actions</th></tr></thead>';
                        echo '<tbody>';
                        $result = $conn->query("SELECT * FROM resources");
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td class='border p-2'>" . htmlspecialchars($row['title']) . "</td>";
                            echo "<td class='border p-2 hidden sm:table-cell'>" . htmlspecialchars(substr($row['description'], 0, 50)) . "...</td>";
                            echo "<td class='border p-2 hidden md:table-cell'>" . htmlspecialchars($row['file_url']) . "</td>";
                            echo '<td class="border p-2"><a href="?manage=resources&edit=' . $row['id'] . '" class="text-blue-600 hover:underline">Edit</a> | ';
                            echo '<form method="POST" class="inline"><input type="hidden" name="id" value="' . $row['id'] . '"><button type="submit" name="delete_resource" onclick="return confirm(\'Are you sure?\')" class="text-red-600 hover:underline">Delete</button></form></td>';
                            echo "</tr>";
                        }
                        echo '</tbody></table></div>';
                    }
                    ?>
                </div>
            <?php } ?>
        </div>
    </main>

    <footer class="bg-blue-900 text-white py-6">
        <div class="container mx-auto text-center">
            <p>&copy; 2025 AI-Solutions. All rights reserved.</p>
        </div>
    </footer>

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
function handleAdminLogin($conn) {
    $login_error = null;
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['admin_login'])) {
        $username = $conn->real_escape_string($_POST['username']);
        $password = $_POST['password'];

        // Query the users table for the username
        $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_logged_in'] = true;
        } else {
            $login_error = "Invalid username or password!";
        }

        $stmt->close();
    }
    return $login_error;
}

function handleAdminActions($conn) {
    if (!isset($_SESSION['admin_logged_in'])) return;

    $manage = $_GET['manage'] ?? 'inquiries';

    // Handle feedback approval and deletion
    if ($manage == 'feedback') {
        if (isset($_POST['approve_feedback'])) {
            $pending_id = intval($_POST['pending_id']);
            $result = $conn->query("SELECT * FROM feedback_pending WHERE id=$pending_id");
            $row = $result->fetch_assoc();
            $stmt = $conn->prepare("INSERT INTO feedback (name, company, quote, rating, approved) VALUES (?, ?, ?, ?, 1)");
            $stmt->bind_param("sssi", $row['name'], $row['company'], $row['quote'], $row['rating']);
            $stmt->execute();
            $stmt->close();
            $conn->query("DELETE FROM feedback_pending WHERE id=$pending_id");
            $_SESSION['success_message'] = "Feedback approved successfully!";
            header("Location: admin.php?manage=feedback");
            exit();
        }
        if (isset($_POST['delete_pending_feedback'])) {
            $pending_id = intval($_POST['pending_id']);
            $conn->query("DELETE FROM feedback_pending WHERE id=$pending_id");
            $_SESSION['success_message'] = "Pending feedback deleted successfully!";
            header("Location: admin.php?manage=feedback");
            exit();
        }
        if (isset($_POST['add_feedback']) || isset($_POST['edit_feedback'])) {
            $name = $conn->real_escape_string($_POST['name']);
            $company = $conn->real_escape_string($_POST['company']);
            $quote = $conn->real_escape_string($_POST['quote']);
            $rating = intval($_POST['rating']);
            if (isset($_POST['edit_feedback'])) {
                $id = intval($_POST['id']);
                $stmt = $conn->prepare("UPDATE feedback SET name=?, company=?, quote=?, rating=? WHERE id=?");
                $stmt->bind_param("sssii", $name, $company, $quote, $rating, $id);
            } else {
                $stmt = $conn->prepare("INSERT INTO feedback (name, company, quote, rating) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("sssi", $name, $company, $quote, $rating);
            }
            $stmt->execute();
            $stmt->close();
            $_SESSION['success_message'] = isset($_POST['edit_feedback']) ? "Feedback updated successfully!" : "Feedback added successfully!";
            header("Location: admin.php?manage=feedback");
            exit();
        }
        if (isset($_POST['delete_feedback'])) {
            $id = intval($_POST['id']);
            $stmt = $conn->prepare("DELETE FROM feedback WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            $_SESSION['success_message'] = "Feedback deleted successfully!";
            header("Location: admin.php?manage=feedback");
            exit();
        }
    }

    // Handle articles
    if ($manage == 'articles') {
        if (isset($_POST['add_article']) || isset($_POST['edit_article'])) {
            $title = $conn->real_escape_string($_POST['title']);
            $content = $conn->real_escape_string($_POST['content']);
            $image_url = null;

            if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
                $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
                $max_size = 5 * 1024 * 1024; // 5MB
                $upload_dir = 'Uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                $file_name = $_FILES['image']['name'];
                $file_tmp = $_FILES['image']['tmp_name'];
                $file_type = $_FILES['image']['type'];
                $file_size = $_FILES['image']['size'];

                if (!in_array($file_type, $allowed_types)) {
                    $_SESSION['error_message'] = "Invalid file type. Only JPEG, PNG, and GIF are allowed.";
                    header("Location: admin.php?manage=articles");
                    exit();
                }
                if ($file_size > $max_size) {
                    $_SESSION['error_message'] = "File size exceeds 5MB limit.";
                    header("Location: admin.php?manage=articles");
                    exit();
                }

                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $sanitized_name = 'article_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
                $image_url = $upload_dir . $sanitized_name;

                if (!move_uploaded_file($file_tmp, $image_url)) {
                    $_SESSION['error_message'] = "Error uploading image.";
                    header("Location: admin.php?manage=articles");
                    exit();
                }
            }

            if (isset($_POST['edit_article'])) {
                $id = intval($_POST['id']);
                if ($image_url) {
                    $result = $conn->query("SELECT image FROM articles WHERE id=$id");
                    $row = $result->fetch_assoc();
                    if (isset($row['image']) && $row['image'] && file_exists($row['image'])) {
                        unlink($row['image']);
                    }
                    $stmt = $conn->prepare("UPDATE articles SET title=?, content=?, image=? WHERE id=?");
                    $stmt->bind_param("sssi", $title, $content, $image_url, $id);
                } else {
                    $stmt = $conn->prepare("UPDATE articles SET title=?, content=? WHERE id=?");
                    $stmt->bind_param("ssi", $title, $content, $id);
                }
            } else {
                $stmt = $conn->prepare("INSERT INTO articles (title, content, image, created_at) VALUES (?, ?, ?, NOW())");
                $stmt->bind_param("sss", $title, $content, $image_url);
            }
            $stmt->execute();
            $stmt->close();
            $_SESSION['success_message'] = isset($_POST['edit_article']) ? "Article updated successfully!" : "Article added successfully!";
            header("Location: admin.php?manage=articles");
            exit();
        }
        if (isset($_POST['delete_article'])) {
            $id = intval($_POST['id']);
            $result = $conn->query("SELECT image FROM articles WHERE id=$id");
            $row = $result->fetch_assoc();
            if (isset($row['image']) && $row['image'] && file_exists($row['image'])) {
                unlink($row['image']);
            }
            $stmt = $conn->prepare("DELETE FROM articles WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            $_SESSION['success_message'] = "Article deleted successfully!";
            header("Location: admin.php?manage=articles");
            exit();
        }
    }

    // Handle blog
    if ($manage == 'blog') {
        if (isset($_POST['add_blog']) || isset($_POST['edit_blog'])) {
            $title = $conn->real_escape_string($_POST['title']);
            $content = $conn->real_escape_string($_POST['content']);
            if (isset($_POST['edit_blog'])) {
                $id = intval($_POST['id']);
                $stmt = $conn->prepare("UPDATE blog SET title=?, content=? WHERE id=?");
                $stmt->bind_param("ssi", $title, $content, $id);
            } else {
                $stmt = $conn->prepare("INSERT INTO blog (title, content) VALUES (?, ?)");
                $stmt->bind_param("ss", $title, $content);
            }
            $stmt->execute();
            $stmt->close();
            $_SESSION['success_message'] = isset($_POST['edit_blog']) ? "Blog post updated successfully!" : "Blog post added successfully!";
            header("Location: admin.php?manage=blog");
            exit();
        }
        if (isset($_POST['delete_blog'])) {
            $id = intval($_POST['id']);
            $stmt = $conn->prepare("DELETE FROM blog WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            $_SESSION['success_message'] = "Blog post deleted successfully!";
            header("Location: admin.php?manage=blog");
            exit();
        }
    }

    // Handle case studies
    if ($manage == 'case_studies') {
        if (isset($_POST['add_case']) || isset($_POST['edit_case'])) {
            $title = $conn->real_escape_string($_POST['title']);
            $content = $conn->real_escape_string($_POST['content']);
            if (isset($_POST['edit_case'])) {
                $id = intval($_POST['id']);
                $stmt = $conn->prepare("UPDATE case_studies SET title=?, content=? WHERE id=?");
                $stmt->bind_param("ssi", $title, $content, $id);
            } else {
                $stmt = $conn->prepare("INSERT INTO case_studies (title, content) VALUES (?, ?)");
                $stmt->bind_param("ss", $title, $content);
            }
            $stmt->execute();
            $stmt->close();
            $_SESSION['success_message'] = isset($_POST['edit_case']) ? "Case study updated successfully!" : "Case study added successfully!";
            header("Location: admin.php?manage=case_studies");
            exit();
        }
        if (isset($_POST['delete_case'])) {
            $id = intval($_POST['id']);
            $stmt = $conn->prepare("DELETE FROM case_studies WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            $_SESSION['success_message'] = "Case study deleted successfully!";
            header("Location: admin.php?manage=case_studies");
            exit();
        }
    }

    // Handle galleries
    if ($manage == 'galleries') {
        if (isset($_POST['add_gallery']) || isset($_POST['edit_gallery'])) {
            $title = $conn->real_escape_string($_POST['title']);
            $description = $conn->real_escape_string($_POST['description']);
            $photo_url = null;

            // Handle photo upload
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
                $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
                $max_size = 5 * 1024 * 1024; // 5MB
                $upload_dir = 'Uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                $file_name = $_FILES['photo']['name'];
                $file_tmp = $_FILES['photo']['tmp_name'];
                $file_type = $_FILES['photo']['type'];
                $file_size = $_FILES['photo']['size'];

                // Validate file
                if (!in_array($file_type, $allowed_types)) {
                    $_SESSION['error_message'] = "Invalid file type. Only JPEG, PNG, and GIF are allowed.";
                    header("Location: admin.php?manage=galleries");
                    exit();
                }
                if ($file_size > $max_size) {
                    $_SESSION['error_message'] = "File size exceeds 5MB limit.";
                    header("Location: admin.php?manage=galleries");
                    exit();
                }

                // Sanitize file name
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $sanitized_name = 'photo_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
                $photo_url = $upload_dir . $sanitized_name;

                // Move file to Uploads directory
                if (!move_uploaded_file($file_tmp, $image_url)) {
                    $_SESSION['error_message'] = "Error uploading photo.";
                    header("Location: admin.php?manage=galleries");
                    exit();
                }
            }

            // Insert or update gallery
            if (isset($_POST['edit_gallery'])) {
                $id = intval($_POST['id']);
                $stmt = $conn->prepare("UPDATE galleries SET title=?, description=? WHERE id=?");
                $stmt->bind_param("ssi", $title, $description, $id);
            } else {
                $stmt = $conn->prepare("INSERT INTO galleries (title, description) VALUES (?, ?)");
                $stmt->bind_param("ss", $title, $description);
            }
            $stmt->execute();
            $gallery_id = isset($_POST['edit_gallery']) ? $id : $conn->insert_id;
            $stmt->close();

            // Insert photo into photos table if uploaded
            if ($photo_url) {
                $stmt = $conn->prepare("INSERT INTO photos (gallery_id, photo_url) VALUES (?, ?)");
                $stmt->bind_param("is", $gallery_id, $photo_url);
                if (!$stmt->execute()) {
                    $_SESSION['error_message'] = "Error saving photo to database.";
                    unlink($photo_url); // Remove file if DB insert fails
                    header("Location: admin.php?manage=galleries");
                    exit();
                }
                $stmt->close();
            }

            $_SESSION['success_message'] = isset($_POST['edit_gallery']) ? "Gallery updated successfully!" : "Gallery added successfully!";
            header("Location: admin.php?manage=galleries");
            exit();
        }
        if (isset($_POST['delete_gallery'])) {
            $id = intval($_POST['id']);
            // Delete associated photos
            $result = $conn->query("SELECT photo_url FROM photos WHERE gallery_id=$id");
            while ($row = $result->fetch_assoc()) {
                if (file_exists($row['photo_url'])) {
                    unlink($row['photo_url']);
                }
            }
            $stmt = $conn->prepare("DELETE FROM photos WHERE gallery_id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            $stmt = $conn->prepare("DELETE FROM galleries WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            $_SESSION['success_message'] = "Gallery and associated photos deleted successfully!";
            header("Location: admin.php?manage=galleries");
            exit();
        }
    }

    // Handle photos
    if ($manage == 'photos') {
        if (isset($_POST['add_photo'])) {
            $gallery_id = intval($_POST['gallery_id']);
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
                $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
                $max_size = 5 * 1024 * 1024; // 5MB
                $upload_dir = 'Uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                $file_name = $_FILES['photo']['name'];
                $file_tmp = $_FILES['photo']['tmp_name'];
                $file_type = $_FILES['photo']['type'];
                $file_size = $_FILES['photo']['size'];

                // Validate file
                if (!in_array($file_type, $allowed_types)) {
                    $_SESSION['error_message'] = "Invalid file type. Only JPEG, PNG, and GIF are allowed.";
                    header("Location: admin.php?manage=photos&gallery_id=$gallery_id");
                    exit();
                }
                if ($file_size > $max_size) {
                    $_SESSION['error_message'] = "File size exceeds 5MB limit.";
                    header("Location: admin.php?manage=photos&gallery_id=$gallery_id");
                    exit();
                }

                // Sanitize file name
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $sanitized_name = 'photo_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
                $photo_url = $upload_dir . $sanitized_name;

                // Move file to Uploads directory
                if (move_uploaded_file($file_tmp, $photo_url)) {
                    $stmt = $conn->prepare("INSERT INTO photos (gallery_id, photo_url) VALUES (?, ?)");
                    $stmt->bind_param("is", $gallery_id, $photo_url);
                    if ($stmt->execute()) {
                        $_SESSION['success_message'] = "Photo added successfully!";
                    } else {
                        $_SESSION['error_message'] = "Error saving photo to database.";
                        unlink($photo_url); // Remove file if DB insert fails
                    }
                    $stmt->close();
                } else {
                    $_SESSION['error_message'] = "Error uploading photo.";
                }
            } else {
                $_SESSION['error_message'] = "No photo uploaded or an error occurred.";
            }
            header("Location: admin.php?manage=photos&gallery_id=$gallery_id");
            exit();
        }
        if (isset($_POST['delete_photo'])) {
            $id = intval($_POST['id']);
            $gallery_id = $_GET['gallery_id'] ?? null;
            $result = $conn->query("SELECT photo_url FROM photos WHERE id=$id");
            $row = $result->fetch_assoc();
            if ($row['photo_url'] && file_exists($row['photo_url'])) {
                unlink($row['photo_url']);
            }
            $stmt = $conn->prepare("DELETE FROM photos WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            $_SESSION['success_message'] = "Photo deleted successfully!";
            header("Location: admin.php?manage=photos&gallery_id=$gallery_id");
            exit();
        }
    }

    // Handle events
    if ($manage == 'events') {
        if (isset($_POST['add_event']) || isset($_POST['edit_event'])) {
            $title = $conn->real_escape_string($_POST['title']);
            $date = $conn->real_escape_string($_POST['date']);
            $description = $conn->real_escape_string($_POST['description']);
            if (isset($_POST['edit_event'])) {
                $id = intval($_POST['id']);
                $stmt = $conn->prepare("UPDATE events SET title=?, date=?, description=? WHERE id=?");
                $stmt->bind_param("sssi", $title, $date, $description, $id);
            } else {
                $stmt = $conn->prepare("INSERT INTO events (title, date, description) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $title, $date, $description);
            }
            $stmt->execute();
            $stmt->close();
            $_SESSION['success_message'] = isset($_POST['edit_event']) ? "Event updated successfully!" : "Event added successfully!";
            header("Location: admin.php?manage=events");
            exit();
        }
        if (isset($_POST['delete_event'])) {
            $id = intval($_POST['id']);
            $stmt = $conn->prepare("DELETE FROM events WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            $_SESSION['success_message'] = "Event deleted successfully!";
            header("Location: admin.php?manage=events");
            exit();
        }
    }

    // Handle resources
    if ($manage == 'resources') {
        if (isset($_POST['add_resource']) || isset($_POST['edit_resource'])) {
            $title = $conn->real_escape_string($_POST['title']);
            $description = $conn->real_escape_string($_POST['description']);
            $file_url = null;
            if (isset($_FILES['file']) && $_FILES['file']['error'] == UPLOAD_ERR_OK) {
                $allowed_types = ['application/pdf'];
                $max_size = 5 * 1024 * 1024; // 5MB
                $upload_dir = 'Uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                $file_name = $_FILES['file']['name'];
                $file_tmp = $_FILES['file']['tmp_name'];
                $file_type = $_FILES['file']['type'];
                $file_size = $_FILES['file']['size'];

                if (!in_array($file_type, $allowed_types)) {
                    $_SESSION['error_message'] = "Invalid file type. Only PDF files are allowed.";
                    header("Location: admin.php?manage=resources");
                    exit();
                }
                if ($file_size > $max_size) {
                    $_SESSION['error_message'] = "File size exceeds 5MB limit.";
                    header("Location: admin.php?manage=resources");
                    exit();
                }

                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $sanitized_name = 'resource_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
                $file_url = $upload_dir . $sanitized_name;

                if (!move_uploaded_file($file_tmp, $file_url)) {
                    $_SESSION['error_message'] = "Error uploading file.";
                    header("Location: admin.php?manage=resources");
                    exit();
                }
            } elseif (isset($_POST['existing_file_url'])) {
                $file_url = $_POST['existing_file_url'];
            }

            if (isset($_POST['edit_resource'])) {
                $id = intval($_POST['id']);
                if ($file_url) {
                    $result = $conn->query("SELECT file_url FROM resources WHERE id=$id");
                    $row = $result->fetch_assoc();
                    if ($row['file_url'] && $file_url != $row['file_url'] && file_exists($row['file_url'])) {
                        unlink($row['file_url']);
                    }
                    $stmt = $conn->prepare("UPDATE resources SET title=?, description=?, file_url=? WHERE id=?");
                    $stmt->bind_param("sssi", $title, $description, $file_url, $id);
                } else {
                    $stmt = $conn->prepare("UPDATE resources SET title=?, description=? WHERE id=?");
                    $stmt->bind_param("ssi", $title, $description, $id);
                }
            } else {
                $stmt = $conn->prepare("INSERT INTO resources (title, description, file_url) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $title, $description, $file_url);
            }
            $stmt->execute();
            $stmt->close();
            $_SESSION['success_message'] = isset($_POST['edit_resource']) ? "Resource updated successfully!" : "Resource added successfully!";
            header("Location: admin.php?manage=resources");
            exit();
        }
        if (isset($_POST['delete_resource'])) {
            $id = intval($_POST['id']);
            $result = $conn->query("SELECT file_url FROM resources WHERE id=$id");
            $row = $result->fetch_assoc();
            if ($row['file_url'] && file_exists($row['file_url'])) {
                unlink($row['file_url']);
            }
            $stmt = $conn->prepare("DELETE FROM resources WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            $_SESSION['success_message'] = "Resource deleted successfully!";
            header("Location: admin.php?manage=resources");
            exit();
        }
    }
}
?>