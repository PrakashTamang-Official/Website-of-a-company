<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Define solution details in an array (since no database table exists for solutions)
$solutions = [
    'ai-virtual-assistant' => [
        'title' => 'AI Virtual Assistant',
        'image' => 'https://cdn.sanity.io/images/ouyrhai6/production/f9b83404e1d1c4b2101ecdce968562ecd0680beb-1536x1024.png',
        'short_description' => 'Our AI-powered virtual assistant responds to user inquiries, streamlining workflows and boosting productivity.',
        'detailed_description' => 'Our AI Virtual Assistant leverages advanced natural language processing (NLP) to deliver seamless customer and employee interactions. It integrates with existing systems like CRM and ERP, supports multiple languages, and learns from user interactions to improve responses over time. Key features include automated task handling, real-time query resolution, and a 40% reduction in response times. Ideal for businesses in retail, healthcare, and finance, this solution enhances customer service and frees up employee time for strategic tasks.'
    ],
    'prototyping-solutions' => [
        'title' => 'Prototyping Solutions',
        'image' => 'https://images.unsplash.com/photo-1516321497487-e288fb19713f?q=80&w=1920',
        'short_description' => 'Affordable, AI-driven prototyping tools to accelerate design and innovation processes.',
        'detailed_description' => 'Our Prototyping Solutions empower teams to create high-fidelity, interactive prototypes in hours, not days. Powered by AI, the platform offers real-time collaboration, automated user flow testing, and seamless feedback integration. It supports rapid iteration, reducing time-to-market for new products by up to 30%. Perfect for startups and enterprises in tech, design, and manufacturing, this solution streamlines the innovation process with secure, cloud-based tools.'
    ],
    'custom-software' => [
        'title' => 'Custom Software',
        'image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?q=80&w=1920',
        'short_description' => 'Tailored solutions to address industry-specific challenges, powered by advanced AI algorithms.',
        'detailed_description' => 'Our Custom Software solutions are designed to meet unique business needs, from supply chain optimization to advanced customer relationship management. Built with AI-driven analytics and a modular architecture, our software ensures scalability, security, and seamless integration with existing systems. Industries like logistics, healthcare, and retail benefit from up to 25% efficiency gains and enhanced decision-making through real-time data insights.'
    ],
    'predictive-analytics' => [
        'title' => 'Predictive Analytics',
        'image' => 'https://www.datarails.com/wp-content/uploads/2024/08/Blue-Minimalist-E-Commerce-Analytics-Graph.png',
        'short_description' => 'Harness AI to predict trends and optimize decision-making with data-driven insights.',
        'detailed_description' => 'Our Predictive Analytics platform uses machine learning to analyze historical data and forecast trends with up to 90% accuracy. From predicting customer behavior to optimizing equipment maintenance schedules, it provides actionable insights that reduce costs and improve strategic planning. Features include real-time dashboards, customizable models, and integration with BI tools, making it ideal for industries like finance, manufacturing, and e-commerce.'
    ],
    'workflow-automation' => [
        'title' => 'Workflow Automation',
        'image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?q=80&w=1920',
        'short_description' => 'Automate repetitive tasks to enhance efficiency and free up employee time.',
        'detailed_description' => 'Our Workflow Automation tools leverage AI to streamline repetitive tasks such as data entry, scheduling, and reporting. By integrating with existing systems, it reduces manual work by up to 50%, allowing employees to focus on high-value tasks. Key features include automated workflows, real-time monitoring, and customizable triggers, making it perfect for businesses in healthcare, logistics, and corporate environments seeking operational efficiency.'
    ],
    'ai-powered-chatbots' => [
        'title' => 'AI-Powered Chatbots',
        'image' => 'https://www.chatbot.com/home__deliver-ai.8e66d1b484a2e9fb002fb04db28d22dd07c0eb54e8d1dae00d12be5bc093b391.png',
        'short_description' => 'Engage customers with intelligent, 24/7 chatbots for support and sales.',
        'detailed_description' => 'Our AI-Powered Chatbots deliver round-the-clock customer support, handling inquiries, processing orders, and escalating complex issues to human agents. With advanced natural language understanding, they improve customer satisfaction by 30% and reduce support costs by automating up to 70% of interactions. Features include multi-channel support (web, mobile, social media), personalized responses, and analytics dashboards, ideal for e-commerce, hospitality, and customer service industries.'
    ]
];

// Get the solution ID from the URL
$solution_id = $_GET['id'] ?? '';
$solution = $solutions[$solution_id] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $solution ? htmlspecialchars($solution['title']) . ' - AI-Solutions' : 'Solution Not Found'; ?></title>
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
    <?php include 'includes/header.php'; ?>
    
    <main class="flex-grow py-8 sm:py-16">
        <div class="container mx-auto px-4">
            <?php if ($solution) { ?>
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center mb-6 sm:mb-8 text-gray-800"><?php echo htmlspecialchars($solution['title']); ?></h1>
                <div class="bg-white p-4 sm:p-6 rounded-lg shadow-lg">
                    <img src="<?php echo htmlspecialchars($solution['image']); ?>" alt="<?php echo htmlspecialchars($solution['title']); ?>" class="w-full max-h-64 sm:max-h-80 object-contain rounded-t-lg mb-4">
                    <h2 class="text-lg sm:text-xl font-semibold mb-4">Overview</h2>
                    <p class="text-sm sm:text-base text-gray-600 mb-6"><?php echo htmlspecialchars($solution['short_description']); ?></p>
                    <h2 class="text-lg sm:text-xl font-semibold mb-4">Details</h2>
                    <p class="text-sm sm:text-base text-gray-600 mb-6"><?php echo htmlspecialchars($solution['detailed_description']); ?></p>
                    <a href="index.php#solutions" class="inline-block bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition text-sm sm:text-base">Back to Solutions</a>
                </div>
            <?php } else { ?>
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center mb-6 sm:mb-8 text-gray-800">Solution Not Found</h1>
                <p class="text-center text-sm sm:text-base text-gray-600 mb-6">The requested solution could not be found. Please check the URL or return to the Solutions page.</p>
                <a href="index.php#solutions" class="inline-block bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded hover:from-blue-700 hover:to-indigo-700 transition text-sm sm:text-base">Back to Solutions</a>
            <?php } ?>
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