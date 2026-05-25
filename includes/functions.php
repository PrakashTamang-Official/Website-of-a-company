<?php
// function handleAdminLogin($conn) {
//     $login_error = null;
//     if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['admin_login'])) {
//         $username = $conn->real_escape_string($_POST['username']);
//         $password = $_POST['password'];
//         if ($username === "admin" && $password === "securepass123") {
//             $_SESSION['admin_logged_in'] = true;
//         } else {
//             $login_error = "Invalid credentials!";
//         }
//     }
//     return $login_error;
// }

// function handleAdminActions($conn) {
//     if (!isset($_SESSION['admin_logged_in'])) return;

//     $manage = $_GET['manage'] ?? 'inquiries';

//     // Handle feedback approval and deletion
//     if ($manage == 'feedback') {
//         if (isset($_POST['approve_feedback'])) {
//             $pending_id = intval($_POST['pending_id']);
//             $result = $conn->query("SELECT * FROM feedback_pending WHERE id=$pending_id");
//             $row = $result->fetch_assoc();
//             $stmt = $conn->prepare("INSERT INTO feedback (name, company, quote, rating, approved) VALUES (?, ?, ?, ?, 1)");
//             $stmt->bind_param("sssi", $row['name'], $row['company'], $row['quote'], $row['rating']);
//             $stmt->execute();
//             $stmt->close();
//             $conn->query("DELETE FROM feedback_pending WHERE id=$pending_id");
//             $_SESSION['success_message'] = "Feedback approved successfully!";
//             header("Location: admin.php?manage=feedback");
//             exit();
//         }
//         if (isset($_POST['delete_pending_feedback'])) {
//             $pending_id = intval($_POST['pending_id']);
//             $conn->query("DELETE FROM feedback_pending WHERE id=$pending_id");
//             $_SESSION['success_message'] = "Pending feedback deleted successfully!";
//             header("Location: admin.php?manage=feedback");
//             exit();
//         }
//         if (isset($_POST['add_feedback']) || isset($_POST['edit_feedback'])) {
//             $name = $conn->real_escape_string($_POST['name']);
//             $company = $conn->real_escape_string($_POST['company']);
//             $quote = $conn->real_escape_string($_POST['quote']);
//             $rating = intval($_POST['rating']);
//             if (isset($_POST['edit_feedback'])) {
//                 $id = intval($_POST['id']);
//                 $stmt = $conn->prepare("UPDATE feedback SET name=?, company=?, quote=?, rating=? WHERE id=?");
//                 $stmt->bind_param("sssii", $name, $company, $quote, $rating, $id);
//             } else {
//                 $stmt = $conn->prepare("INSERT INTO feedback (name, company, quote, rating) VALUES (?, ?, ?, ?)");
//                 $stmt->bind_param("sssi", $name, $company, $quote, $rating);
//             }
//             $stmt->execute();
//             $stmt->close();
//             $_SESSION['success_message'] = isset($_POST['edit_feedback']) ? "Feedback updated successfully!" : "Feedback added successfully!";
//             header("Location: admin.php?manage=feedback");
//             exit();
//         }
//         if (isset($_POST['delete_feedback'])) {
//             $id = intval($_POST['id']);
//             $stmt = $conn->prepare("DELETE FROM feedback WHERE id=?");
//             $stmt->bind_param("i", $id);
//             $stmt->execute();
//             $stmt->close();
//             $_SESSION['success_message'] = "Feedback deleted successfully!";
//             header("Location: admin.php?manage=feedback");
//             exit();
//         }
//     }

