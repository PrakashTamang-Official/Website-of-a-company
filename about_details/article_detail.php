<?php
require_once '../config/database.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$article = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $article = $result->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $article ? htmlspecialchars($article['title']) : 'Article Not Found'; ?> - AI-Solutions</title>
    <link rel="shortcut icon" href="../images/LOGOO.png" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .dropdown:hover .dropdown-menu { display: block; }
        .dropdown-menu { display: none; z-index: 20; }
        .dropdown-menu a { display: block; }
        @media (max-width: 640px) {
            .dropdown:hover .dropdown-menu { display: none; }
            .dropdown.active .dropdown-menu { display: block; }
        }
        .article-image {
            max-width: 100%;
            height: auto;
            max-height: 400px;
            object-fit: contain;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body class="flex flex-col min-h-screen">
<nav class="bg-blue-900 text-white p-4 sticky top-0 z-10 shadow-lg">
    <div class="container mx-auto flex flex-col sm:flex-row justify-between items-center">
        <div class="flex justify-between items-center w-full sm:w-auto">
            <a href="../index.php" class="text-xl sm:text-2xl font-bold">AI-Solutions</a>
            <button class="sm:hidden text-2xl focus:outline-none" id="menu-toggle">☰</button>
        </div>
        <ul class="hidden sm:flex flex-col sm:flex-row sm:space-x-6 space-y-2 sm:space-y-0 w-full sm:w-auto" id="nav-menu">
            <li><a href="../index.php#home" class="hover:text-blue-300 transition">Home</a></li>
            <li class="relative dropdown">
                <a href="../index.php#solutions" class="hover:text-blue-300 transition">Solutions</a>
                <div class="dropdown-menu absolute bg-blue-800 text-white rounded shadow-lg top-full left-0 w-full sm:w-48 z-20">
                    <a href="../all_solutions.php" class="block px-4 py-2 hover:bg-blue-700">All Solutions</a>
                    <a href="../solution_details.php?id=ai-virtual-assistant" class="block px-4 py-2 hover:bg-blue-700">AI Virtual Assistant</a>
                    <a href="../solution_details.php?id=prototyping-solutions" class="block px-4 py-2 hover:bg-blue-700">Prototyping Solutions</a>
                    <a href="../solution_details.php?id=custom-software" class="block px-4 py-2 hover:bg-blue-700">Custom Software</a>
                    <a href="../solution_details.php?id=predictive-analytics" class="block px-4 py-2 hover:bg-blue-700">Predictive Analytics</a>
                    <a href="../solution_details.php?id=workflow-automation" class="block px-4 py-2 hover:bg-blue-700">Workflow Automation</a>
                    <a href="../solution_details.php?id=ai-powered-chatbots" class="block px-4 py-2 hover:bg-blue-700">AI-Powered Chatbots</a>
                </div>
            </li>
            <li class="relative dropdown">
                <a href="../about.php" class="hover:text-blue-300 transition">About</a>
                <div class="dropdown-menu absolute bg-blue-800 text-white rounded shadow-lg top-full left-0 w-full sm:w-48 z-20">
                    <a href="../about.php#case-studies" class="block px-4 py-2 hover:bg-blue-700">Case Studies</a>
                    <a href="../about.php#feedback" class="block px-4 py-2 hover:bg-blue-700">Feedback</a>
                    <a href="blog.php" class="block px-4 py-2 hover:bg-blue-700">Blog</a>
                    <a href="articles.php" class="block px-4 py-2 hover:bg-blue-700">Articles</a>
                    <a href="events.php" class="block px-4 py-2 hover:bg-blue-700">Events</a>
                    <a href="resources.php" class="block px-4 py-2 hover:bg-blue-700">Resources</a>
                    <a href="careers.php" class="block px-4 py-2 hover:bg-blue-700">Careers</a>
                    <a href="faq.php" class="block px-4 py-2 hover:bg-blue-700">FAQ</a>
                </div>
            </li>
            <li><a href="../index.php#gallery" class="hover:text-blue-300 transition">Gallery</a></li>
            <li><a href="../index.php#contact" class="hover:text-blue-300 transition">Contact</a></li>
            <li><a href="../admin.php" class="hover:text-blue-300 transition">Admin</a></li>
        </ul>
    </div>
</nav>
<script>
    const menuToggle = document.getElementById('menu-toggle');
    const navMenu = document.getElementById('nav-menu');
    menuToggle.addEventListener('click', () => {
        navMenu.classList.toggle('hidden');
    });

    document.querySelectorAll('.dropdown').forEach(dropdown => {
        dropdown.addEventListener('click', () => {
            if (window.innerWidth <= 640) {
                const dropdownMenu = dropdown.querySelector('.dropdown-menu');
                dropdownMenu.classList.toggle('hidden');
            }
        });
    });

    document.querySelectorAll('.dropdown').forEach(dropdown => {
        dropdown.addEventListener('mouseenter', () => {
            if (window.innerWidth > 640) {
                dropdown.querySelector('.dropdown-menu').classList.remove('hidden');
            }
        });
        dropdown.addEventListener('mouseleave', () => {
            if (window.innerWidth > 640) {
                dropdown.querySelector('.dropdown-menu').classList.add('hidden');
            }
        });
    });
</script>

<section class="py-8 sm:py-16 bg-gray-100">
    <div class="container mx-auto px-4">
        <?php if ($article): ?>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center mb-6 sm:mb-8 text-gray-800"><?php echo htmlspecialchars($article['title']); ?></h2>
            <?php if ($article['image']): ?>
                <img src="../<?php echo htmlspecialchars($article['image']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="article-image mx-auto">
            <?php else: ?>
                <img src="https://via.placeholder.com/800x400?text=No+Image+Available" alt="No Image Available" class="article-image mx-auto">
            <?php endif; ?>
            <p class="text-gray-600 text-sm sm:text-base mb-4"><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
            <p class="text-gray-500 text-sm italic">Published on: <?php echo date('F j, Y', strtotime($article['created_at'])); ?></p>
        <?php else: ?>
            <p class="text-red-600 text-center">Article not found.</p>
        <?php endif; ?>
        <div class="text-center mt-6">
            <a href="articles.php" class="text-blue-600 hover:underline">Back to Articles</a>
        </div>
    </div>
</section>

<footer class="bg-blue-900 text-white py-6 mt-auto">
    <div class="container mx-auto px-4 text-center sm:text-left">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 py-4">
            <div>
                <h3 class="text-lg sm:text-xl font-semibold mb-4">Solutions</h3>
                <ul class="space-y-2">
                    <li><a href="../all_solutions.php" class="hover:text-blue-300 transition">All Solutions</a></li>
                    <li><a href="../solution_details.php?id=ai-virtual-assistant" class="hover:text-blue-300 transition">AI Virtual Assistant</a></li>
                    <li><a href="../solution_details.php?id=prototyping-solutions" class="hover:text-blue-300 transition">Prototyping Solutions</a></li>
                    <li><a href="../solution_details.php?id=custom-software" class="hover:text-blue-300 transition">Custom Software</a></li>
                    <li><a href="../solution_details.php?id=predictive-analytics" class="hover:text-blue-300 transition">Predictive Analytics</a></li>
                    <li><a href="../solution_details.php?id=workflow-automation" class="hover:text-blue-300 transition">Workflow Automation</a></li>
                    <li><a href="../solution_details.php?id=ai-powered-chatbots" class="hover:text-blue-300 transition">AI-Powered Chatbots</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-lg sm:text-xl font-semibold mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li><a href="../index.php#home" class="hover:text-blue-300 transition">Home</a></li>
                    <li><a href="../index.php#solutions" class="hover:text-blue-300 transition">Solutions</a></li>
                    <li><a href="../about.php" class="hover:text-blue-300 transition">About</a></li>
                    <li><a href="../index.php#gallery" class="hover:text-blue-300 transition">Gallery</a></li>
                    <li><a href="../index.php#contact" class="hover:text-blue-300 transition">Contact</a></li>
                    <li><a href="../admin.php" class="hover:text-blue-300 transition">Admin</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-lg sm:text-xl font-semibold mb-4">About Us</h3>
                <p class="text-sm sm:text-base text-gray-300">
                    AI-Solutions is a dynamic startup based in Sunderland, UK, dedicated to transforming industries with innovative AI-powered software. We empower businesses with cutting-edge solutions to enhance productivity and efficiency.
                </p>
            </div>
            <div>
                <h3 class="text-lg sm:text-xl font-semibold mb-4">Contact Us</h3>
                <p class="text-sm sm:text-base text-gray-300">Address: 123 Innovation Drive, Sunderland, UK</p>
                <p class="text-sm sm:text-base text-gray-300">Email: info@ai-solutions.com</p>
                <p class="text-sm sm:text-base text-gray-300">Phone: <?php echo '0' . rand(100, 999) . '-' . rand(100, 999) . '-' . rand(1000, 9999); ?></p>
                <p class="text-sm sm:text-base text-gray-300">Hours: Mon-Fri 9:00 AM - 5:00 PM (GMT)</p>
                <div class="mt-4 flex justify-center sm:justify-start space-x-4">
                    <a href="https://facebook.com/ai-solutions" target="_blank" class="hover:text-blue-300 transition">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M22.675 0H1.325C.593 0 0 .593 0 1.325v21.351C0 23.407.593 24 1.325 24h11.494V14.7h-3.126v-3.628h3.126v-2.686c0-3.102 1.894-4.788 4.662-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.714-1.795 1.763v2.313h3.587l-.467 3.628h-3.12V24h6.116c.732 0 1.325-.593 1.325-1.325V1.325C24 .593 23.407 0 22.675 0z"/>
                        </svg>
                    </a>
                    <a href="https://twitter.com/ai-solutions" target="_blank" class="hover:text-blue-300 transition">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-2.717 0-4.92 2.203-4.92 4.917 0 .386.045.762.127 1.124C7.691 8.094 4.066 6.13 1.64 3.161c-.427.732-.666 1.585-.666 2.475 0 1.71.87 3.213 2.188 4.096-.807-.026-1.566-.248-2.228-.616v.062c0 2.385 1.693 4.374 3.946 4.827-.413.111-.848.171-1.296.171-.314 0-.615-.03-.916-.086.631 1.953 2.445 3.377 4.604 3.417-1.68 1.319-3.809 2.105-6.102 2.105-.396 0-.788-.023-1.175-.068 2.187 1.405 4.788 2.224 7.581 2.224 9.078 0 14.04-7.514 14.04-14.04 0-.213-.005-.426-.014-.637.962-.695 1.797-1.562 2.457-2.549z"/>
                        </svg>
                    </a>
                    <a href="https://linkedin.com/company/ai-solutions" target="_blank" class="hover:text-blue-300 transition">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 0H5C2.239 0 0 2.239 0 5v14c0 2.761 2.239 5 5 5h14c2.761 0 5-2.239 5-5V5c0-2.761-2.239-5-5-5zM8 19H5V9h3v10zM6.5 7.5c-1.104 0-2-.896-2-2s.896-2 2-2 2 .896 2 2-.896 2-2 2zM19 19h-3v-5.342c0-1.392-.496-2.348-1.735-2.348-.943 0-1.505.641-1.752 1.253-.09.221-.145.531-.145.841V19h-3s.042-9 0-10h3v1.481c.389-.594 1.084-1.481 2.65-1.481 1.933 0 3.35 1.264 3.35 3.968V19z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
        <p class="text-sm sm:text-base mt-4">&copy; 2025 AI-Solutions. All rights reserved.</p>
        <div class="mt-2 flex flex-col sm:flex-row justify-center space-y-2 sm:space-y-0 sm:space-x-4">
            <a href="#" class="hover:text-blue-300 transition">Privacy Policy</a>
            <a href="#" class="hover:text-blue-300 transition">Terms of Service</a>
        </div>
    </div>
</footer>
</body>
</html>
<?php
$conn->close();
?>