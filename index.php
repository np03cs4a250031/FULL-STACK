<?php
  // Task 5 — the function library is essential, so load it once
  require_once 'functions.php';

  // Workshop 4 — the hard-coded array is gone, the database holds the courses
  require __DIR__ . '/connect.php';

  // Search, filter and pagination all read from the address bar
  $search  = trim($_GET['q'] ?? '');
  $filter  = trim($_GET['filter'] ?? '');
  $page    = max(1, (int) ($_GET['page'] ?? 1));
  $perPage = 10;

  $where = [];
  $params = [];
  if ($search !== '') {
      $where[] = 'm.c_title LIKE :search';
      $params['search'] = '%' . $search . '%';
  }
  if ($filter !== '') {
      $where[] = 'm.cat_id = :filter';
      $params['filter'] = $filter;
  }
  $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

  // the joins bring the level name and the stock icon in with the course
  $fromSql = ' FROM workshop_3_Course m'
           . ' JOIN workshop_3_Category cat ON cat.cat_id = m.cat_id'
           . ' JOIN workshop_3_Resource r   ON r.res_id   = m.res_id';

  $count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
  $count->execute($params);
  $totalRecords = (int) $count->fetchColumn();
  $totalPages   = max(1, (int) ceil($totalRecords / $perPage));
  $page         = min($page, $totalPages);
  $offset       = ($page - 1) * $perPage;

  $sql = 'SELECT m.c_id, m.c_title, m.c_description, m.c_length, m.c_image,'
       . ' m.c_question, m.c_readMore, m.res_id, cat.cat_level, r.img_src, r.img_alt'
       . $fromSql . $whereSql
       . ' ORDER BY m.c_id DESC LIMIT :limit OFFSET :offset';

  $stmt = $pdo->prepare($sql);
  foreach ($params as $key => $value) {
      $stmt->bindValue(':' . $key, $value);
  }
  $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
  $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
  $stmt->execute();
  $rows = $stmt->fetchAll();

  // the filter dropdown is built from the related table, never hard-coded
  $categories = $pdo->query(
      'SELECT cat_id, cat_level FROM workshop_3_Category ORDER BY cat_id'
  )->fetchAll();

  // the summary list still uses the Workshop 2 functions, now on real rows
  $allCourses      = $pdo->query(
      'SELECT c_title, c_length FROM workshop_3_Course ORDER BY c_id'
  )->fetchAll();
  $courseSummaries = getCourseSummaries($allCourses);
  $totalWeeks      = getTotalWeeks($allCourses);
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
        <p><a href="add.php" class="button">Add course</a></p>

        <form method="get" action="index.php" class="search-form">
          <input type="search" name="q" placeholder="Search courses"
                 value="<?= htmlspecialchars($search) ?>">
          <select name="filter">
            <option value="">All levels</option>
            <?php foreach ($categories as $category): ?>
              <option value="<?= (int) $category['cat_id'] ?>"
                <?= $filter === (string) $category['cat_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($category['cat_level']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php" class="resource-link">Reset</a>
        </form>

        <div class="resource-grid">
          <?php if (!$rows): ?>
            <p>No records found.</p>
          <?php endif; ?>

          <?php foreach ($rows as $row): ?>
            <article class="resource-card">
              <img src="<?= htmlspecialchars(courseImage($row)) ?>"
                   alt="<?= htmlspecialchars($row['img_alt'] ?: $row['c_title']) ?>">

              <div class="resource-body">
                <p class="resource-meta">
                  <span><?= htmlspecialchars($row['cat_level']) ?></span><?= htmlspecialchars(formatDuration((int) $row['c_length'])) ?>
                </p>
                <h3><?= htmlspecialchars($row['c_title']) ?></h3>
                <p><?= htmlspecialchars($row['c_description'] ?? '') ?></p>
                <p class="resource-meta"><?= htmlspecialchars($row['c_question'] ?? '') ?></p>
                <p class="card-actions">
                  <a href="edit.php?id=<?= (int) $row['c_id'] ?>" class="resource-link">Edit</a>
                  <a href="delete.php?id=<?= (int) $row['c_id'] ?>" class="resource-link">Delete</a>
                </p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <p class="pagination">Page:
          <?php
          for ($i = 1; $i <= $totalPages; $i++) {
              $linkParams = ['page' => $i];
              if ($search !== '') {
                  $linkParams['q'] = $search;
              }
              if ($filter !== '') {
                  $linkParams['filter'] = $filter;
              }
              $url = 'index.php?' . http_build_query($linkParams);
              echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
          }
          ?>
        </p>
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