//     // Handle articles
//     if ($manage == 'articles') {
//         if (isset($_POST['add_article']) || isset($_POST['edit_article'])) {
//             $title = $conn->real_escape_string($_POST['title']);
//             $content = $conn->real_escape_string($_POST['content']);
//             if (isset($_POST['edit_article'])) {
//                 $id = intval($_POST['id']);
//                 $stmt = $conn->prepare("UPDATE articles SET title=?, content=? WHERE id=?");
//                 $stmt->bind_param("ssi", $title, $content, $id);
//             } else {
//                 $stmt = $conn->prepare("INSERT INTO articles (title, content) VALUES (?, ?)");
//                 $stmt->bind_param("ss", $title, $content);
//             }
//             $stmt->execute();
//             $stmt->close();
//             $_SESSION['success_message'] = isset($_POST['edit_article']) ? "Article updated successfully!" : "Article added successfully!";
//             header("Location: admin.php?manage=articles");
//             exit();
//         }
//         if (isset($_POST['delete_article'])) {
//             $id = intval($_POST['id']);
//             $stmt = $conn->prepare("DELETE FROM articles WHERE id=?");
//             $stmt->bind_param("i", $id);
//             $stmt->execute();
//             $stmt->close();
//             $_SESSION['success_message'] = "Article deleted successfully!";
//             header("Location: admin.php?manage=articles");
//             exit();
//         }
//     }

//     // Handle blog
//     if ($manage == 'blog') {
//         if (isset($_POST['add_blog']) || isset($_POST['edit_blog'])) {
//             $title = $conn->real_escape_string($_POST['title']);
//             $content = $conn->real_escape_string($_POST['content']);
//             if (isset($_POST['edit_blog'])) {
//                 $id = intval($_POST['id']);
//                 $stmt = $conn->prepare("UPDATE blog SET title=?, content=? WHERE id=?");
//                 $stmt->bind_param("ssi", $title, $content, $id);
//             } else {
//                 $stmt = $conn->prepare("INSERT INTO blog (title, content) VALUES (?, ?)");
//                 $stmt->bind_param("ss", $title, $content);
//             }
//             $stmt->execute();
//             $stmt->close();
//             $_SESSION['success_message'] = isset($_POST['edit_blog']) ? "Blog post updated successfully!" : "Blog post added successfully!";
//             header("Location: admin.php?manage=blog");
//             exit();
//         }
//         if (isset($_POST['delete_blog'])) {
//             $id = intval($_POST['id']);
//             $stmt = $conn->prepare("DELETE FROM blog WHERE id=?");
//             $stmt->bind_param("i", $id);
//             $stmt->execute();
//             $stmt->close();
//             $_SESSION['success_message'] = "Blog post deleted successfully!";
//             header("Location: admin.php?manage=blog");
//             exit();
//         }
//     }

//     // Handle case studies
//     if ($manage == 'case_studies') {
//         if (isset($_POST['add_case']) || isset($_POST['edit_case'])) {
//             $title = $conn->real_escape_string($_POST['title']);
//             $content = $conn->real_escape_string($_POST['content']);
//             if (isset($_POST['edit_case'])) {
//                 $id = intval($_POST['id']);
//                 $stmt = $conn->prepare("UPDATE case_studies SET title=?, content=? WHERE id=?");
//                 $stmt->bind_param("ssi", $title, $content, $id);
//             } else {
//                 $stmt = $conn->prepare("INSERT INTO case_studies (title, content) VALUES (?, ?)");
//                 $stmt->bind_param("ss", $title, $content);
//             }
//             $stmt->execute();
//             $stmt->close();
//             $_SESSION['success_message'] = isset($_POST['edit_case']) ? "Case study updated successfully!" : "Case study added successfully!";
//             header("Location: admin.php?manage=case_studies");
//             exit();
//         }
//         if (isset($_POST['delete_case'])) {
//             $id = intval($_POST['id']);
//             $stmt = $conn->prepare("DELETE FROM case_studies WHERE id=?");
//             $stmt->bind_param("i", $id);
//             $stmt->execute();
//             $stmt->close();
//             $_SESSION['success_message'] = "Case study deleted successfully!";
//             header("Location: admin.php?manage=case_studies");
//             exit();
//         }
//     }

//     // Handle galleries
//     if ($manage == 'galleries') {
//         if (isset($_POST['add_gallery']) || isset($_POST['edit_gallery'])) {
//             $title = $conn->real_escape_string($_POST['title']);
//             $description = $conn->real_escape_string($_POST['description']);
//             $photo_url = null;

