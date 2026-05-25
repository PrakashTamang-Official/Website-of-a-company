<?php
require_once 'config/database.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle form submission for feedback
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
    header("Location: about.php#feedback");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - AI-Solutions</title>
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
                    <a href="../about_details/case_studies.php" class="block px-4 py-2 hover:bg-blue-700">Case Studies</a>
                    <a href="../about_details/feedback.php" class="block px-4 py-2 hover:bg-blue-700">Feedback</a>
                    <a href="../about_details/blog.php" class="block px-4 py-2 hover:bg-blue-700">Blog</a>
                    <a href="../about_details/articles.php" class="block px-4 py-2 hover:bg-blue-700">Articles</a>
                    <a href="../about_details/events.php" class="block px-4 py-2 hover:bg-blue-700">Events</a>
                    <a href="../about_details/resources.php" class="block px-4 py-2 hover:bg-blue-700">Resources</a>
                    <a href="../about_details/careers.php" class="block px-4 py-2 hover:bg-blue-700">Careers</a>
                    <a href="../about_details/faq.php" class="block px-4 py-2 hover:bg-blue-700">FAQ</a>
                </div>
            </li>
            <li><a href="../index.php#gallery" class="hover:text-blue-300 transition">Gallery</a></li>
            <li><a href="../index.php#contact" class="hover:text-blue-300 transition">Contact</a></li>
            <li><a href="../admin.php" class="hover:text-blue-300 transition">Admin</a></li>
        </ul>
    </div>
</nav>
<script>
    // Toggle mobile menu
    const menuToggle = document.getElementById('menu-toggle');
    const navMenu = document.getElementById('nav-menu');
    menuToggle.addEventListener('click', () => {
        navMenu.classList.toggle('hidden');
    });

    // Toggle dropdown on mobile
    document.querySelectorAll('.dropdown').forEach(dropdown => {
        dropdown.addEventListener('click', () => {
            if (window.innerWidth <= 640) {
                const dropdownMenu = dropdown.querySelector('.dropdown-menu');
                dropdownMenu.classList.toggle('hidden');
            }
        });
    });

    // Ensure dropdowns are accessible on hover for desktop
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

