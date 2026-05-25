<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Solutions - AI-Solutions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .dropdown:hover .dropdown-menu { display: block; }
        .dropdown-menu { display: none; }
        @media (max-width: 640px) {
            .dropdown:hover .dropdown-menu { display: none; }
            .dropdown.active .dropdown-menu { display: block; }
        }
    </style>
</head>
<body class="flex flex-col min-h-screen">
    <?php include 'includes/header.php'; ?>
    
    <main class="flex-grow py-8 sm:py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center mb-6 sm:mb-8 text-gray-800">All Software Solutions</h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                    <img src="https://cdn.sanity.io/images/ouyrhai6/production/f9b83404e1d1c4b2101ecdce968562ecd0680beb-1536x1024.png" alt="AI Virtual Assistant" class="w-full h-40 sm:h-48 object-cover rounded-t-lg mb-4">
                    <h3 class="text-lg sm:text-xl font-semibold mb-4">AI Virtual Assistant</h3>
                    <p class="text-sm sm:text-base text-gray-600 mb-4">Our AI-powered virtual assistant responds to user inquiries, streamlining workflows and boosting productivity.</p>
                    <a href="solution_details.php?id=ai-virtual-assistant" class="inline-block bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition text-sm sm:text-base">More Details</a>
                </div>
                <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                    <img src="https://images.unsplash.com/photo-1516321497487-e288fb19713f?q=80&w=1920" alt="Prototyping Solutions" class="w-full h-40 sm:h-48 object-cover rounded-t-lg mb-4">
                    <h3 class="text-lg sm:text-xl font-semibold mb-4">Prototyping Solutions</h3>
                    <p class="text-sm sm:text-base text-gray-600 mb-4">Affordable, AI-driven prototyping tools to accelerate design and innovation processes.</p>
                    <a href="solution_details.php?id=prototyping-solutions" class="inline-block bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition text-sm sm:text-base">More Details</a>
                </div>
                <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                    <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?q=80&w=1920" alt="Custom Software" class="w-full h-40 sm:h-48 object-cover rounded-t-lg mb-4">
                    <h3 class="text-lg sm:text-xl font-semibold mb-4">Custom Software</h3>
                    <p class="text-sm sm:text-base text-gray-600 mb-4">Tailored solutions to address industry-specific challenges, powered by advanced AI algorithms.</p>
                    <a href="solution_details.php?id=custom-software" class="inline-block bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition text-sm sm:text-base">More Details</a>
                </div>
                <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                    <img src="https://www.datarails.com/wp-content/uploads/2024/08/Blue-Minimalist-E-Commerce-Analytics-Graph.png" alt="Predictive Analytics" class="w-full h-40 sm:h-48 object-cover rounded-t-lg mb-4">
                    <h3 class="text-lg sm:text-xl font-semibold mb-4">Predictive Analytics</h3>
                    <p class="text-sm sm:text-base text-gray-600 mb-4">Harness AI to predict trends and optimize decision-making with data-driven insights.</p>
                    <a href="solution_details.php?id=predictive-analytics" class="inline-block bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition text-sm sm:text-base">More Details</a>
                </div>
                <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                    <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?q=80&w=1920" alt="Workflow Automation" class="w-full h-40 sm:h-48 object-cover rounded-t-lg mb-4">
                    <h3 class="text-lg sm:text-xl font-semibold mb-4">Workflow Automation</h3>
                    <p class="text-sm sm:text-base text-gray-600 mb-4">Automate repetitive tasks to enhance efficiency and free up employee time.</p>
                    <a href="solution_details.php?id=workflow-automation" class="inline-block bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition text-sm sm:text-base">More Details</a>
                </div>
                <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                    <img src="https://www.chatbot.com/home__deliver-ai.8e66d1b484a2e9fb002fb04db28d22dd07c0eb54e8d1dae00d12be5bc093b391.png" alt="AI-Powered Chatbots" class="w-full h-40 sm:h-48 object-cover rounded-t-lg mb-4">
                    <h3 class="text-lg sm:text-xl font-semibold mb-4">AI-Powered Chatbots</h3>
                    <p class="text-sm sm:text-base text-gray-600 mb-4">Engage customers with intelligent, 24/7 chatbots for support and sales.</p>
                    <a href="solution_details.php?id=ai-powered-chatbots" class="inline-block bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition text-sm sm:text-base">More Details</a>
                </div>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        // Toggle dropdown on mobile
        document.querySelectorAll('.dropdown').forEach(dropdown => {
            dropdown.addEventListener('click', () => {
                if (window.innerWidth <= 640) {
                    dropdown.classList.toggle('active');
                }
            });
        });
    </script>
</body>
</html>