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
    <title>Photo Galleries - AI-Solutions</title>
    <link rel="shortcut icon" href="../images/LOGOO.png" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        .gallery-card {
            background: white;
            padding: 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: box-shadow 0.3s;
        }
        .gallery-card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .gallery-card img {
            width: 100%;
            height: 12rem;
            object-fit: cover;
            border-radius: 0.5rem;
        }
        @media (max-width: 640px) {
            .gallery-card {
                padding: 1rem;
            }
            .gallery-card img {
                height: 10rem;
            }
        }
    </style>
</head>
<body class="flex flex-col min-h-screen">
    <?php include '../includes/header.php'; ?>

    <div class="container mx-auto px-4 py-8 sm:py-16">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Photo Galleries</h2>
        <p class="text-center mb-6 sm:mb-8 text-gray-600 text-sm sm:text-base">Explore our collection of events and moments captured in photos.</p>
        <div class="gallery-grid">
            <?php
            $result = $conn->query("SELECT * FROM galleries");
            if ($result === false) {
                echo '<p class="text-red-600 text-center">Error: Could not retrieve galleries. Error: ' . $conn->error . '</p>';
            } elseif ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="gallery-card">';
                    echo '<h3 class="text-lg sm:text-xl font-semibold mb-4"><a href="../about_details/gallery_detail.php?id=' . $row['id'] . '" class="text-blue-600 hover:underline">' . htmlspecialchars($row['title']) . '</a></h3>';
                    echo '<p class="text-gray-600 text-sm sm:text-base">' . nl2br(htmlspecialchars($row['description'])) . '</p>';
                    $gallery_id = $row['id'];
                    $photos_result = $conn->query("SELECT * FROM photos WHERE gallery_id=$gallery_id LIMIT 1");
                    if ($photos_result && $photo = $photos_result->fetch_assoc()) {
                        echo '<div class="mt-4">';
                        echo '<img src="../' . htmlspecialchars($photo['photo_url']) . '" alt="Gallery Photo" class="w-full h-40 sm:h-48 object-cover rounded">';
                        echo '</div>';
                    } else {
                        echo '<div class="mt-4">';
                        echo '<img src="https://images.unsplash.com/photo-1516321497487-e288fb19713f?q=80&w=1920" alt="Placeholder Gallery Photo" class="w-full h-40 sm:h-48 object-cover rounded">';
                        echo '</div>';
                    }
                    echo '</div>';
                }
            } else {
                echo '<p class="text-gray-600 text-center">No galleries available at the moment.</p>';
            }
            ?>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
<?php
$conn->close();
?>