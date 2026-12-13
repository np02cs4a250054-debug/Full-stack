
<?php
require_once 'functions.php';

$featuredCourses = [

    [
        "title" => "Introduction to Web Development",
        "description" => "Learn HTML, CSS, and the basics of building websites.",
        "image" => "https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80",
        "alt" => "Laptop displaying programming code",
        "category" => [
            "Name" => "Web Development",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Applied Calculus I",
        "description" => "Learn limits, derivatives, and basic integration.",
        "image" => "https://images.unsplash.com/photo-1509228468518-180dd4864904?auto=format&fit=crop&w=600&q=80",
        "alt" => "Mathematical formulas",
        "category" => [
            "Name" => "Mathematics",
            "Level" => "Beginner",
            "Length" => "8 weeks"
        ]
    ],

    [
        "title" => "General Chemistry",
        "description" => "Study periodic charts and molecular bonding.",
        "image" => "https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=600&q=80",
        "alt" => "Scientific laboratory equipment",
        "category" => [
            "Name" => "Science",
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ]

];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

require_once 'functions.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ScholarHub | Student Learning Resource Platform</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #1e293b;
            line-height: 1.6;
        }

        img {
            max-width: 100%;
            display: block;
        }

        .container {
            width: 92%;
            max-width: 1140px;
            margin: auto;
        }

        .site-header {
            background: white;
            padding: 1rem 0;
            border-bottom: 1px solid #ddd;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .brand h1 {
            color: #1e40af;
        }

        .tagline {
            color: #64748b;
            font-size: 14px;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 20px;
        }

        .nav-links a {
            text-decoration: none;
            color: #1e293b;
        }

        .hero {
            background: #1e40af;
            color: white;
            padding: 50px 0;
            margin-bottom: 30px;
        }

        .hero h2 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .btn-primary {
            display: inline-block;
            background: #0d9488;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            margin-top: 15px;
            border-radius: 5px;
        }

        .main-layout {
            display: grid;
            grid-template-columns: 2.5fr 1fr;
            gap: 30px;
            margin-bottom: 50px;
        }

        .content-section {
            margin-bottom: 40px;
        }

        .content-section h2 {
            color: #1e3a8a;
            margin-bottom: 10px;
        }

        .section-intro {
            color: #64748b;
            margin-bottom: 20px;
        }

        .resource-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
        }

        .featured-card {
            grid-column: 1 / -1;
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .featured-card img {
            height: 250px;
        }

        .card-body {
            padding: 20px;
        }

        .badge {
            background: #dbeafe;
            color: #1e40af;
            padding: 4px 10px;
            font-size: 12px;
            border-radius: 4px;
        }

        .card h3 {
            margin: 12px 0;
        }

        .card p {
            color: #64748b;
            margin-bottom: 15px;
        }

        .card-link {
            color: #1e40af;
            text-decoration: none;
        }

        .media-stack {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .media-box {
            background: white;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .media-box img,
        .media-box video {
            width: 100%;
            margin-top: 10px;
        }

        audio {
            width: 100%;
        }

        figcaption {
            color: #64748b;
            margin-top: 10px;
        }

        .guides-flex {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .guide-item {
            background: white;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            flex: 1 1 250px;
        }

        .guide-item ul {
            padding-left: 20px;
            margin: 15px 0;
        }

        .btn-outline {
            color: #1e40af;
            text-decoration: none;
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .widget {
            background: white;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .widget h3 {
            margin-bottom: 15px;
        }

        .announcement-list,
        .resource-links {
            list-style: none;
        }

        .announcement-list li {
            margin-bottom: 15px;
        }

        .announcement-list span {
            display: block;
            color: #64748b;
            font-size: 14px;
        }

        .resource-links li {
            margin-bottom: 10px;
        }

        .resource-links a {
            color: #1e40af;
            text-decoration: none;
        }

        .site-footer {
            background: #0f172a;
            color: #cbd5e1;
            padding-top: 30px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1.5fr;
            gap: 30px;
            padding-bottom: 30px;
        }

        .site-footer h4 {
            color: white;
            margin-bottom: 10px;
        }

        .site-footer ul {
            list-style: none;
        }

        .site-footer a {
            color: #cbd5e1;
            text-decoration: none;
        }

        .footer-bottom {
            text-align: center;
            border-top: 1px solid #334155;
            padding: 15px;
        }

        @media(max-width: 900px) {
            .main-layout {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            .header-container {
                flex-direction: column;
                align-items: flex-start;
            }

            .resource-grid {
                grid-template-columns: 1fr;
            }

            .footer-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header class="site-header">
    <div class="container header-container">

        <div class="brand">
            <h1>ScholarHub</h1>
            <p class="tagline">Open Academic Resources for Students</p>
        </div>

        <nav>
            <ul class="nav-links">
                <li><a href="#courses">Courses</a></li>
                <li><a href="#multimedia">Multimedia</a></li>
                <li><a href="#guides">Study Guides</a></li>
                <li><a href="#announcements">Updates</a></li>
            </ul>
        </nav>

    </div>
</header>

<section class="hero">
    <div class="container">

        <h2>Everything You Need to Succeed This Semester</h2>

        <p>
            Access lecture notes, video tutorials,
            audio summaries and study guides.
        </p>

        <a href="#courses" class="btn-primary">Explore Resources</a>

    </div>
</section>

<div class="container main-layout">

<main>

    <!-- Core Learning Modules -->

    <section id="courses" class="content-section">

        <h2>Core Learning Modules</h2>

        <p class="section-intro">
            Browse structured course modules designed for students.
        </p>

        <div class="resource-grid">

            <?php foreach ($featuredCourses as $index => $course): ?>

                <article class="card">

                    <img
                        src="<?php echo htmlspecialchars($course['image']); ?>"
                        alt="<?php echo htmlspecialchars($course['alt']); ?>"
                    >

                    <div class="card-body">

                        <span class="badge">
                            <?php echo htmlspecialchars($course['category']['Name']); ?>
                        </span>

                        <h3>
                            <?php echo htmlspecialchars($course['title']); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($course['description']); ?>
                        </p>

                        <a href="#guides" class="card-link">
                            View Course →
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- Beginner Courses -->

    <section class="content-section">

        <h2>Beginner Courses</h2>

        <p class="section-intro">
            Courses suitable for beginners.
        </p>

        <div class="resource-grid">

            <?php foreach ($beginnerCourses as $course): ?>

                <article class="card">

                    <img
                        src="<?php echo htmlspecialchars($course['image']); ?>"
                        alt="<?php echo htmlspecialchars($course['alt']); ?>"
                    >

                    <div class="card-body">

                        <span class="badge">
                            <?php echo htmlspecialchars($course['category']['Name']); ?>
                        </span>

                        <h3>
                            <?php echo htmlspecialchars($course['title']); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($course['description']); ?>
                        </p>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- Course at a Glance -->

    <section class="content-section">

        <h2>Course at a Glance</h2>

        <ul>

            <?php foreach ($courseSummaries as $summary): ?>

                <li><?php echo htmlspecialchars($summary); ?></li>

            <?php endforeach; ?>

        </ul>

        <p>
            <strong>
                Total study time: <?php echo $totalWeeks; ?> weeks
            </strong>
        </p>

    </section>


    <!-- Multimedia -->

    <section id="multimedia" class="content-section">

        <h2>Multimedia Learning Hub</h2>

        <p class="section-intro">
            Watch lectures and listen to audio summaries.
        </p>

        <div class="media-stack">

            <figure class="media-box">

                <img
                    src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=900&q=80"
                    alt="Books and notebooks arranged for studying"
                >

                <figcaption>
                    Figure 1: Study workspace.
                </figcaption>

            </figure>

            <article class="media-box">

                <h3>HTML5 Video Demonstration</h3>

                <video controls preload="metadata">
                    <source
                        src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                        type="video/mp4"
                    >
                </video>

            </article>

            <article class="media-box">

                <h3>HTML5 Audio Demonstration</h3>

                <audio controls preload="metadata">
                    <source
                        src="https://interactive-examples.mdn.mozilla.net/media/cc0-audio/t-rex-roar.mp3"
                        type="audio/mpeg"
                    >
                </audio>

            </article>

        </div>

    </section>


    <!-- Study Guides -->

    <section id="guides" class="content-section">

        <h2>Quick Reference Study Guides</h2>

        <div class="guides-flex">

            <article class="guide-item">

                <h3>Academic Writing Checklist</h3>

                <ul>
                    <li>Thesis statement clarity check</li>
                    <li>APA and MLA citation formatting</li>
                    <li>Source verification</li>
                </ul>

                <a href="https://owl.purdue.edu/" class="btn-outline">
                    Open Writing Guide
                </a>

            </article>

            <article class="guide-item">

                <h3>Final Exam Study Timeline</h3>

                <ul>
                    <li>4-week topic breakdown</li>
                    <li>Practice test</li>
                    <li>Study tracker</li>
                </ul>

                <a href="https://www.khanacademy.org/" class="btn-outline">
                    Open Study Resources
                </a>

            </article>

        </div>

    </section>

</main>


<!-- Sidebar -->

<aside id="announcements" class="sidebar">

    <div class="widget">

        <h3>Academic Announcements</h3>

        <ul class="announcement-list">

            <li>
                <strong>Midterm Revision Workshops</strong>
                <span>Starts Monday at 4:00 PM in Hall B and Online.</span>
            </li>

            <li>
                <strong>Library Extended Hours</strong>
                <span>Open until 11:00 PM throughout exam month.</span>
            </li>

            <li>
                <strong>New Python Cheat Sheet</strong>
                <span>Added to the Computer Science archive.</span>
            </li>

        </ul>

    </div>


    <div class="widget">

        <h3>External Academic Links</h3>

        <ul class="resource-links">

            <li><a href="https://developer.mozilla.org">MDN Web Docs</a></li>

            <li><a href="https://www.khanacademy.org">Khan Academy</a></li>

            <li><a href="https://ocw.mit.edu">MIT OpenCourseWare</a></li>

            <li><a href="https://scholar.google.com">Google Scholar</a></li>

        </ul>

    </div>

</aside>

</div>


<!-- Footer -->

<footer class="site-footer">

    <div class="container footer-grid">

        <div>
            <h4>ScholarHub</h4>
            <p>Empowering students with free learning resources.</p>
        </div>

        <div>
            <h4>Quick Links</h4>
            <ul>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#multimedia">Multimedia</a></li>
                <li><a href="#guides">Study Guides</a></li>
            </ul>
        </div>

        <div>
            <h4>Student Support</h4>
            <p>Email: support@scholarhub.edu</p>
            <p>Hours: Mon-Fri, 9:00 AM - 5:00 PM</p>
        </div>

    </div>

    <div class="footer-bottom">

        <p>
            &copy; 2026 ScholarHub Learning Platform.
            Built for Educational Purposes.
        </p>

    </div>

</footer>

</body>
</html>