//             // Handle photo upload
//             if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
//                 $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
//                 $max_size = 5 * 1024 * 1024; // 5MB
//                 $upload_dir = 'Uploads/';
//                 if (!is_dir($upload_dir)) {
//                     mkdir($upload_dir, 0755, true);
//                 }
//                 $file_name = $_FILES['photo']['name'];
//                 $file_tmp = $_FILES['photo']['tmp_name'];
//                 $file_type = $_FILES['photo']['type'];
//                 $file_size = $_FILES['photo']['size'];

//                 // Validate file
//                 if (!in_array($file_type, $allowed_types)) {
//                     $_SESSION['error_message'] = "Invalid file type. Only JPEG, PNG, and GIF are allowed.";
//                     header("Location: admin.php?manage=galleries");
//                     exit();
//                 }
//                 if ($file_size > $max_size) {
//                     $_SESSION['error_message'] = "File size exceeds 5MB limit.";
//                     header("Location: admin.php?manage=galleries");
//                     exit();
//                 }

//                 // Sanitize file name
//                 $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
//                 $sanitized_name = 'photo_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
//                 $photo_url = $upload_dir . $sanitized_name;

//                 // Move file to Uploads directory
//                 if (!move_uploaded_file($file_tmp, $photo_url)) {
//                     $_SESSION['error_message'] = "Error uploading photo.";
//                     header("Location: admin.php?manage=galleries");
//                     exit();
//                 }
//             }

//             // Insert or update gallery
//             if (isset($_POST['edit_gallery'])) {
//                 $id = intval($_POST['id']);
//                 $stmt = $conn->prepare("UPDATE galleries SET title=?, description=? WHERE id=?");
//                 $stmt->bind_param("ssi", $title, $description, $id);
//             } else {
//                 $stmt = $conn->prepare("INSERT INTO galleries (title, description) VALUES (?, ?)");
//                 $stmt->bind_param("ss", $title, $description);
//             }
//             $stmt->execute();
//             $gallery_id = isset($_POST['edit_gallery']) ? $id : $conn->insert_id;
//             $stmt->close();

//             // Insert photo into photos table if uploaded
//             if ($photo_url) {
//                 $stmt = $conn->prepare("INSERT INTO photos (gallery_id, photo_url) VALUES (?, ?)");
//                 $stmt->bind_param("is", $gallery_id, $photo_url);
//                 if (!$stmt->execute()) {
//                     $_SESSION['error_message'] = "Error saving photo to database.";
//                     unlink($photo_url); // Remove file if DB insert fails
//                     header("Location: admin.php?manage=galleries");
//                     exit();
//                 }
//                 $stmt->close();
//             }

//             $_SESSION['success_message'] = isset($_POST['edit_gallery']) ? "Gallery updated successfully!" : "Gallery added successfully!";
//             header("Location: admin.php?manage=galleries");
//             exit();
//         }
//         if (isset($_POST['delete_gallery'])) {
//             $id = intval($_POST['id']);
//             // Delete associated photos
//             $result = $conn->query("SELECT photo_url FROM photos WHERE gallery_id=$id");
//             while ($row = $result->fetch_assoc()) {
//                 if (file_exists($row['photo_url'])) {
//                     unlink($row['photo_url']);
//                 }
//             }
//             $stmt = $conn->prepare("DELETE FROM photos WHERE gallery_id=?");
//             $stmt->bind_param("i", $id);
//             $stmt->execute();
//             $stmt->close();
//             $stmt = $conn->prepare("DELETE FROM galleries WHERE id=?");
//             $stmt->bind_param("i", $id);
//             $stmt->execute();
//             $stmt->close();
//             $_SESSION['success_message'] = "Gallery and associated photos deleted successfully!";
//             header("Location: admin.php?manage=galleries");
//             exit();
//         }
//     }

