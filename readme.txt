AI Solutions Web Application
===========================

Overview
--------
AI Solutions is a web-based platform for showcasing and managing AI-driven software solutions. It features a public-facing site for users to explore solutions, submit inquiries and feedback, and an admin dashboard for content management.

Features
--------
- View AI solutions, articles, blogs, case studies, events, gallery, and resources
- Submit inquiries (demo requests) and feedback
- Admin login and dashboard
- Manage solutions, feedback, inquiries, gallery/photos, articles/blog/case studies, events, and resources

Project Structure
-----------------
- index.php: Homepage
- all_solutions.php: List of all solutions
- solution_details.php: Solution details page
- sections/: Contains page sections (about, contact, gallery, home, solutions)
- about_details/: Detailed pages for about section (articles, blog, feedback, etc.)
- includes/: Common includes (header, footer, functions)
- config/: Database configuration
- uploads/: Uploaded files and images
- PHPMailer/: Email sending library

Database
--------
- MySQL database (aisolutions_db) with tables for users, inquiries, feedback, articles, blog, case studies, galleries, photos, events, resources, etc.

How to Run
----------
1. Place the project folder in your XAMPP/htdocs directory.
2. Import the database structure into MySQL (create tables as per code references).
3. Update database credentials in config/database.php if needed.
4. Start Apache and MySQL from XAMPP control panel.
5. Access the site at http://localhost/aisolutions/

Admin Access
------------
- Go to http://localhost/aisolutions/admin.php
- Login with admin credentials (set in the users table).

For questions or support, contact the project maintainer.

Contact
-------
For questions or support, contact the project maintainer.

How to Use the Website
----------------------
1. Visit the homepage to explore available AI solutions, articles, blogs, case studies, events, gallery, and resources.
2. Click on any solution or content card to view more details.
3. To request a demo or make an inquiry, fill out the contact form available on the website.
4. To provide feedback, use the feedback form on the homepage or about page.
5. Browse the gallery to view photos and the resources section for downloadable content.

How It Works
------------
- Normal users can browse all public content, submit inquiries (demo requests), and provide feedback without logging in.
- Submitted inquiries and feedback are stored in the database and await admin review.
- Admins log in via the admin panel to manage all content, review and approve feedback, and respond to inquiries.
- Admins can add, edit, or delete solutions, articles, blogs, case studies, events, gallery photos, and resources.
- The system is designed for easy navigation and efficient content management for both users and admins.
