<?php
  // Task 5 — the function library is essential, so load it once
  require_once 'functions.php';

  // Task 2 — the repeated course cards now live in one array
  $featuredCourses = [
    [
      "title"       => "Full Stack Web Development",
      "description" => "Twelve weeks covering HTML, CSS, JavaScript, PHP and MySQL.",
      "image"       => "images/resource-programming.svg",
      "alt"         => "Code editor illustration showing a short function",
      "category"    => ["Level" => "Beginner", "Length" => 12],
    ],
    [
      "title"       => "Internet Software Architecture",
      "description" => "Client-server models, HTTP, and how the web actually works.",
      "image"       => "images/course-architecture.svg",
      "alt"         => "Diagram of a client sending a request to a server and back",
      "category"    => ["Level" => "Intermediate", "Length" => 10],
    ],
    [
      "title"       => "Database Design with MySQL",
      "description" => "Tables, relationships and queries for real applications.",
      "image"       => "images/course-database.svg",
      "alt"         => "Illustration of a database cylinder connected to a server",
      "category"    => ["Level" => "Beginner", "Length" => 8],
    ],
    [
      "title"       => "Academic Writing and Research",
      "description" => "Referencing, structure and how to read a paper without drowning.",
      "image"       => "images/resource-language.svg",
      "alt"         => "Illustration of an open book beside a vocabulary list",
      "category"    => ["Level" => "Beginner", "Length" => 6],
    ],
    [
      "title"       => "Discrete Mathematics",
      "description" => "Logic, sets and graph theory, the maths behind the code.",
      "image"       => "images/resource-math.svg",
      "alt"         => "Mathematics symbols: sigma, pi and a circle equation",
      "category"    => ["Level" => "Intermediate", "Length" => 9],
    ],
    [
      "title"       => "Research Methods Primer",
      "description" => "A one-week crash course before the main research module starts.",
      "image"       => "images/resource-science.svg",
      "alt"         => "Illustration of a laboratory flask with an orbiting atom",
      "category"    => ["Level" => "Beginner", "Length" => 1],
    ],
  ];

  // Task 3 and 4 — every derived list now comes from a reusable function
  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);

  // Task 5 — calling it a second time is safe, require_once loads it only once
  require_once 'functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StudyNest — Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <nav>
      <a href="#" class="logo">Study<span>Nest</span></a>

      <ul class="nav-links">
        <li><a href="#resources">Resources</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#media">Media</a></li>
        <li><a href="#announcements">Announcements</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main>

    <div class="content">

      <section class="hero">
        <img src="images/hero.svg" alt="Illustration of stacked study books, a laptop and a checklist">
        <div class="hero-text">
          <p class="eyebrow">Learn / Practice / Grow</p>
          <h1>StudyNest</h1>
          <p>One place for every learning resource you need this term —
             notes, recorded lessons, podcasts and deadlines, organised
             so you stop hunting for them.</p>
          <a href="#resources" class="button">Browse resources</a>
        </div>
      </section>

      <section class="resource-section" id="resources">
        <h2>Learning resources</h2>

        <div class="resource-grid">

          <article class="resource-card feature">
            <img src="images/resource-math.svg" alt="Mathematics symbols: sigma, pi and a circle equation">
            <div class="resource-body">
              <p class="resource-meta"><span>01</span>Mathematics</p>
              <h3>Algebra &amp; Calculus Pack</h3>
              <p>Worked examples, past papers and a formula sheet covering
                 everything from quadratics to integration.</p>
              <a href="#" class="resource-link">View resource</a>
            </div>
          </article>

          <article class="resource-card">
            <img src="images/resource-science.svg" alt="Illustration of a laboratory flask with an orbiting atom">
            <div class="resource-body">
              <p class="resource-meta"><span>02</span>Science</p>
              <h3>Physics Lab Notes</h3>
              <p>Summaries for every practical, plus safety checklists.</p>
              <a href="#" class="resource-link">View resource</a>
            </div>
          </article>

          <article class="resource-card">
            <img src="images/resource-programming.svg" alt="Code editor illustration showing a short function">
            <div class="resource-body">
              <p class="resource-meta"><span>03</span>Programming</p>
              <h3>Web Development Basics</h3>
              <p>HTML, CSS and JavaScript exercises with starter files.</p>
              <a href="#" class="resource-link">View resource</a>
            </div>
          </article>

          <article class="resource-card">
            <img src="images/resource-language.svg" alt="Illustration of an open book beside a vocabulary list">
            <div class="resource-body">
              <p class="resource-meta"><span>04</span>Language</p>
              <h3>English Vocabulary Builder</h3>
              <p>Weekly word lists with audio pronunciation guides.</p>
              <a href="#" class="resource-link">View resource</a>
            </div>
          </article>

          <article class="resource-card">
            <img src="images/resource-history.svg" alt="Illustration of a classical column monument">
            <div class="resource-body">
              <p class="resource-meta"><span>05</span>History</p>
              <h3>Modern World Timeline</h3>
              <p>An interactive-style timeline covering 1900 to present.</p>
              <a href="#" class="resource-link">View resource</a>
            </div>
          </article>

        </div>
      </section>

      <section class="courses-section" id="courses">
        <h2>Current courses</h2>
        <div class="resource-grid">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="resource-card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="resource-body">
                <p class="resource-meta">
                  <span><?= $course["category"]["Level"] ?></span><?= formatDuration($course["category"]["Length"]) ?>
                </p>
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["description"] ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="courses-section" id="beginner">
        <h2>Beginner courses</h2>
        <p>Filtered from the full list with <code>array_filter</code> —
           <?= count($beginnerCourses) ?> of <?= count($featuredCourses) ?> courses.</p>
        <div class="resource-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="resource-card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="resource-body">
                <p class="resource-meta">
                  <span><?= $course["category"]["Level"] ?></span><?= formatDuration($course["category"]["Length"]) ?>
                </p>
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["description"] ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="courses-section" id="glance">
        <h2>Course at a glance</h2>
        <ul class="announcement-list">
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
      </section>

      <section class="media-section" id="media">
        <h2>Featured media</h2>

        <figure class="featured-figure">
          <img src="images/resources-preview.png" alt="Screen preview of the StudyNest resources shelf showing Mathematics, Science, Programming and Language cards">
          <figcaption>A preview of the resources shelf — every subject, one place.</figcaption>
        </figure>

        <div class="media-grid">
          <div class="media-block">
            <h3>Platform tour</h3>
            <p>A short narrated walkthrough of how to find and use resources.</p>
            <video controls poster="images/video-poster.png" width="480">
              <source src="media/platform-tour.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          </div>

          <div class="media-block">
            <h3>Study Tips podcast</h3>
            <p>Episode 1 — building a revision timetable that survives week three.</p>
            <audio controls>
              <source src="media/study-tips-podcast.mp3" type="audio/mpeg">
              Your browser does not support the audio tag.
            </audio>
          </div>
        </div>
      </section>

      <section class="announcements-section" id="announcements">
        <h2>Announcements</h2>
        <ul class="announcement-list">
          <li><strong>18 Nov —</strong> New Physics lab notes added to Resources.</li>
          <li><strong>15 Nov —</strong> Web Development assignment deadline moved to 2026-12-01.</li>
          <li><strong>10 Nov —</strong> Study Tips podcast episode 1 is live.</li>
        </ul>
      </section>

    </div>

    <aside id="about">
      <h2>About</h2>

      <figure>
        <img src="images/brand-panel.png" alt="StudyNest brand panel with the tagline Start learning today">
        <figcaption>StudyNest, built for Herald College students.</figcaption>
      </figure>

      <p>StudyNest is a student-run resource hub collecting notes, recordings
         and deadlines in one organised place.</p>

      <h3>Quick links</h3>
      <ul class="quick-links">
        <li><a href="#resources">All resources</a></li>
        <li><a href="#media">Video &amp; audio library</a></li>
        <li><a href="#announcements">Latest announcements</a></li>
      </ul>

      <h3>Upcoming deadlines</h3>
      <dl class="meta-list">
        <dt>Assignment</dt>
        <dd>Web Development — 1 Dec 2026</dd>
        <dt>Assessment</dt>
        <dd>Physics practical write-up — 5 Dec 2026</dd>
      </dl>
    </aside>

  </main>

  <footer id="contact">
    <div class="footer-col">
      <p class="logo">Study<span>Nest</span></p>
      <p>Herald College Kathmandu</p>
    </div>
    <div class="footer-col">
      <h3>Contact</h3>
      <p class="footer-mail"><a href="#">hello@studynest.example.com</a></p>
    </div>
    <div class="footer-col">
      <h3>Follow</h3>
      <ul class="footer-links">
        <li><a href="#">GitHub</a></li>
        <li><a href="#">Discord</a></li>
      </ul>
    </div>
    <small>Built for 5CS045 Full Stack Web Development — Week 2 Workshop.</small>
  </footer>

</body>
</html>