<section id="about" class="py-8 sm:py-16 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center mb-6 sm:mb-8 text-gray-800">About AI-Solutions</h2>
        <div class="flex flex-col items-center">
            <img src="https://api.logo.com/api/v2/images?design=lg_xCPP58VXps2VyE4rO4&u=207775d21bb9e7fe68fa25654cd46683d3cab05085889d4d1271770fc8e24f54&width=1600&height=900&margins=300&fit=contain&format=webp&quality=60&tightBounds=true" alt="AI-Solutions Team" class="w-full max-h-64 sm:max-h-80 object-contain rounded-lg mb-6">
            <p class="text-sm sm:text-base md:text-lg text-gray-600 text-center max-w-3xl">
                Based in Sunderland, AI-Solutions is a dynamic start-up dedicated to transforming industries through the power of artificial intelligence. Our passionate team of innovators, engineers, and data scientists is committed to delivering cutting-edge software solutions that enhance the digital employee experience. We specialize in creating AI-driven tools that streamline workflows, boost productivity, and empower businesses to thrive in a rapidly evolving digital landscape. From healthcare to finance and manufacturing, our solutions are tailored to meet the unique challenges of each industry, driving efficiency and innovation. At AI-Solutions, our vision is to redefine how organizations leverage technology, fostering smarter, more connected workplaces with a focus on scalability, security, and user-centric design.
            </p>
        </div>
    </div>

    <section id="case-studies" class="py-8 sm:py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Case Studies</h2>
            <p class="text-center mb-6 sm:mb-8 text-gray-600 text-sm sm:text-base">Explore how we've helped industries innovate with AI-driven solutions.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-8">
                <?php
                $result = $conn->query("SELECT * FROM case_studies LIMIT 2");
                if ($result === false) {
                    echo '<p class="text-red-600 text-center">Error: Could not retrieve case studies. Error: ' . $conn->error . '</p>';
                } elseif ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition">';
                        echo '<h3 class="text-lg sm:text-xl font-semibold mb-4"><a href="about_details/case_study_detail.php?id=' . $row['id'] . '" class="text-blue-600 hover:underline">' . htmlspecialchars($row['title']) . '</a></h3>';
                        echo '<p class="text-gray-600 text-sm sm:text-base">' . nl2br(htmlspecialchars(substr($row['content'], 0, 200))) . '...</p>';
                        echo '</div>';
                    }
                } else {
                    echo '<p class="text-gray-600 text-center">No case studies available.</p>';
                }
                ?>
            </div>
        </div>
    </section>

    <section id="feedback" class="py-8 sm:py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Customer Feedback</h2>
            <div class="bg-white p-6 rounded-lg shadow-lg mb-8">
                <h3 class="text-lg sm:text-xl font-semibold mb-4">Leave Your Feedback</h3>
                <form method="POST" action="about.php#feedback" class="space-y-4">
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

            <div class="slideshow">
                <?php
                $result = $conn->query("SELECT * FROM feedback WHERE approved = 1 LIMIT 3");
                if ($result === false) {
                    echo '<p class="text-red-600 text-center">Error: Could not retrieve feedback. Error: ' . $conn->error . '</p>';
                } elseif ($result->num_rows > 0) {
                    $index = 0;
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="slide' . ($index === 0 ? ' active' : '') . '">';
                        echo '<p class="italic text-gray-600 text-sm sm:text-base">"'. htmlspecialchars($row['quote']) . '"</p>';
                        echo '<p class="mt-2 font-semibold text-gray-800 text-sm sm:text-base">' . htmlspecialchars($row['name']) . ', ' . htmlspecialchars($row['company']) . '</p>';
                        echo '<p class="rating">' . str_repeat('★', $row['rating']) . str_repeat('☆', 5 - $row['rating']) . '</p>';
                        echo '</div>';
                        $index++;
                    }
                } else {
                    echo '<p class="text-gray-600 text-center">No approved feedback available.</p>';
                }
                ?>
            </div>
        </div>
    </section>

    <section id="articles" class="py-8 sm:py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Articles</h2>
            <p class="text-center mb-6 sm:mb-8 text-gray-600 text-sm sm:text-base">Explore in-depth articles on AI advancements and industry insights.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-8">
                <?php
                $result = $conn->query("SELECT * FROM articles LIMIT 2");
                if ($result === false) {
                    echo '<p class="text-red-600 text-center">Error: Could not retrieve articles. Error: ' . $conn->error . '</p>';
                } elseif ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition">';
                        echo '<h3 class="text-lg sm:text-xl font-semibold mb-4"><a href="about_details/article_detail.php?id=' . $row['id'] . '" class="text-blue-600 hover:underline">' . htmlspecialchars($row['title']) . '</a></h3>';
                        echo '<p class="text-gray-600 text-sm sm:text-base">' . nl2br(htmlspecialchars(substr($row['content'], 0, 200))) . '...</p>';
                        echo '</div>';
                    }
                } else {
                    echo '<p class="text-gray-600 text-center">No articles available.</p>';
                }
                ?>
            </div>
            <div class="text-center mt-6">
                <a href="about_details/articles.php" class="text-blue-600 hover:underline">View All Articles</a>
            </div>
        </div>
    </section>

    <section id="blog" class="py-8 sm:py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Blog</h2>
            <p class="text-center mb-6 sm:mb-8 text-gray-600 text-sm sm:text-base">Stay updated with the latest AI trends and company news.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-8">
                <?php
                $result = $conn->query("SELECT * FROM blog LIMIT 2");
                if ($result === false) {
                    echo '<p class="text-red-600 text-center">Error: Could not retrieve blog posts. Error: ' . $conn->error . '</p>';
                } elseif ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition">';
                        echo '<h3 class="text-lg sm:text-xl font-semibold mb-4"><a href="about_details/blog_detail.php?id=' . $row['id'] . '" class="text-blue-600 hover:underline">' . htmlspecialchars($row['title']) . '</a></h3>';
                        echo '<p class="text-gray-600 text-sm sm:text-base">' . nl2br(htmlspecialchars(substr($row['content'], 0, 200))) . '...</p>';
                        echo '</div>';
                    }
                } else {
                    echo '<p class="text-gray-600 text-center">No blog posts available.</p>';
                }
                ?>
            </div>
        </div>
    </section>

    <section id="events" class="py-8 sm:py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Events Calendar</h2>
            <p class="text-center mb-6 sm:mb-8 text-gray-600 text-sm sm:text-base">Join us at upcoming events and webinars.</p>
            <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg">
                <ul class="list-disc pl-6 text-gray-600 text-sm sm:text-base">
                    <?php
                    $result = $conn->query("SELECT * FROM events ORDER BY date ASC LIMIT 3");
                    if ($result === false) {
                        echo '<p class="text-red-600 text-center">Error: Could not retrieve events. Error: ' . $conn->error . '</p>';
                    } elseif ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<li><a href="about_details/event_detail.php?id=' . $row['id'] . '" class="text-blue-600 hover:underline">' . htmlspecialchars($row['title']) . ' - ' . htmlspecialchars($row['date']) . '</a>: ' . nl2br(htmlspecialchars($row['description'])) . '</li>';
                        }
                    } else {
                        echo '<p class="text-gray-600 text-center">No events available.</p>';
                    }
                    ?>
                </ul>
            </div>
        </div>
    </section>

    <section id="resources" class="py-8 sm:py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Resources</h2>
            <p class="text-center mb-6 sm:mb-8 text-gray-600 text-sm sm:text-base">Download our whitepapers and guides.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-8">
                <?php
                $result = $conn->query("SELECT * FROM resources LIMIT 2");
                if ($result === false) {
                    echo '<p class="text-red-600 text-center">Error: Could not retrieve resources. Error: ' . $conn->error . '</p>';
                } elseif ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition">';
                        echo '<h3 class="text-lg sm:text-xl font-semibold mb-4"><a href="about_details/resource_detail.php?id=' . $row['id'] . '" class="text-blue-600 hover:underline">' . htmlspecialchars($row['title']) . '</a></h3>';
                        echo '<p class="text-gray-600 text-sm sm:text-base">' . nl2br(htmlspecialchars($row['description'])) . '</p>';
                        if ($row['file_url']) {
                            echo '<a href="' . htmlspecialchars($row['file_url']) . '" class="text-blue-600 hover:underline mt-2 inline-block">Download</a>';
                        }
                        echo '</div>';
                    }
                } else {
                    echo '<p class="text-gray-600 text-center">No resources available.</p>';
                }
                ?>
            </div>
        </div>
    </section>

    <section id="careers" class="py-8 sm:py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Careers</h2>
            <p class="text-center mb-6 sm:mb-8 text-gray-600 text-sm sm:text-base">Join our team to shape the future of AI.</p>
            <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg">
                <h3 class="text-lg sm:text-xl font-semibold mb-4">Open Positions</h3>
                <ul class="list-disc pl-6 text-gray-600 text-sm sm:text-base">
                    <?php
                    $result = $conn->query("SELECT * FROM careers LIMIT 2");
                    if ($result === false) {
                        echo '<p class="text-red-600 text-center">Error: Could not retrieve careers. Error: ' . $conn->error . '</p>';
                    } elseif ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<li><a href="about_details/career_detail.php?id=' . $row['id'] . '" class="text-blue-600 hover:underline">' . htmlspecialchars($row['title']) . ' - ' . htmlspecialchars($row['location']) . '</a></li>';
                        }
                    } else {
                        echo '<p class="text-gray-600 text-center">No open positions available.</p>';
                    }
                    ?>
                </ul>
                <a href="#contact" class="text-blue-600 hover:underline mt-4 inline-block">Apply Now</a>
            </div>
        </div>
    </section>

    <section id="faq" class="py-8 sm:py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-center mb-6 sm:mb-8 text-gray-800">FAQ</h2>
            <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg">
                <?php
                $result = $conn->query("SELECT * FROM faq LIMIT 2");
                if ($result === false) {
                    echo '<p class="text-red-600 text-center">Error: Could not retrieve FAQs. Error: ' . $conn->error . '</p>';
                } elseif ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<h3 class="text-lg sm:text-xl font-semibold mb-4">' . htmlspecialchars($row['question']) . '</h3>';
                        echo '<p class="text-gray-600 text-sm sm:text-base">' . nl2br(htmlspecialchars($row['answer'])) . '</p>';
                    }
                } else {
                    echo '<p class="text-gray-600 text-center">No FAQs available.</p>';
                }
                ?>
            </div>
        </div>
    </section>
</section>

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
<?php
$conn->close();
?>