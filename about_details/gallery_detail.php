<?php
require_once '../config/database.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Get gallery ID from URL and sanitize
$gallery_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch gallery details
$stmt = $conn->prepare("SELECT * FROM galleries WHERE id = ?");
$stmt->bind_param("i", $gallery_id);
$stmt->execute();
$gallery_result = $stmt->get_result();
$gallery = $gallery_result->num_rows > 0 ? $gallery_result->fetch_assoc() : null;
$stmt->close();

// Fetch photos for the gallery
$photos_result = $conn->prepare("SELECT * FROM photos WHERE gallery_id = ?");
$photos_result->bind_param("i", $gallery_id);
$photos_result->execute();
$photos = $photos_result->get_result();
$photos_result->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $gallery ? htmlspecialchars($gallery['title']) . ' - AI-Solutions' : 'Gallery Not Found - AI-Solutions'; ?></title>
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
            padding: 1rem;
            border-radius: 0.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: box-shadow 0.3s, transform 0.3s;
        }
        .gallery-card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            transform: scale(1.05);
        }
        .gallery-card img {
            width: 100%;
            height: 12rem;
            object-fit: cover;
            border-radius: 0.5rem;
        }
        @media (max-width: 640px) {
            .gallery-card {
                padding: 0.75rem;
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
        <?php if ($gallery): ?>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center mb-6 sm:mb-8 text-gray-800"><?php echo htmlspecialchars($gallery['title']); ?></h2>
            <p class="text-center mb-6 sm:mb-8 text-gray-600 text-sm sm:text-base"><?php echo nl2br(htmlspecialchars($gallery['description'])); ?></p>
            <div class="gallery-grid">
                <?php if ($photos->num_rows > 0): ?>
                    <?php while ($photo = $photos->fetch_assoc()): ?>
                        <div class="gallery-card">
                            <img src="../<?php echo htmlspecialchars($photo['photo_url']); ?>" alt="<?php echo htmlspecialchars($photo['title'] ?? 'Gallery Photo'); ?>" class="w-full h-40 sm:h-48 object-cover rounded">
                            <h4 class="text-sm sm:text-base font-semibold mt-2"><?php echo htmlspecialchars($photo['title'] ?? 'Untitled'); ?></h4>
                            <p class="text-gray-600 text-sm mt-1"><?php echo nl2br(htmlspecialchars($photo['description'] ?? 'No description available.')); ?></p>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="gallery-card">
                        <img src="https://images.unsplash.com/photo-1516321497487-e288fb19713f?q=80&w=1920" alt="Placeholder Photo" class="w-full h-40 sm:h-48 object-cover rounded">
                        <p class="text-gray-600 text-center text-sm sm:text-base mt-2">No photos available for this gallery.</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Gallery Not Found</h2>
            <p class="text-center mb-6 sm:mb-8 text-gray-600 text-sm sm:text-base">The requested gallery does not exist. Please check the URL or return to the galleries page.</p>
        <?php endif; ?>
        <div class="text-center mt-6">
            <a href="../sections/gallery.php" class="text-blue-600 hover:underline text-sm sm:text-base">Back to All Galleries</a>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
<?php
$conn->close();
?>