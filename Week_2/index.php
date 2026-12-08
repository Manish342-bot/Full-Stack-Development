<?php
    // require_once loads the functions only once, so a second call does no harm
    require_once 'functions.php';
    require_once 'functions.php';

    // Every course uses the same keys, so one foreach loop can print all the cards
    $featuredCourses = [
        [
            "title" => "HTML5 Fundamentals",
            "description" => "Learn how to structure web pages using semantic HTML elements, forms, tables and media.",
            "image" => "images/courses/html.jpg?v=2",
            "alt" => "HTML code with div and svg tags on a computer screen",
            "featured" => true,
            "category" => ["Modules" => "8 Modules", "Level" => "Beginner", "Length" => formatDuration(4)]
        ],
        [
            "title" => "CSS Styling & Layouts",
            "description" => "Style web pages with colours, typography, Flexbox, Grid and media queries.",
            "image" => "images/courses/css.jpg?v=2",
            "alt" => "CSS animation code on a computer screen",
            "featured" => false,
            "category" => ["Modules" => "10 Modules", "Level" => "Beginner", "Length" => formatDuration(5)]
        ],
        [
            "title" => "JavaScript Basics",
            "description" => "Add interactivity using variables, functions, events and the DOM.",
            "image" => "images/courses/javascript.jpg?v=2",
            "alt" => "Colourful JavaScript code on a dark screen",
            "featured" => false,
            "category" => ["Modules" => "12 Modules", "Level" => "Intermediate", "Length" => formatDuration(6)]
        ],
        [
            "title" => "UI / UX Design",
            "description" => "Understand user-centred design, wireframes, colour theory and accessibility.",
            "image" => "images/courses/ui-ux-design.jpg",
            "alt" => "Designer sketching app wireframes on a tablet",
            "featured" => false,
            "category" => ["Modules" => "6 Modules", "Level" => "Beginner", "Length" => formatDuration(3)]
        ],
        [
            "title" => "Databases & SQL",
            "description" => "Design tables, write queries and connect data to web applications.",
            "image" => "images/courses/databases.jpg?v=2",
            "alt" => "MySQL database settings in a code editor",
            "featured" => false,
            "category" => ["Modules" => "9 Modules", "Level" => "Intermediate", "Length" => formatDuration(4)]
        ],
        [
            "title" => "Web Hosting & Deployment",
            "description" => "Upload your websites to a live server using SCP, SSH and Git.",
            "image" => "images/courses/hosting.jpg",
            "alt" => "Server racks with network cables in a data centre",
            "featured" => false,
            "category" => ["Modules" => "5 Modules", "Level" => "Beginner", "Length" => formatDuration(2)]
        ]
    ];

    // Task 3 and 4: filter, map and reduce, now done by the functions in functions.php
    $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
    $courseSummaries = getCourseSummaries($featuredCourses);
    $totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- needed so the page fits phone screens instead of showing a zoomed-out desktop page -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Gyan Hub - a student learning resource platform with courses, study materials, tutorials and multimedia lessons.">
    <title>Gyan Hub | Student Learning Resource Platform</title>
    <!-- DM Sans font from Google Fonts; if it can't load, style.css falls back to Segoe UI -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&amp;display=swap">
    <!-- ?v=2 makes browsers download the updated file instead of an old saved copy -->
    <link rel="stylesheet" href="css/style.css?v=3">