//     // Handle photos
//     if ($manage == 'photos') {
//         if (isset($_POST['add_photo'])) {
//             $gallery_id = intval($_POST['gallery_id']);
//             if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
//                 $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
//                 $max_size = 5 * 1024 * 1024; // 5MB
//                 $upload_dir = 'Uploads/';
//                 if (!is_dir($upload_dir)) {
//                     mkdir($upload_dir, 0755, true);
//                 }
//                 $file_name = $_FILES['photo']['name'];
//                 $file_tmp = $_FILES['photo']['tmp_name'];
//                 $file_type = $_FILES['photo']['type'];
//                 $file_size = $_FILES['photo']['size'];

//                 // Validate file
//                 if (!in_array($file_type, $allowed_types)) {
//                     $_SESSION['error_message'] = "Invalid file type. Only JPEG, PNG, and GIF are allowed.";
//                     header("Location: admin.php?manage=photos&gallery_id=$gallery_id");
//                     exit();
//                 }
//                 if ($file_size > $max_size) {
//                     $_SESSION['error_message'] = "File size exceeds 5MB limit.";
//                     header("Location: admin.php?manage=photos&gallery_id=$gallery_id");
//                     exit();
//                 }

//                 // Sanitize file name
//                 $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
//                 $sanitized_name = 'photo_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
//                 $photo_url = $upload_dir . $sanitized_name;

//                 // Move file to Uploads directory
//                 if (move_uploaded_file($file_tmp, $photo_url)) {
//                     $stmt = $conn->prepare("INSERT INTO photos (gallery_id, photo_url) VALUES (?, ?)");
//                     $stmt->bind_param("is", $gallery_id, $photo_url);
//                     if ($stmt->execute()) {
//                         $_SESSION['success_message'] = "Photo added successfully!";
//                     } else {
//                         $_SESSION['error_message'] = "Error saving photo to database.";
//                         unlink($photo_url); // Remove file if DB insert fails
//                     }
//                     $stmt->close();
//                 } else {
//                     $_SESSION['error_message'] = "Error uploading photo.";
//                 }
//             } else {
//                 $_SESSION['error_message'] = "No photo uploaded or an error occurred.";
//             }
//             header("Location: admin.php?manage=photos&gallery_id=$gallery_id");
//             exit();
//         }
//         if (isset($_POST['delete_photo'])) {
//             $id = intval($_POST['id']);
//             $gallery_id = $_GET['gallery_id'] ?? null;
//             $result = $conn->query("SELECT photo_url FROM photos WHERE id=$id");
//             $row = $result->fetch_assoc();
//             if ($row['photo_url'] && file_exists($row['photo_url'])) {
//                 unlink($row['photo_url']);
//             }
//             $stmt = $conn->prepare("DELETE FROM photos WHERE id=?");
//             $stmt->bind_param("i", $id);
//             $stmt->execute();
//             $stmt->close();
//             $_SESSION['success_message'] = "Photo deleted successfully!";
//             header("Location: admin.php?manage=photos&gallery_id=$gallery_id");
//             exit();
//         }
//     }

//     // Handle events
//     if ($manage == 'events') {
//         if (isset($_POST['add_event']) || isset($_POST['edit_event'])) {
//             $title = $conn->real_escape_string($_POST['title']);
//             $date = $conn->real_escape_string($_POST['date']);
//             $description = $conn->real_escape_string($_POST['description']);
//             if (isset($_POST['edit_event'])) {
//                 $id = intval($_POST['id']);
//                 $stmt = $conn->prepare("UPDATE events SET title=?, date=?, description=? WHERE id=?");
//                 $stmt->bind_param("sssi", $title, $date, $description, $id);
//             } else {
//                 $stmt = $conn->prepare("INSERT INTO events (title, date, description) VALUES (?, ?, ?)");
//                 $stmt->bind_param("sss", $title, $date, $description);
//             }
//             $stmt->execute();
//             $stmt->close();
//             $_SESSION['success_message'] = isset($_POST['edit_event']) ? "Event updated successfully!" : "Event added successfully!";
//             header("Location: admin.php?manage=events");
//             exit();
//         }
//         if (isset($_POST['delete_event'])) {
//             $id = intval($_POST['id']);
//             $stmt = $conn->prepare("DELETE FROM events WHERE id=?");
//             $stmt->bind_param("i", $id);
//             $stmt->execute();
//             $stmt->close();
//             $_SESSION['success_message'] = "Event deleted successfully!";
//             header("Location: admin.php?manage=events");
//             exit();
//         }
//     }

