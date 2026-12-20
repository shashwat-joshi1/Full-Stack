
<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/connect.php';

// Get resources from the database.
$stmt = $pdo->prepare(
    'SELECT r.ResourceID, r.Title, r.Description, r.URL,
            r.ThumbnailFile,
            c.Title AS CourseName
     FROM Resources r
     LEFT JOIN Courses c ON r.CourseID = c.CourseID
     ORDER BY r.ResourceID DESC'
);

$stmt->execute();
$resources = $stmt->fetchAll();

// All course details are stored in one array.
$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn the basics of HTML, CSS and creating websites.",
        "image" => "https://miro.medium.com/1*IYQnAWgsoxvm8XPP2Rmzbg.jpeg",
        "alt" => "Laptop displaying a programming workspace",
        "category" => [
            "Name" => "TECHNOLOGY",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Business Studies",
        "description" => "Understand business ideas, planning and management.",
        "image" => "https://as1.ftcdn.net/jpg/03/07/88/50/1000_F_307885072_iilJmHT45I6zjGaHGdDaOzmPXUPdFn1o.jpg",
        "alt" => "Calculator and financial notes on a desk",
        "category" => [
            "Name" => "BUSINESS",
            "Level" => "Beginner",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "Academic Writing",
        "description" => "Improve your writing, research and communication skills.",
        "image" => "https://cdn.prod.website-files.com/5f7ece8a7da656e8a25402bc/6475b43410acd004eccea0bd_645a4b6649c0966f95bbd574_How%20to%20Write%20an%20Academic%20Paper.webp",
        "alt" => "Notebook and pen ready for writing",
        "category" => [
            "Name" => "PERSONAL SKILLS",
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ]
];

// Get only beginner courses.
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

// Create course summary list.
$courseSummaries = getCourseSummaries($featuredCourses);

// Calculate total study time.
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learnix | Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- HEADER -->
<header class="site-header" id="home">
    <div class="container header-content">

        <a class="logo" href="#home">
            <span class="logo-icon">L</span> Learnix
        </a>

        <p class="tagline">Learn something new every day.</p>

    </div>
</header>

<!-- NAVIGATION -->
<nav class="navbar" aria-label="Main navigation">
    <div class="container nav-links">

        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="add.php">Add Resource</a>
        <a href="#media">Media</a>
        <a href="#about">About</a>

    </div>
</nav>

<!-- MAIN LAYOUT -->
<main class="container page-layout">

    <div class="main-content">

        <!-- WELCOME SECTION -->
        <section class="welcome" id="about">

            <div class="welcome-text">

                <p class="small-heading">YOUR LEARNING JOURNEY STARTS HERE</p>

                <h1>Build your skills.<br>Shape your future.</h1>

                <p>
                    Explore useful courses, study materials and tutorials.
                    Learn at your own pace and take the next step towards your goals.
                </p>

                <a class="primary-button" href="#courses">Explore courses</a>

            </div>

            <figure class="welcome-image">

                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=900&q=80"
                     alt="Students studying together around a table">

                <figcaption>Learning is better when we learn together.</figcaption>

            </figure>

        </section>

        <!-- POPULAR COURSES -->
        <section class="content-section" id="courses">

            <div class="section-heading">

                <div>
                    <p class="small-heading">START LEARNING</p>
                    <h2>Popular courses</h2>
                </div>

                <a href="#resources">See resources &rarr;</a>

            </div>

            <div class="course-grid">

                <?php foreach ($featuredCourses as $course): ?>

                    <article class="course-card">

                        <img src="<?= htmlspecialchars($course["image"]) ?>"
                             alt="<?= htmlspecialchars($course["alt"]) ?>">

                        <div class="card-body">

                            <span class="category">
                                <?= htmlspecialchars($course["category"]["Name"]) ?>
                            </span>

                            <h3><?= htmlspecialchars($course["title"]) ?></h3>

                            <p><?= htmlspecialchars($course["description"]) ?></p>

                            <span class="course-level">
                                <?= htmlspecialchars($course["category"]["Level"]) ?>
                            </span>

                            <a href="https://developer.mozilla.org/en-US/docs/Learn"
                               target="_blank" rel="noopener">
                                Start learning &rarr;
                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

        <!-- BEGINNER COURSES -->
        <section class="content-section">

            <p class="small-heading">START WITH THE BASICS</p>

            <h2>Beginner Courses</h2>

            <p class="section-description">
                Courses specially selected for beginners.
            </p>

            <div class="course-grid">

                <?php foreach ($beginnerCourses as $course): ?>

                    <article class="course-card">

                        <img src="<?= htmlspecialchars($course["image"]) ?>"
                             alt="<?= htmlspecialchars($course["alt"]) ?>">

                        <div class="card-body">

                            <span class="category">
                                <?= htmlspecialchars($course["category"]["Name"]) ?>
                            </span>

                            <h3><?= htmlspecialchars($course["title"]) ?></h3>

                            <p><?= htmlspecialchars($course["description"]) ?></p>

                            <span class="course-level">Beginner</span>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

        <!-- COURSE AT A GLANCE -->
        <section class="content-section glance-section">

            <p class="small-heading">QUICK OVERVIEW</p>

            <h2>Course at a glance</h2>

            <ul class="glance-list">

                <?php foreach ($courseSummaries as $summary): ?>

                    <li><?= htmlspecialchars($summary) ?></li>

                <?php endforeach; ?>

            </ul>

            <p class="total-weeks">
                Total study time:
                <strong><?= formatDuration($totalWeeks) ?></strong>
            </p>

        </section>

        <!-- RESOURCES SECTION -->
        <section class="content-section resources-section" id="resources">

            <p class="small-heading">USEFUL MATERIALS</p>

            <h2>Study resources</h2>

            <p class="section-description">
                Helpful websites and materials to support your studies.
            </p>

            <ul class="resource-list">

                <?php if (!$resources): ?>

                    <li>
                        <div>
                            <p>No records found.</p>
                        </div>
                    </li>

                <?php endif; ?>

                <?php foreach ($resources as $row): ?>

                    <li>

                        <?php
                        // Display uploaded thumbnail if available.
                        $thumbnailFile = $row['ThumbnailFile'] ?? '';

                        if (!empty($thumbnailFile)) {
                            $imagePath = 'uploads/' . basename($thumbnailFile);
                            $fullImagePath = __DIR__ . '/' . $imagePath;
                        }
                        ?>

                        <?php if (
                            !empty($thumbnailFile) &&
                            is_file($fullImagePath)
                        ): ?>

                            <img
                                src="<?= htmlspecialchars($imagePath) ?>"
                                alt="<?= htmlspecialchars($row['Title']) ?>"
                                class="resource-thumbnail"
                                width="120"
                                height="90"
                                style="object-fit: cover; border-radius: 8px;"
                            >

                        <?php else: ?>

                            <span class="resource-icon">📚</span>

                        <?php endif; ?>

                        <div>

                            <h3><?= htmlspecialchars($row['Title']) ?></h3>

                            <p>
                                <?= htmlspecialchars($row['Description'] ?? '') ?>
                            </p>

                            <p>
                                <?= htmlspecialchars($row['CourseName'] ?? 'General Resource') ?>
                            </p>

                            <?php if (!empty($row['URL'])): ?>

                                <a href="<?= htmlspecialchars($row['URL']) ?>"
                                   target="_blank" rel="noopener">
                                    Open Resource &rarr;
                                </a>

                            <?php endif; ?>

                            <!-- EDIT AND DELETE LINKS -->

                            <a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">
                                Edit
                            </a>

                            <a href="delete.php?id=<?= (int) $row['ResourceID'] ?>">
                                Delete
                            </a>

                        </div>

                    </li>

                <?php endforeach; ?>

            </ul>

        </section>

        <!-- MULTIMEDIA SECTION -->
        <section class="content-section media-section" id="media">

            <p class="small-heading">WATCH AND LISTEN</p>

            <h2>Learning media</h2>

            <div class="media-grid">

                <article class="media-card">

                    <h3>Video lesson</h3>

                    <p>Watch this sample video lesson.</p>

                    <video controls>
                        <source src="music.mp4" type="video/mp4">
                        Your browser does not support the video element.
                    </video>

                </article>

                <article class="media-card">

                    <h3>Audio learning</h3>

                    <p>Listen to this sample audio.</p>

                    <div class="audio-placeholder">🎧</div>

                    <audio controls>
                        <source src="audio.mp3" type="audio/mpeg">
                        Your browser does not support the audio element.
                    </audio>

                </article>

            </div>

        </section>

    </div>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <section class="sidebar-box">

            <h2>📢 Announcements</h2>

            <article class="announcement">

                <span class="date">05 DECEMBER 2026</span>

                <h3>Welcome to Learnix!</h3>

                <p>
                    Explore the learning materials and begin your learning journey.
                </p>

            </article>

            <article class="announcement">

                <span class="date">STUDY TIP</span>

                <h3>Make a study plan</h3>

                <p>
                    Set small daily goals and take short breaks while studying.
                </p>

            </article>

        </section>

        <section class="sidebar-box quick-links">

            <h2>Quick links</h2>

            <a href="https://www.khanacademy.org/" target="_blank" rel="noopener">
                Khan Academy ↗
            </a>

            <a href="https://www.w3schools.com/" target="_blank" rel="noopener">
                W3Schools ↗
            </a>

            <a href="https://www.coursera.org/" target="_blank" rel="noopener">
                Coursera ↗
            </a>

        </section>

        <section class="sidebar-box">

            <h2>Learning reminder</h2>

            <p>
                Consistency is more important than studying for many hours
                at once. Keep learning every day!
            </p>

        </section>

    </aside>

</main>

<!-- FOOTER -->
<footer class="site-footer">

    <div class="container footer-content">

        <div>

            <a class="footer-logo" href="#home">Learnix</a>

            <p>Your space to learn, grow and succeed.</p>

        </div>

        <p class="copyright">
            &copy; 2026 Learnix. Created for the Week 2 Workshop.
        </p>

    </div>

</footer>

</body>
</html>
