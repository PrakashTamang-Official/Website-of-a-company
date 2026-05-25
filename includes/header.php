<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI-Solutions</title>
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