</head>
<!-- id="top" is used by the "Back to top" link in the footer -->
<body id="top">

    <!-- Header -->
    <header class="site-header">
        <div class="brand">
            <img src="images/logo.svg?v=2" alt="Gyan Hub logo: an open book at the centre of a hub linked to six circles" class="brand-logo">
            <div>
                <h1>Gyan Hub</h1>
                <p class="tagline">Your home for learning resources</p>
            </div>
        </div>

        <!-- Navigation - each href="#..." jumps to the section with that id -->
        <nav class="main-nav" aria-label="Main navigation">
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#beginner">Beginners</a></li>
                <li><a href="#materials">Study Materials</a></li>
                <li><a href="#media">Media Lessons</a></li>
                <li><a href="#tutorials">Tutorials</a></li>
                <li><a href="#announcements">Announcements</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main>

        <!-- Home - the background photo is added in style.css (.hero) -->
        <section id="home" class="hero">
            <div class="container hero-content">
                <!-- the span lets CSS colour the first half of the title -->
                <h2><span class="accent">Learn Smarter,</span> Not Harder</h2>
                <p>
                    Gyan Hub brings together courses, notes, video lessons and study tools in one place.
                    Whether you are revising for exams or starting a new subject, you will find
                    organised and easy-to-follow resources here.
                </p>
                <a href="#courses" class="btn">Explore Courses</a>
                <ul class="hero-stats">
                    <li><strong><?= count($featuredCourses) ?></strong> Courses</li>
                    <li><strong>500+</strong> E-books</li>
                    <li><strong>24/7</strong> Access</li>
                </ul>
            </div>
        </section>

        <!-- Courses -->
        <section id="courses" class="section">
            <div class="container">
                <div class="section-head">
                    <h2>Popular Courses</h2>
                    <p>Choose a course to begin. Each course includes notes, practice tasks and quizzes.</p>
                </div>

                <div class="course-grid">
                    <!-- one card per course; "featured" makes the first card bigger, with the text on top of the photo -->
                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="course-card<?= $course["featured"] ? " featured" : "" ?>">
                            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
                            <div class="card-body">
                                <?php if ($course["featured"]): ?>
                                    <span class="badge">Featured</span>
                                <?php endif; ?>
                                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                                <p><?= htmlspecialchars($course["description"]) ?></p>
                                <ul class="course-meta">
                                    <?php foreach ($course["category"] as $detail): ?>
                                        <li><?= htmlspecialchars($detail) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Beginner courses, course list and total study time (array_filter, array_map, array_reduce) -->
        <section id="beginner" class="section section-white">
            <div class="container">
                <div class="section-head">
                    <h2>Beginner Courses</h2>
                    <p>New to web development? Start with these courses. No experience needed.</p>
                </div>

                <!-- only the courses whose Level is "Beginner" -->
                <div class="card-grid">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="course-card">
                            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
                            <div class="card-body">
                                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                                <p><?= htmlspecialchars($course["description"]) ?></p>
                                <ul class="course-meta">
                                    <?php foreach ($course["category"] as $detail): ?>
                                        <li><?= htmlspecialchars($detail) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="glance-box">
                    <h3>Course at a Glance</h3>
                    <!-- one "Title (Length)" line for every course -->
                    <ul class="glance-list">
                        <?php foreach ($courseSummaries as $summary): ?>
                            <li><?= htmlspecialchars($summary) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <!-- all the course lengths added together -->
                    <?php echo "<p class=\"total-time\">Total study time: " . formatDuration($totalWeeks) . "</p>"; ?>
                </div>
            </div>
        </section>

        <!-- Study materials -->
        <section id="materials" class="section">
            <div class="container">
                <div class="section-head">
                    <h2>Study Materials</h2>
                    <p>Download-ready notes and reference guides prepared by our tutors.</p>
                </div>

                <div class="material-list">
                    <!-- target="_blank" opens the link in a new tab, rel="noopener" is the safe way to do that -->
                    <article class="material-card">
                        <img src="images/materials/lecture-notes.jpg" alt="Open notebook with a pen and reading glasses">
                        <div class="card-body">
                            <h3>Lecture Notes</h3>
                            <p>Weekly summaries of every lecture with key points highlighted.</p>
                            <a href="https://developer.mozilla.org/en-US/docs/Learn" target="_blank" rel="noopener">Open notes &rarr;</a>
                        </div>
                    </article>
                    <article class="material-card">
                        <img src="images/materials/cheat-sheets.jpg?v=2" alt="One-page checklist on a clipboard beside a laptop">
                        <div class="card-body">
                            <h3>Cheat Sheets</h3>
                            <p>One-page quick references for HTML tags and CSS properties.</p>
                            <a href="https://developer.mozilla.org/en-US/docs/Web/HTML/Element" target="_blank" rel="noopener">View sheet &rarr;</a>
                        </div>
                    </article>
                    <article class="material-card">
                        <img src="images/materials/practice.jpg" alt="Student with headphones concentrating on a laptop">
                        <div class="card-body">
                            <h3>Practice Exercises</h3>
                            <p>Hands-on tasks to test your understanding after each module.</p>
                            <a href="https://www.w3schools.com/html/html_exercises.asp" target="_blank" rel="noopener">Start practising &rarr;</a>
                        </div>
                    </article>
                    <article class="material-card">
                        <img src="images/materials/past-papers.jpg" alt="Student filling in an exam answer sheet with a pencil">
                        <div class="card-body">
                            <h3>Past Papers</h3>
                            <p>Previous exam questions with model answers for revision.</p>
                            <a href="#announcements">Coming soon &rarr;</a>
                        </div>
                    </article>
                </div>

                <figure class="library-figure">
                    <img src="images/materials/library.jpg" alt="Curved library shelves filled with colourful books">
                    <figcaption>Our digital library contains over 500 e-books and research articles.</figcaption>
                </figure>
            </div>
        </section>

        <!-- Video and audio -->
        <section id="media" class="section media-section">
            <div class="container">
                <div class="section-head">
                    <h2>Media Lessons</h2>
                    <p>Watch and listen to lessons anytime, anywhere.</p>
                </div>

                <div class="media-grid">
                    <!-- controls = play/pause/volume buttons, preload="metadata" only loads the length first,
                         poster = picture shown before play. The text inside only shows if the browser can't play video. -->
                    <article class="media-card">
                        <video controls preload="metadata" poster="images/media/video-poster.jpg?v=2">
                            <source src="media/video/html-basics-lesson.webm" type="video/webm">
                            Your browser cannot play this video. <a href="media/video/html-basics-lesson.webm">Open the video file</a>.
                        </video>
                        <h3>HTML Lesson: Learn the Basics in Under 10 Minutes</h3>
                        <p>New to web pages? This beginner lesson explains tags, elements and page structure with simple, colourful examples.</p>
                        <p class="credit">Video: Burn to Learn (CC BY 3.0), via Wikimedia Commons. <a href="media/video/html-basics-lesson.webm" target="_blank">Open video in a new tab</a></p>
                    </article>

                    <article class="media-card">
                        <img src="images/media/focus-music.jpg" alt="Headphones and a phone resting on a book">
                        <h3>Focus Music: Study and Relax</h3>
                        <p>A calm, steady background track by Kevin MacLeod to help you concentrate while you study.</p>
                        <audio controls preload="metadata">
                            <source src="media/audio/study-and-relax.mp3" type="audio/mpeg">
                            Your browser cannot play this audio. <a href="media/audio/study-and-relax.mp3">Open the music file</a>.
                        </audio>
                        <p class="credit">Music: "Study and Relax" by Kevin MacLeod (CC BY 4.0), via Wikimedia Commons. <a href="media/audio/study-and-relax.mp3" target="_blank">Open music in a new tab</a></p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Main content + sidebar (laid out with CSS Grid) -->
        <div class="container page-layout">
            <div class="content">

                <!-- Tutorials -->
                <section id="tutorials" class="panel">
                    <h2>Tutorials</h2>
                    <div class="tutorial-row">
                        <article class="tutorial">
                            <h3>How to Build Your First Web Page</h3>
                            <ol>
                                <li>Open Sublime Text or VS Code and create a new file.</li>
                                <li>Save it as <code>index.html</code>.</li>
                                <li>Type <code>html:5</code> and press <kbd>Tab</kbd> to create a template.</li>
                                <!-- &lt; and &gt; show < and > as text, otherwise the browser would read <body> as a real tag -->
                                <li>Add a heading and a paragraph inside the <code>&lt;body&gt;</code>.</li>
                                <li>Open the file in your web browser to see the result.</li>
                            </ol>
                        </article>
                        <article class="tutorial">
                            <h3>Effective Study Habits</h3>
                            <ul>
                                <li>Study in short, focused sessions (25 minutes).</li>
                                <li>Take notes in your own words.</li>
                                <li>Practise coding every day, even for a few minutes.</li>
                                <li>Teach a friend what you learned.</li>
                                <li>Review your notes before each class.</li>
                            </ul>
                        </article>
                    </div>
                </section>

                <!-- Announcements -->
                <section id="announcements" class="panel">
                    <h2>Announcements</h2>
                    <article class="announcement">
                        <h3>Media Lessons Are Here</h3>
                        <p class="date">Posted on 5 December 2026</p>
                        <p>Gyan Hub now has video lessons and focus music. Start with the HTML Basics video, then play Study and Relax in the background while you practise.</p>
                    </article>
                    <article class="announcement">
                        <h3>Library Passes 500 E-books</h3>
                        <p class="date">Posted on 2 December 2026</p>
                        <p>The Gyan Hub library now holds over 500 e-books on web design, programming and databases, free to read online at any time of day.</p>
                    </article>
                    <article class="announcement">
                        <h3>Join the Weekly Study Group</h3>
                        <p class="date">Posted on 28 November 2026</p>
                        <p>Every Saturday at 4 PM, Gyan Hub learners meet online to solve coding problems together and share tips. Beginners are always welcome.</p>
                    </article>
                </section>
            </div>

            <!-- Sidebar -->
            <aside class="sidebar">
                <section class="side-box">
                    <h2>Quick Links</h2>
                    <ul class="link-list">
                        <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
                        <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
                        <li><a href="https://www.freecodecamp.org/" target="_blank" rel="noopener">freeCodeCamp</a></li>
                        <li><a href="https://css-tricks.com/snippets/css/a-guide-to-flexbox/" target="_blank" rel="noopener">Flexbox Guide</a></li>
                        <li><a href="https://css-tricks.com/complete-guide-css-grid-layout/" target="_blank" rel="noopener">Grid Guide</a></li>
                    </ul>
                </section>

                <section class="side-box">
                    <h2>Upcoming Deadlines</h2>
                    <ul class="deadline-list">
                        <li><strong>10 Dec</strong> HTML Quiz</li>
                        <li><strong>15 Dec</strong> CSS Assignment</li>
                        <li><strong>20 Dec</strong> Group Project</li>
                    </ul>
                </section>

                <section class="side-box tip-box">
                    <h2>Tip of the Day</h2>
                    <p><strong>Learn by rebuilding.</strong> After each lesson, close the notes and rebuild the example from memory. Getting stuck shows you exactly what to revise, and recalling it yourself makes it stick far better than re-reading.</p>
                </section>
            </aside>
        </div>
    </main>

    <!-- Footer -->
    <footer class="site-footer" id="contact">
        <div class="container footer-grid">
            <div>
                <h2>Gyan Hub</h2>
                <p>A free learning resource platform built for students, by students.</p>
            </div>
            <div>
                <h2>Explore</h2>
                <ul>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#materials">Study Materials</a></li>
                    <li><a href="#tutorials">Tutorials</a></li>
                </ul>
            </div>
            <div>
                <h2>Contact</h2>
                <ul>
                    <li>Email: <a href="mailto:support@gyanhub.edu">support@gyanhub.edu</a></li>
                    <li>Phone: +977 9817852014</li>
                    <li>Biratnagar, Nepal</li>
                </ul>
            </div>
            <p class="copyright">&copy; 2026 Gyan Hub. All rights reserved. | <a href="#top">Back to top &uarr;</a></p>
        </div>
    </footer>

</body>
</html>
