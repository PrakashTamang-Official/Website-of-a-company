<?php
require_once 'config/database.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Generate a random captcha string if not set
if (!isset($_SESSION['captcha'])) {
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*';
    $captcha = '';
    for ($i = 0; $i < 6; $i++) {
        $captcha .= $characters[rand(0, strlen($characters) - 1)];
    }
    $_SESSION['captcha'] = $captcha;
}

// Handle feedback submission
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
    header("Location: index.php#feedback");
    exit();
}

// Handle contact form submission with server-side captcha validation as backup
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['contact_submit'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $company = $conn->real_escape_string($_POST['company']);
    $country = $conn->real_escape_string($_POST['country']);
    $job_title = $conn->real_escape_string($_POST['job_title']);
    $job_details = $conn->real_escape_string($_POST['job_details']);
    $captcha_input = trim($_POST['captcha'] ?? '');

    if (strtoupper($captcha_input) !== strtoupper($_SESSION['captcha'])) {
        $_SESSION['contact_error'] = "Invalid captcha. Please try again.";
        header("Location: index.php#contact");
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO inquiries (name, email, phone, company, country, job_title, job_details, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
    if ($stmt === false) {
        $_SESSION['contact_error'] = "Error submitting inquiry. Database error occurred.";
        header("Location: index.php#contact");
        exit();
    }
    $stmt->bind_param("sssssss", $name, $email, $phone, $company, $country, $job_title, $job_details);
    if ($stmt->execute()) {
        $_SESSION['contact_success'] = "Details submitted successfully!";
        unset($_SESSION['captcha']);
    } else {
        $_SESSION['contact_error'] = "Error submitting inquiry. Please try again.";
    }
    $stmt->close();
    header("Location: index.php#contact");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI-Solutions</title>
    <link rel="shortcut icon" href="images/LOGOO.png" type="image/png">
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
        .message {
            display: none;
            padding: 1rem;
            border-radius: 0.375rem;
            margin-top: 1rem;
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
        .captcha-container {
            display: flex;
            gap: 2px;
            align-items: center;
        }
        .captcha-text {
            background-color: #f3f4f6;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-weight: bold;
            color: #1f2937;
        }
        .refresh-btn {
            background-color: #3b82f6;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .refresh-btn:hover {
            background-color: #2563eb;
        }
    </style>
</head>
<body class="flex flex-col min-h-screen">
<nav class="bg-blue-900 text-white p-4 sticky top-0 z-10 shadow-lg">
    <div class="container mx-auto flex flex-col sm:flex-row justify-between items-center">
        <div class="flex justify-between items-center w-full sm:w-auto">
            <h1 class="text-xl sm:text-2xl font-bold">AI-Solutions</h1>
            <button class="sm:hidden text-2xl focus:outline-none" id="menu-toggle">☰</button>
        </div>
        <ul class="hidden sm:flex flex-col sm:flex-row sm:space-x-6 space-y-2 sm:space-y-0 w-full sm:w-auto" id="nav-menu">
            <li><a href="#home" class="hover:text-blue-300 transition">Home</a></li>
            <li class="relative dropdown">
                <a href="#solutions" class="hover:text-blue-300 transition">Solutions</a>
                <div class="dropdown-menu absolute bg-blue-800 text-white rounded shadow-lg top-full left-0 w-full sm:w-48 z-20">
                    <a href="all_solutions.php" class="block px-4 py-2 hover:bg-blue-700">All Solutions</a>
                    <a href="solution_details.php?id=ai-virtual-assistant" class="block px-4 py-2 hover:bg-blue-700">AI Virtual Assistant</a>
                    <a href="solution_details.php?id=prototyping-solutions" class="block px-4 py-2 hover:bg-blue-700">Prototyping Solutions</a>
                    <a href="solution_details.php?id=custom-software" class="block px-4 py-2 hover:bg-blue-700">Custom Software</a>
                    <a href="solution_details.php?id=predictive-analytics" class="block px-4 py-2 hover:bg-blue-700">Predictive Analytics</a>
                    <a href="solution_details.php?id=workflow-automation" class="block px-4 py-2 hover:bg-blue-700">Workflow Automation</a>
                    <a href="solution_details.php?id=ai-powered-chatbots" class="block px-4 py-2 hover:bg-blue-700">AI-Powered Chatbots</a>
                </div>
            </li>
            <li class="relative dropdown">
                <a href="#about" class="hover:text-blue-300 transition">About</a>
                <div class="dropdown-menu absolute bg-blue-800 text-white rounded shadow-lg top-full left-0 w-full sm:w-48 z-20">
                    <a href="#case-studies" class="block px-4 py-2 hover:bg-blue-700">Case Studies</a>
                    <a href="#feedback" class="block px-4 py-2 hover:bg-blue-700">Feedback</a>
                    <a href="about_details/blog.php" class="block px-4 py-2 hover:bg-blue-700">Blog</a>
                    <a href="about_details/articles.php" class="block px-4 py-2 hover:bg-blue-700">Articles</a>
                    <a href="about_details/events.php" class="block px-4 py-2 hover:bg-blue-700">Events</a>
                    <a href="about_details/resources.php" class="block px-4 py-2 hover:bg-blue-700">Resources</a>
                    <a href="about_details/careers.php" class="block px-4 py-2 hover:bg-blue-700">Careers</a>
                    <a href="about_details/faq.php" class="block px-4 py-2 hover:bg-blue-700">FAQ</a>
                </div>
            </li>
            <li><a href="#gallery" class="hover:text-blue-300 transition">Gallery</a></li>
            <li><a href="#contact" class="hover:text-blue-300 transition">Contact</a></li>
            <li><a href="admin.php" class="hover:text-blue-300 transition">Admin</a></li>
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

<section id="home" class="relative h-screen bg-cover bg-center" style="background-image: url('https://cdn.livewebinar.com/site/img/marketing/blog/assets-new/unleashing-the-power-of-interconnected-ai-driving-2023-11-27-04-49-32-utc-min%402x.jpg');">
    <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
        <div class="text-center text-white px-4">
            <h2 class="text-2xl sm:text-3xl md:text-5xl font-bold mb-4">Welcome to AI-Solutions</h2>
            <p class="text-base sm:text-lg md:text-xl mb-6">Innovating the digital employee experience with AI-powered solutions.</p>
            <a href="#contact" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 sm:px-8 sm:py-3 rounded-full hover:from-blue-700 hover:to-indigo-700 transition">Request a Demo</a>
        </div>
    </div>
</section>

<section id="solutions" class="py-8 sm:py-16 bg-gray-100">
    <div class="container mx-auto px-4">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Our Software Solutions</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition cursor-pointer" data-id="ai-virtual-assistant">
                <img src="https://cdn.sanity.io/images/ouyrhai6/production/f9b83404e1d1c4b2101ecdce968562ecd0680beb-1536x1024.png" alt="AI Virtual Assistant" class="w-full h-40 sm:h-48 object-cover rounded-t-lg mb-4">
                <h3 class="text-lg sm:text-xl font-semibold mb-4">AI Virtual Assistant</h3>
                <p class="text-sm sm:text-base">Our AI-powered virtual assistant responds to user inquiries, streamlining workflows and boosting productivity.</p>
                <div class="details hidden mt-4 text-sm sm:text-base text-gray-600">
                    <p>Our AI Virtual Assistant leverages natural language processing to handle customer inquiries, automate routine tasks, and integrate with existing systems. It supports multiple languages, learns from interactions, and reduces response times by up to 40%. Ideal for businesses seeking to enhance customer service and employee efficiency.</p>
                    <a href="solution_details.php?id=ai-virtual-assistant" class="mt-4 inline-block bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition text-sm sm:text-base">More Details</a>
                </div>
            </div>
            <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition cursor-pointer" data-id="prototyping-solutions">
                <img src="https://images.unsplash.com/photo-1516321497487-e288fb19713f?q=80&w=1920" alt="Prototyping Solutions" class="w-full h-40 sm:h-48 object-cover rounded-t-lg mb-4">
                <h3 class="text-lg sm:text-xl font-semibold mb-4">Prototyping Solutions</h3>
                <p class="text-sm sm:text-base">Affordable, AI-driven prototyping tools to accelerate design and innovation processes.</p>
                <div class="details hidden mt-4 text-sm sm:text-base text-gray-600">
                    <p>Our Prototyping Solutions use AI to create interactive, high-fidelity prototypes in hours instead of days. With real-time collaboration features, teams can iterate designs quickly, test user flows, and integrate feedback seamlessly. Perfect for startups and enterprises aiming to bring products to market faster.</p>
                    <a href="solution_details.php?id=prototyping-solutions" class="mt-4 inline-block bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition text-sm sm:text-base">More Details</a>
                </div>
            </div>
            <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition cursor-pointer" data-id="custom-software">
                <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?q=80&w=1920" alt="Custom Software" class="w-full h-40 sm:h-48 object-cover rounded-t-lg mb-4">
                <h3 class="text-lg sm:text-xl font-semibold mb-4">Custom Software</h3>
                <p class="text-sm sm:text-base">Tailored solutions to address industry-specific challenges, powered by advanced AI algorithms.</p>
                <div class="details hidden mt-4 text-sm sm:text-base text-gray-600">
                    <p>Our Custom Software solutions are built to meet unique business needs, from supply chain optimization to customer relationship management. Using AI-driven analytics and modular architecture, we deliver scalable, secure, and efficient software that integrates with your existing infrastructure.</p>
                    <a href="solution_details.php?id=custom-software" class="mt-4 inline-block bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition text-sm sm:text-base">More Details</a>
                </div>
            </div>
            <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition cursor-pointer" data-id="predictive-analytics">
                <img src="https://www.datarails.com/wp-content/uploads/2024/08/Blue-Minimalist-E-Commerce-Analytics-Graph.png" alt="Predictive Analytics" class="w-full h-40 sm:h-48 object-cover rounded-t-lg mb-4">
                <h3 class="text-lg sm:text-xl font-semibold mb-4">Predictive Analytics</h3>
                <p class="text-sm sm:text-base">Harness AI to predict trends and optimize decision-making with data-driven insights.</p>
                <div class="details hidden mt-4 text-sm sm:text-base text-gray-600">
                    <p>Our Predictive Analytics platform uses machine learning to analyze historical data and forecast trends, from customer behavior to equipment maintenance schedules. It empowers businesses with actionable insights, reducing costs and improving strategic planning with up to 90% accuracy in predictions.</p>
                    <a href="solution_details.php?id=predictive-analytics" class="mt-4 inline-block bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition text-sm sm:text-base">More Details</a>
                </div>
            </div>
            <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition cursor-pointer" data-id="workflow-automation">
                <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?q=80&w=1920" alt="Workflow Automation" class="w-full h-40 sm:h-48 object-cover rounded-t-lg mb-4">
                <h3 class="text-lg sm:text-xl font-semibold mb-4">Workflow Automation</h3>
                <p class="text-sm sm:text-base">Automate repetitive tasks to enhance efficiency and free up employee time.</p>
                <div class="details hidden mt-4 text-sm sm:text-base text-gray-600">
                    <p>Our Workflow Automation tools use AI to streamline repetitive tasks such as data entry, scheduling, and reporting. By integrating with existing systems, it reduces manual work by up to 50%, allowing employees to focus on high-value tasks and improving overall operational efficiency.</p>
                    <a href="solution_details.php?id=workflow-automation" class="mt-4 inline-block bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition text-sm sm:text-base">More Details</a>
                </div>
            </div>
            <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition cursor-pointer" data-id="ai-powered-chatbots">
                <img src="https://www.chatbot.com/home__deliver-ai.8e66d1b484a2e9fb002fb04db28d22dd07c0eb54e8d1dae00d12be5bc093b391.png" alt="AI-Powered Chatbots" class="w-full h-40 sm:h-48 object-cover rounded-t-lg mb-4">
                <h3 class="text-lg sm:text-xl font-semibold mb-4">AI-Powered Chatbots</h3>
                <p class="text-sm sm:text-base">Engage customers with intelligent, 24/7 chatbots for support and sales.</p>
                <div class="details hidden mt-4 text-sm sm:text-base text-gray-600">
                    <p>Our AI-Powered Chatbots provide round-the-clock customer support, handling inquiries, processing orders, and escalating complex issues to human agents. With natural language understanding, they improve customer satisfaction by 30% and reduce support costs by automating up to 70% of interactions.</p>
                    <a href="solution_details.php?id=ai-powered-chatbots" class="mt-4 inline-block bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition text-sm sm:text-base">More Details</a>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.querySelectorAll('.grid > div').forEach(card => {
            card.addEventListener('click', (e) => {
                if (e.target.tagName === 'A') return;
                const details = card.querySelector('.details');
                const isHidden = details.classList.contains('hidden');
                document.querySelectorAll('.details').forEach(d => d.classList.add('hidden'));
                if (isHidden) {
                    details.classList.remove('hidden');
                } else {
                    details.classList.add('hidden');
                }
            });
        });
    </script>
</section>

<section id="about" class="py-8 sm:py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center mb-6 sm:mb-8 text-gray-800">About AI-Solutions</h2>
        <div class="flex flex-col items-center">
            <img src="https://api.logo.com/api/v2/images?design=lg_xCPP58VXps2VyE4rO4&u=207775d21bb9e7fe68fa25654cd46683d3cab05085889d4d1271770fc8e24f54&width=1600&height=900&margins=300&fit=contain&format=webp&quality=60&tightBounds=true" alt="AI-Solutions Team" class="w-full max-h-64 sm:max-h-80 object-contain rounded-lg mb-6">
            <p class="text-sm sm:text-base md:text-lg text-gray-600 text-center max-w-3xl">
                Based in Sunderland, AI-Solutions is a dynamic start-up dedicated to transforming industries through the power of artificial intelligence. Our passionate team of innovators, engineers, and data scientists is committed to delivering cutting-edge software solutions that enhance the digital employee experience. We specialize in creating AI-driven tools that streamline workflows, boost productivity, and empower businesses to thrive in a rapidly evolving digital landscape. From healthcare to finance and manufacturing, our solutions are tailored to meet the unique challenges of each industry, driving efficiency and innovation. At AI-Solutions, our vision is to redefine how organizations leverage technology, fostering smarter, more connected workplaces with a focus on scalability, security, and user-centric design.
            </p>
        </div>

        <section id="case-studies" class="py-8 sm:py-16 bg-gray-100 mt-8">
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

        <section id="feedback" class="py-8 sm:py-16 mt-8">
            <div class="container mx-auto px-4">
                <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Customer Feedback</h2>
                <div class="bg-white p-6 rounded-lg shadow-lg mb-8">
                    <h3 class="text-lg sm:text-xl font-semibold mb-4">Leave Your Feedback</h3>
                    <form method="POST" action="index.php#feedback" class="space-y-4">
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
        <div class="text-center mt-6">
            <a href="about_details/blog.php" class="text-blue-600 hover:underline">View All Blog Posts</a>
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
            <a href="about_details/careers.php" class="text-blue-600 hover:underline mt-4 inline-block">View All Open Positions</a>
        </div>
    </div>
</section>

<section id="events" class="py-8 sm:py-16 bg-gray-100">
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
            <a href="about_details/events.php" class="text-blue-600 hover:underline mt-4 inline-block">View All Events</a>
        </div>
    </div>
</section>

<section id="faq" class="py-8 sm:py-16">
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
            <a href="about_details/faq.php" class="text-blue-600 hover:underline mt-4 inline-block">View All FAQs</a>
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
        <div class="text-center mt-6">
            <a href="about_details/resources.php" class="text-blue-600 hover:underline">View All Resources</a>
        </div>
    </div>
</section>

<section id="gallery" class="py-8 sm:py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Photo Galleries</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            <?php
            $result = $conn->query("SELECT * FROM galleries LIMIT 3");
            if ($result === false) {
                echo '<p class="text-red-600 text-center">Error: Could not retrieve galleries. Error: ' . $conn->error . '</p>';
            } elseif ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition">';
                    echo '<h3 class="text-lg sm:text-xl font-semibold mb-4"><a href="about_details/gallery_detail.php?id=' . $row['id'] . '" class="text-blue-600 hover:underline">' . htmlspecialchars($row['title']) . '</a></h3>';
                    echo '<p class="text-gray-600 text-sm sm:text-base">' . nl2br(htmlspecialchars($row['description'])) . '</p>';
                    $gallery_id = $row['id'];
                    $photos_result = $conn->query("SELECT * FROM photos WHERE gallery_id=$gallery_id LIMIT 1");
                    if ($photos_result && $photo = $photos_result->fetch_assoc()) {
                        echo '<div class="mt-4">';
                        echo '<img src="' . htmlspecialchars($photo['photo_url']) . '" alt="Gallery Photo" class="w-full h-40 sm:h-48 object-cover rounded">';
                        echo '</div>';
                    } else {
                        echo '<div class="mt-4">';
                        echo '<img src="https://images.unsplash.com/photo-1516321497487-e288fb19713f?q=80&w=1920" alt="Placeholder Gallery Photo" class="w-full h-40 sm:h-48 object-cover rounded">';
                        echo '</div>';
                    }
                    echo '</div>';
                }
            } else {
                echo '<p class="text-gray-600 text-center">No galleries available.</p>';
            }
            ?>
        </div>
        <div class="text-center mt-6">
            <a href="sections/gallery.php" class="text-blue-600 hover:underline">View All Galleries</a>
        </div>
    </div>
</section>

<section id="contact" class="py-8 sm:py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Contact Us</h2>
        <form id="contactForm" method="POST" class="max-w-lg mx-auto bg-white p-6 sm:p-8 rounded-lg shadow-lg">
            <div class="mb-4 sm:mb-6">
                <label class="block text-gray-700 font-medium text-sm sm:text-base">Name</label>
                <input type="text" name="name" required class="w-full p-2 sm:p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4 sm:mb-6">
                <label class="block text-gray-700 font-medium text-sm sm:text-base">Email</label>
                <input type="email" name="email" required class="w-full p-2 sm:p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4 sm:mb-6">
                <label class="block text-gray-700 font-medium text-sm sm:text-base">Phone Number</label>
                <input type="tel" name="phone" required class="w-full p-2 sm:p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4 sm:mb-6">
                <label class="block text-gray-700 font-medium text-sm sm:text-base">Company Name</label>
                <input type="text" name="company" required class="w-full p-2 sm:p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4 sm:mb-6">
                <label class="block text-gray-700 font-medium text-sm sm:text-base">Country</label>
                <input type="text" name="country" required class="w-full p-2 sm:p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4 sm:mb-6">
                <label class="block text-gray-700 font-medium text-sm sm:text-base">Job Title</label>
                <input type="text" name="job_title" required class="w-full p-2 sm:p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4 sm:mb-6">
                <label class="block text-gray-700 font-medium text-sm sm:text-base">Job Details</label>
                <textarea name="job_details" required class="w-full p-2 sm:p-3 border rounded h-24 sm:h-32 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            <div class="mb-4 sm:mb-6">
                <label class="block text-gray-700 font-medium text-sm sm:text-base">Captcha</label>
                <div class="captcha-container flex items-center space-x-4">
                    <span class="captcha-text p-2 bg-gray-200 rounded"><?php echo htmlspecialchars($_SESSION['captcha']); ?></span>
                    <input type="text" id="captchaInput" name="captcha" required class="w-full p-2 sm:p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter the captcha">
                    <button type="button" id="refreshCaptcha" class="refresh-btn">Refresh</button>
                </div>
                <div id="captchaError" class="message error-message"></div>
            </div>
            <button type="submit" name="contact_submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 sm:py-3 rounded hover:from-blue-700 hover:to-indigo-700 transition">Submit</button>
            <div id="contactMessage" class="message"></div>
        </form>
    </div>
</section>

<?php
// Generate a random 10-digit phone number
$randomPhone = '0' . rand(100, 999) . '-' . rand(100, 999) . '-' . rand(1000, 9999);
?>

<footer class="bg-blue-900 text-white py-6 mt-auto">
    <div class="container mx-auto px-4 text-center sm:text-left">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 py-4">
            <div>
                <h3 class="text-lg sm:text-xl font-semibold mb-4">Solutions</h3>
                <ul class="space-y-2">
                    <li><a href="./all_solutions.php" class="hover:text-blue-300 transition">All Solutions</a></li>
                    <li><a href="./solution_details.php?id=ai-virtual-assistant" class="hover:text-blue-300 transition">AI Virtual Assistant</a></li>
                    <li><a href="./solution_details.php?id=prototyping-solutions" class="hover:text-blue-300 transition">Prototyping Solutions</a></li>
                    <li><a href="./solution_details.php?id=custom-software" class="hover:text-blue-300 transition">Custom Software</a></li>
                    <li><a href="./solution_details.php?id=predictive-analytics" class="hover:text-blue-300 transition">Predictive Analytics</a></li>
                    <li><a href="./solution_details.php?id=workflow-automation" class="hover:text-blue-300 transition">Workflow Automation</a></li>
                    <li><a href="./solution_details.php?id=ai-powered-chatbots" class="hover:text-blue-300 transition">AI-Powered Chatbots</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-lg sm:text-xl font-semibold mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li><a href="./index.php#home" class="hover:text-blue-300 transition">Home</a></li>
                    <li><a href="./index.php#solutions" class="hover:text-blue-300 transition">Solutions</a></li>
                    <li><a href="./about.php" class="hover:text-blue-300 transition">About</a></li>
                    <li><a href="./index.php#gallery" class="hover:text-blue-300 transition">Gallery</a></li>
                    <li><a href="./index.php#contact" class="hover:text-blue-300 transition">Contact</a></li>
                    <li><a href="./admin.php" class="hover:text-blue-300 transition">Admin</a></li>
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
                <p class="text-sm sm:text-base text-gray-300">Phone: <?php echo $randomPhone; ?></p>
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
        setTimeout(showSlides, 5000);
    }
    if (slides.length > 0) {
        showSlides();
    }

    let currentCaptcha = '<?php echo $_SESSION['captcha']; ?>'.trim();

    document.getElementById('contactForm').addEventListener('submit', function(event) {
        const captchaInput = document.getElementById('captchaInput').value.trim();
        const captchaError = document.getElementById('captchaError');
        const contactMessage = document.getElementById('contactMessage');

        captchaError.style.display = 'none';
        contactMessage.style.display = 'none';

        if (!captchaInput || captchaInput.toUpperCase() !== currentCaptcha.toUpperCase()) {
            event.preventDefault();
            captchaError.textContent = 'Invalid captcha. Please enter the correct characters.';
            captchaError.classList.add('error-message');
            captchaError.classList.remove('success-message');
            captchaError.style.display = 'block';
            setTimeout(() => {
                captchaError.style.display = 'none';
            }, 5000);
            return;
        }
    });

    document.getElementById('refreshCaptcha').addEventListener('click', () => {
        fetch('refresh_captcha.php')
            .then(response => response.json())
            .then(data => {
                document.querySelector('.captcha-text').textContent = data.captcha;
                currentCaptcha = data.captcha;
                document.getElementById('captchaInput').value = '';
                document.getElementById('captchaError').style.display = 'none';
            })
            .catch(error => {
                console.error('Error refreshing captcha:', error);
                document.getElementById('captchaError').textContent = 'Error refreshing captcha. Please try again.';
                document.getElementById('captchaError').classList.add('error-message');
                document.getElementById('captchaError').classList.remove('success-message');
                document.getElementById('captchaError').style.display = 'block';
                setTimeout(() => {
                    document.getElementById('captchaError').style.display = 'none';
                }, 5000);
            });
    });

    window.addEventListener('load', () => {
        const contactMessage = document.getElementById('contactMessage');
        const captchaError = document.getElementById('captchaError');

        if ('<?php echo isset($_SESSION['contact_success']) ? $_SESSION['contact_success'] : ''; ?>') {
            contactMessage.textContent = '<?php echo isset($_SESSION['contact_success']) ? htmlspecialchars($_SESSION['contact_success']) : ''; ?>';
            contactMessage.classList.add('success-message');
            contactMessage.classList.remove('error-message');
            contactMessage.style.display = 'block';
            setTimeout(() => {
                contactMessage.style.display = 'none';
                <?php unset($_SESSION['contact_success']); ?>
            }, 5000);
        }

        if ('<?php echo isset($_SESSION['contact_error']) ? htmlspecialchars($_SESSION['contact_error']) : ''; ?>') {
            contactMessage.textContent = '<?php echo isset($_SESSION['contact_error']) ? htmlspecialchars($_SESSION['contact_error']) : ''; ?>';
            contactMessage.classList.add('error-message');
            contactMessage.classList.remove('success-message');
            contactMessage.style.display = 'block';
            setTimeout(() => {
                contactMessage.style.display = 'none';
                <?php unset($_SESSION['contact_error']); ?>
            }, 5000);
        }

        if ('<?php echo isset($_SESSION['feedback_success']) ? $_SESSION['feedback_success'] : ''; ?>') {
            alert('<?php echo isset($_SESSION['feedback_success']) ? addslashes($_SESSION['feedback_success']) : ''; ?>');
            <?php unset($_SESSION['feedback_success']); ?>
        }
        if ('<?php echo isset($_SESSION['feedback_error']) ? $_SESSION['feedback_error'] : ''; ?>') {
            alert('<?php echo isset($_SESSION['feedback_error']) ? addslashes($_SESSION['feedback_error']) : ''; ?>');
            <?php unset($_SESSION['feedback_error']); ?>
        }
    });
</script>
</body>
</html>
<?php
$conn->close();
?>