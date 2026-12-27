<?php
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Semantic HTML Guide",
        "description" => "Learn why tags like header, nav, main, section, article, aside, and footer give structure and meaning to a webpage.",
        "image" => "https://placehold.co/400x200/0f172a/ffffff?text=Semantic+HTML",
        "alt" => "Semantic HTML Guide banner",
        "link" => "https://developer.mozilla.org/en-US/docs/Web/HTML/Element",
        "linkText" => "Read MDN Reference",
        "category" => [
            "Level" => "Beginner",
            "Length" => "2 weeks"
        ]
    ],
    [
        "title" => "Flexbox Basics",
        "description" => "Use Flexbox for one-dimensional layouts like navigation bars and card rows.",
        "image" => "https://placehold.co/400x200/2563eb/ffffff?text=CSS+Flexbox",
        "alt" => "CSS Flexbox Basics banner",
        "link" => "https://flexboxfroggy.com/",
        "linkText" => "Practice on Flexbox Froggy",
        "category" => [
            "Level" => "Beginner",
            "Length" => "1 week"
        ]
    ],
    [
        "title" => "CSS Grid Basics",
        "description" => "Use CSS Grid for two-dimensional layouts combining rows and columns together.",
        "image" => "https://placehold.co/400x200/1e293b/ffffff?text=CSS+Grid",
        "alt" => "CSS Grid Basics banner",
        "link" => "https://cssgridgarden.com/",
        "linkText" => "Practice on Grid Garden",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "3 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NextLevel Learning - Student Resource Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="brand">
            <h1>NextLevel Learning</h1>
            <p>5CS045 Full Stack Web Development</p>
        </div>
        <nav>
            <a href="#home">Home</a>
            <a href="#resources">Resources</a>
            <a href="#beginner">Beginner</a>
            <a href="#media">Media</a>
            <a href="#calendar">Calendar</a>
        </nav>
    </header>

    <div class="page-layout">
        <main id="home">
            <section class="intro">
                <h2>Welcome to Week 2</h2>
                <p>Now powered by PHP! All learning resources below are loaded dynamically from a PHP array using <code>foreach</code>, array functions, and a separate <code>functions.php</code> file.</p>
            </section>

            <section id="resources">
                <h2>Learning Resources</h2>
                <div class="resource-grid">
                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="card">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>" class="card-img">
                            <span class="badge"><?= $course["category"]["Level"] ?> &bull; <?= $course["category"]["Length"] ?></span>
                            <h3><?= $course["title"] ?></h3>
                            <p><?= $course["description"] ?></p>
                            <a href="<?= $course["link"] ?>" target="_blank"><?= $course["linkText"] ?></a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="beginner">
                <h2>Beginner Courses</h2>
                <div class="resource-grid">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="card">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>" class="card-img">
                            <span class="badge"><?= $course["category"]["Level"] ?> &bull; <?= $course["category"]["Length"] ?></span>
                            <h3><?= $course["title"] ?></h3>
                            <p><?= $course["description"] ?></p>
                            <a href="<?= $course["link"] ?>" target="_blank"><?= $course["linkText"] ?></a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="glance">
                <h2>Course at a Glance</h2>
                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= $summary ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="total-time"><strong>Total study time:</strong> <?= formatDuration($totalWeeks) ?></p>
            </section>

            <section id="media">
                <h2>Multimedia Study Area</h2>

                <figure>
                    <img src="https://placehold.co/700x260/1e293b/ffffff?text=Client+%E2%86%92+Request+%E2%86%92+Server+%E2%86%92+Data" alt="Diagram showing Client, Request, Server, and Data flow">
                    <figcaption>Figure 1: The four layers of a full-stack web application.</figcaption>
                </figure>

                <div class="media-flex">
                    <div class="media-box">
                        <h3>Lecture Video Clip</h3>
                        <video controls width="100%">
                            <source src="lecture.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>

                    <div class="media-box">
                        <h3>Audio Recap</h3>
                        <audio controls>
                            <source src="recap.mp3" type="audio/mpeg">
                            Your browser does not support the audio tag.
                        </audio>
                    </div>
                </div>
            </section>

            <section id="calendar">
                <h2>Module Overview</h2>
                <ul>
                    <li><strong>Week 1:</strong> Module Introduction &amp; Advanced Frontend</li>
                    <li><strong>Week 2:</strong> Advanced PHP</li>
                    <li><strong>Week 3:</strong> Advanced Database</li>
                    <li><strong>Week 4:</strong> Database Interaction &amp; Interactivity</li>
                </ul>
            </section>
        </main>

        <aside>
            <section>
                <h3>Announcements</h3>
                <p>Week 2 uses PHP arrays, <code>array_filter</code>, <code>array_map</code>, <code>array_reduce</code>, and <code>functions.php</code>.</p>
            </section>

            <section>
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="https://developer.mozilla.org/" target="_blank">MDN Web Docs</a></li>
                    <li><a href="https://www.w3schools.com/" target="_blank">W3Schools</a></li>
                    <li><a href="https://css-tricks.com/" target="_blank">CSS-Tricks</a></li>
                </ul>
            </section>
        </aside>
    </div>

    <footer>
        <p>&copy; 2026 NextLevel Learning | Made with Love ❤️ Kamal Yadav</p>
    </footer>

</body>
</html>