//     // Handle resources
//     if ($manage == 'resources') {
//         if (isset($_POST['add_resource']) || isset($_POST['edit_resource'])) {
//             $title = $conn->real_escape_string($_POST['title']);
//             $description = $conn->real_escape_string($_POST['description']);
//             $file_url = null;
//             if (isset($_FILES['file']) && $_FILES['file']['error'] == UPLOAD_ERR_OK) {
//                 $allowed_types = ['application/pdf'];
//                 $max_size = 5 * 1024 * 1024; // 5MB
//                 $upload_dir = 'Uploads/';
//                 if (!is_dir($upload_dir)) {
//                     mkdir($upload_dir, 0755, true);
//                 }
//                 $file_name = $_FILES['file']['name'];
//                 $file_tmp = $_FILES['file']['tmp_name'];
//                 $file_type = $_FILES['file']['type'];
//                 $file_size = $_FILES['file']['size'];

//                 if (!in_array($file_type, $allowed_types)) {
//                     $_SESSION['error_message'] = "Invalid file type. Only PDF files are allowed.";
//                     header("Location: admin.php?manage=resources");
//                     exit();
//                 }
//                 if ($file_size > $max_size) {
//                     $_SESSION['error_message'] = "File size exceeds 5MB limit.";
//                     header("Location: admin.php?manage=resources");
//                     exit();
//                 }

//                 $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
//                 $sanitized_name = 'resource_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
//                 $file_url = $upload_dir . $sanitized_name;

//                 if (!move_uploaded_file($file_tmp, $file_url)) {
//                     $_SESSION['error_message'] = "Error uploading file.";
//                     header("Location: admin.php?manage=resources");
//                     exit();
//                 }
//             } elseif (isset($_POST['existing_file_url'])) {
//                 $file_url = $_POST['existing_file_url'];
//             }

//             if (isset($_POST['edit_resource'])) {
//                 $id = intval($_POST['id']);
//                 if ($file_url) {
//                     $result = $conn->query("SELECT file_url FROM resources WHERE id=$id");
//                     $row = $result->fetch_assoc();
//                     if ($row['file_url'] && $file_url != $row['file_url'] && file_exists($row['file_url'])) {
//                         unlink($row['file_url']);
//                     }
//                     $stmt = $conn->prepare("UPDATE resources SET title=?, description=?, file_url=? WHERE id=?");
//                     $stmt->bind_param("sssi", $title, $description, $file_url, $id);
//                 } else {
//                     $stmt = $conn->prepare("UPDATE resources SET title=?, description=? WHERE id=?");
//                     $stmt->bind_param("ssi", $title, $description, $id);
//                 }
//             } else {
//                 $stmt = $conn->prepare("INSERT INTO resources (title, description, file_url) VALUES (?, ?, ?)");
//                 $stmt->bind_param("sss", $title, $description, $file_url);
//             }
//             $stmt->execute();
//             $stmt->close();
//             $_SESSION['success_message'] = isset($_POST['edit_resource']) ? "Resource updated successfully!" : "Resource added successfully!";
//             header("Location: admin.php?manage=resources");
//             exit();
//         }
//         if (isset($_POST['delete_resource'])) {
//             $id = intval($_POST['id']);
//             $result = $conn->query("SELECT file_url FROM resources WHERE id=$id");
//             $row = $result->fetch_assoc();
//             if ($row['file_url'] && file_exists($row['file_url'])) {
//                 unlink($row['file_url']);
//             }
//             $stmt = $conn->prepare("DELETE FROM resources WHERE id=?");
//             $stmt->bind_param("i", $id);
//             $stmt->execute();
//             $stmt->close();
//             $_SESSION['success_message'] = "Resource deleted successfully!";
//             header("Location: admin.php?manage=resources");
//             exit();
//         }
//     }
// }
?>