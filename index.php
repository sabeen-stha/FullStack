<?php

require __DIR__ . '/connect.php';

function courseImageSrc(?string $imageUrl): string
{
    $imageUrl = trim((string) $imageUrl);

    if ($imageUrl === '') {
        return 'https://placehold.co/800x450?text=EduSphere+Course';
    }

    if (preg_match('/^https?:\/\//i', $imageUrl)) {
        return $imageUrl;
    }

    return 'uploads/' . rawurlencode(basename($imageUrl));
}

function resourceMeta(array $resource): string
{
    $type = trim((string) ($resource['ResourceType'] ?? 'Resource'));
    $pages = $resource['PageCount'] ?? null;
    $minutes = $resource['DurationMinutes'] ?? null;

    if ($pages !== null && $pages !== '') {
        return $type . ' | ' . (int) $pages . ' Pages';
    }

    if ($minutes !== null && $minutes !== '') {
        return $type . ' | ' . (int) $minutes . ' Minutes';
    }

    return $type;
}

// Search input
$search = trim($_GET['q'] ?? '');

// Filter input
$allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];
$filter = trim($_GET['filter'] ?? '');
if (!in_array($filter, $allowedLevels, true)) {
    $filter = '';
}

// Pagination
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

// Conditions and parameters
$where = [];
$params = [];

// Search by course name
if ($search !== '') {
    $where[] = 'c.CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}

// Filter by course level
if ($filter !== '') {
    $where[] = 'c.Level = :filter';
    $params['filter'] = $filter;
}

// Build WHERE clause
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

// Count matching records
$countStmt = $pdo->prepare('SELECT COUNT(*) FROM Courses c' . $whereSql);
$countStmt->execute($params);
$totalRecords = (int) $countStmt->fetchColumn();

// Calculate pagination
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// Retrieve courses (joined with Categories)
$sql = '
    SELECT
        c.CourseID,
        c.CourseName,
        c.Description,
        c.Level,
        c.DurationWeeks,
        c.ImageURL,
        c.ImageAlt,
        c.CourseURL,
        c.CategoryID,
        cat.CategoryName
    FROM Courses c
    LEFT JOIN Categories cat ON c.CategoryID = cat.CategoryID
' . $whereSql . '
    ORDER BY c.CourseID DESC
    LIMIT :limit OFFSET :offset
';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$courses = $stmt->fetchAll();

$totalWeeks = 0;
foreach ($courses as $course) {
    $totalWeeks += (int) ($course['DurationWeeks'] ?? 0);
}

// Categories (for display/filters context)
$categories = $pdo->query('SELECT CategoryID, CategoryName FROM Categories ORDER BY CategoryName ASC')->fetchAll();

// Announcements
$announcements = $pdo->query(
    'SELECT AnnouncementID, Title, Description, Category, PublishedAt
     FROM Announcements
     ORDER BY PublishedAt DESC, AnnouncementID DESC
     LIMIT 3'
)->fetchAll();

// Popular/recent learning materials (Resources table; includes course-linked and general resources)
$popularResources = $pdo->query(
    'SELECT r.ResourceID, r.Title, r.ResourceType, r.Description, r.ResourceURL, r.PageCount, r.DurationMinutes,
            r.CourseID, c.CourseName
     FROM Resources r
     LEFT JOIN Courses c ON r.CourseID = c.CourseID
     ORDER BY r.ResourceID DESC
     LIMIT 3'
)->fetchAll();

// Recently added resources for sidebar
$recentResources = $pdo->query(
    'SELECT ResourceID, Title, ResourceURL
     FROM Resources
     ORDER BY ResourceID DESC
     LIMIT 3'
)->fetchAll();

// Student/profile + enrollments (connect Students/Enrollments/Courses)
$currentStudent = $pdo->query(
    'SELECT StudentID, StudentName, Email
     FROM Students
     ORDER BY StudentID ASC
     LIMIT 1'
)->fetch();

$enrollments = [];
if ($currentStudent) {
    $enrollStmt = $pdo->prepare(
        'SELECT e.EnrollmentID, e.EnrollmentDate, e.Status,
                c.CourseID, c.CourseName, c.DurationWeeks
         FROM Enrollments e
         INNER JOIN Courses c ON e.CourseID = c.CourseID
         WHERE e.StudentID = :studentId
         ORDER BY e.EnrollmentDate DESC, e.EnrollmentID DESC
         LIMIT 5'
    );
    $enrollStmt->execute(['studentId' => $currentStudent['StudentID']]);
    $enrollments = $enrollStmt->fetchAll();
}

function paginationUrl(int $pageNumber, string $search, string $filter): string
{
    $query = ['page' => $pageNumber];

    if ($search !== '') {
        $query['q'] = $search;
    }

    if ($filter !== '') {
        $query['filter'] = $filter;
    }

    return 'index.php?' . http_build_query($query);
}

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=person"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Honk:MORF@15&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Permanent+Marker&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" type="text/css" href="style.css" />
    <title>EduSphere</title>
  </head>
  <body>
    <header>
      <nav>
        <h1 class="poppins-bold">EduSphere</h1>
        <ul>
          <li><a href="index.php">Browse Course</a></li>
          <li><a href="#my-learning">Enrolled Course</a></li>
          <li><a href="#">Bookmarks</a></li>
          <li><a href="#">Tutors</a></li>
          <li><a href="#learning-resources">Resources</a></li>
          <li><a href="add.php">Add Course</a></li>
        </ul>
        <div class="profile">
          <span class="material-symbols-outlined"> person </span>
        </div>
      </nav>
    </header>
    <div class="content">
      <main>
        <!-- Hero Section -->
        <section class="hero">
          <h2 class="hero-heading poppins-bold">EduSphere</h2>
          <h3 class="heading poppins-semibold">
            Your Learning Journey Starts Here
          </h3>
          <p>
            Explore academic resources, discover new skills, and access
            everything you need to succeed in your studies. Learn at your own
            pace with resources designed for students.
          </p>

          <form class="search-bar search-form" method="get" action="index.php">
            <input
              type="text"
              name="q"
              placeholder="What do you want to learn today?"
              value="<?= htmlspecialchars($search) ?>"
              aria-label="Search courses by name"
            />
            <select name="filter" aria-label="Filter by level">
              <option value="">All Levels</option>
              <?php foreach ($allowedLevels as $levelOption): ?>
                <option value="<?= htmlspecialchars($levelOption) ?>" <?= $filter === $levelOption ? 'selected' : '' ?>>
                  <?= htmlspecialchars($levelOption) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <button type="submit">Search</button>
            <?php if ($search !== '' || $filter !== ''): ?>
              <a class="clear-filter" href="index.php">Clear</a>
            <?php endif; ?>
          </form>
        </section>

        <!-- Featured Courses -->
        <section class="featured-courses">
          <h2>Featured Courses</h2>
          <p>Explore our popular courses and expand your knowledge.</p>
          <p class="results-meta">
            Showing <?= count($courses) ?> of <?= $totalRecords ?> course<?= $totalRecords === 1 ? '' : 's' ?>
            <?php if ($search !== ''): ?>
              for "<?= htmlspecialchars($search) ?>"
            <?php endif; ?>
            <?php if ($filter !== ''): ?>
              in <?= htmlspecialchars($filter) ?>
            <?php endif; ?>
          </p>

          <?php if (!$courses): ?>
            <p class="empty-state">No courses found. Try a different search or filter.</p>
          <?php else: ?>
            <div class="course-container">
              <?php foreach ($courses as $course): ?>
                <?php
                  $imageSrc = courseImageSrc($course['ImageURL'] ?? '');
                  $imageAlt = trim((string) ($course['ImageAlt'] ?? ''));
                  if ($imageAlt === '') {
                      $imageAlt = trim((string) ($course['CourseName'] ?? 'Course image'));
                  }
                  $courseUrl = trim((string) ($course['CourseURL'] ?? ''));
                  $categoryName = trim((string) ($course['CategoryName'] ?? 'Uncategorized'));
                ?>
                <article class="course-card">
                  <h3><?= htmlspecialchars((string) $course['CourseName']) ?></h3>

                  <img
                    src="<?= htmlspecialchars($imageSrc) ?>"
                    alt="<?= htmlspecialchars($imageAlt) ?>"
                  >

                  <p><?= htmlspecialchars((string) $course['Description']) ?></p>

                  <span>Category: <?= htmlspecialchars($categoryName) ?></span>

                  <p>Level: <?= htmlspecialchars((string) $course['Level']) ?></p>

                  <p>Time Duration: <?= htmlspecialchars((string) $course['DurationWeeks']) ?> Weeks</p>

                  <?php if ($courseUrl !== '' && $courseUrl !== '#'): ?>
                    <a href="<?= htmlspecialchars($courseUrl) ?>" target="_blank" rel="noopener noreferrer">Explore Course</a>
                  <?php else: ?>
                    <span class="muted-link">No course URL provided</span>
                  <?php endif; ?>

                  <div class="addDeleteSection">
                    <a href="edit.php?id=<?= urlencode((string) $course['CourseID']) ?>">Edit</a>
                    <a class="delete-link" href="delete.php?id=<?= urlencode((string) $course['CourseID']) ?>">Delete</a>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <p class="duration">Total Weeks (this page): <?= $totalWeeks ?> Weeks</p>

          <?php if ($totalPages > 1): ?>
            <nav class="pagination" aria-label="Course pages">
              <?php if ($page > 1): ?>
                <a class="page-link" href="<?= htmlspecialchars(paginationUrl($page - 1, $search, $filter)) ?>">Previous</a>
              <?php endif; ?>

              <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <a
                  class="page-link <?= $p === $page ? 'active' : '' ?>"
                  href="<?= htmlspecialchars(paginationUrl($p, $search, $filter)) ?>"
                  <?= $p === $page ? 'aria-current="page"' : '' ?>
                >
                  <?= $p ?>
                </a>
              <?php endfor; ?>

              <?php if ($page < $totalPages): ?>
                <a class="page-link" href="<?= htmlspecialchars(paginationUrl($page + 1, $search, $filter)) ?>">Next</a>
              <?php endif; ?>
            </nav>
          <?php endif; ?>
        </section>

        <!-- Course Summary Section -->
        <section class="course-summary">
          <h2>Course Summary</h2>

          <?php if (!$courses): ?>
            <p>No course summaries to display.</p>
          <?php else: ?>
            <ul>
              <?php foreach ($courses as $course): ?>
                <li>
                  <?= htmlspecialchars((string) $course['CourseName']) ?>
                  (<?= htmlspecialchars((string) $course['DurationWeeks']) ?> week<?= (int) $course['DurationWeeks'] === 1 ? '' : 's' ?>,
                  <?= htmlspecialchars((string) $course['Level']) ?>,
                  <?= htmlspecialchars((string) ($course['CategoryName'] ?? 'Uncategorized')) ?>)
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </section>

        <!-- Learning Resources -->
        <section class="learning-resources" id="learning-resources">
          <h2>Learning Resources</h2>
          <p>
            Everything you need to make your learning experience more productive
            and effective.
          </p>

          <div class="resource-container">
            <article class="resource-card">
              <h3>Lecture Notes</h3>
              <p>
                Access organized lecture notes, summaries, and important
                academic concepts.
              </p>
              <a href="#popular-materials">Browse Notes</a>
            </article>

            <article class="resource-card">
              <h3>E-books & PDFs</h3>
              <p>
                Explore digital textbooks, reference documents, and educational
                publications.
              </p>
              <a href="#popular-materials">Explore Materials</a>
            </article>

            <article class="resource-card">
              <h3>Video Tutorials</h3>
              <p>
                Improve your understanding through video lessons and practical
                demonstrations.
              </p>
              <a href="#popular-materials">Watch Videos</a>
            </article>

            <article class="resource-card">
              <h3>Research Papers</h3>
              <p>
                Discover academic research, scientific publications, and
                technical references.
              </p>
              <a href="#popular-materials">Read Research</a>
            </article>
          </div>
        </section>

        <!-- Recommended Courses (from Categories table) -->
        <section class="recommended-courses">
          <h2>Course Categories</h2>
          <p>
            Browse the course areas available in EduSphere. Categories are loaded from the database.
          </p>

          <div class="recommendation-container">
            <?php if (!$categories): ?>
              <article>
                <h3>No categories found</h3>
                <p>Add categories to the database to display them here.</p>
                <a href="add.php">Add Course</a>
              </article>
            <?php else: ?>
              <?php foreach (array_slice($categories, 0, 3) as $category): ?>
                <article>
                  <h3><?= htmlspecialchars((string) $category['CategoryName']) ?></h3>
                  <p>Explore courses and learning materials in <?= htmlspecialchars((string) $category['CategoryName']) ?>.</p>
                  <a href="index.php">Browse Courses</a>
                </article>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </section>

        <!-- Popular Learning Materials (from Resources table) -->
        <section class="popular-materials" id="popular-materials">
          <h2>Popular Learning Materials</h2>
          <p>Explore resources frequently accessed by students.</p>

          <?php if (!$popularResources): ?>
            <article>
              <h3>No resources available</h3>
              <p>Resources added to the database will appear here.</p>
              <a href="index.php">Refresh</a>
            </article>
          <?php else: ?>
            <?php foreach ($popularResources as $resource): ?>
              <?php
                $resourceUrl = trim((string) ($resource['ResourceURL'] ?? ''));
                $resourceTitle = (string) $resource['Title'];
                $resourceCourse = trim((string) ($resource['CourseName'] ?? ''));
              ?>
              <article>
                <h3><?= htmlspecialchars($resourceTitle) ?></h3>
                <p><?= htmlspecialchars(resourceMeta($resource)) ?></p>
                <?php if ($resourceCourse !== ''): ?>
                  <p class="resource-course">Course: <?= htmlspecialchars($resourceCourse) ?></p>
                <?php endif; ?>
                <?php if ($resourceUrl !== '' && $resourceUrl !== '#'): ?>
                  <a href="<?= htmlspecialchars($resourceUrl) ?>" target="_blank" rel="noopener noreferrer">View Resource</a>
                <?php else: ?>
                  <a href="#">View Resource</a>
                <?php endif; ?>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </section>

        <!-- Academic Announcements (from Announcements table) -->
        <section class="announcements">
          <h2>Latest Announcements</h2>

          <?php if (!$announcements): ?>
            <article>
              <h3>No announcements yet</h3>
              <p>New announcements will appear here when they are added to the database.</p>
              <small>Platform</small>
            </article>
          <?php else: ?>
            <?php foreach ($announcements as $announcement): ?>
              <article>
                <h3><?= htmlspecialchars((string) $announcement['Title']) ?></h3>
                <p><?= htmlspecialchars((string) ($announcement['Description'] ?? '')) ?></p>
                <small><?= htmlspecialchars((string) ($announcement['Category'] ?? 'Announcement')) ?></small>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </section>
      </main>

      <aside class="sidebar">
        <!-- Student Profile (from Students table) -->
        <section class="profile">
          <img src="images/student-profile.jpg" alt="Student Profile" />
          <h3>Welcome, <?= htmlspecialchars($currentStudent['StudentName'] ?? 'Student') ?>!</h3>
          <p><?= htmlspecialchars($currentStudent['Email'] ?? 'BSc Computer Science') ?></p>
        </section>

        <!-- My Learning (from Enrollments + Courses) -->
        <section class="my-learning" id="my-learning">
          <h3>My Learning</h3>
          <ul>
            <?php if (!$enrollments): ?>
              <li><a href="index.php">No enrollments yet</a></li>
            <?php else: ?>
              <?php foreach ($enrollments as $enrollment): ?>
                <li>
                  <a href="index.php">
                    <?= htmlspecialchars((string) $enrollment['CourseName']) ?>
                    (<?= htmlspecialchars((string) $enrollment['Status']) ?>)
                  </a>
                </li>
              <?php endforeach; ?>
            <?php endif; ?>
          </ul>
        </section>

        <!-- Upcoming Deadlines (derived from enrollments) -->
        <section class="deadlines">
          <h3>Upcoming Deadlines</h3>

          <?php if (!$enrollments): ?>
            <article>
              <h4>No deadlines</h4>
              <p>Enroll in a course to see deadlines.</p>
              <small>Status: N/A</small>
            </article>
          <?php else: ?>
            <?php foreach (array_slice($enrollments, 0, 3) as $enrollment): ?>
              <article>
                <h4><?= htmlspecialchars((string) $enrollment['CourseName']) ?></h4>
                <p>Coursework / Progress Check</p>
                <small>
                  Status: <?= htmlspecialchars((string) $enrollment['Status']) ?>
                  | Enrolled: <?= htmlspecialchars((string) $enrollment['EnrollmentDate']) ?>
                </small>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </section>

        <!-- Recently Added (from Resources table) -->
        <section class="recent-resources">
          <h3>Recently Added</h3>
          <ul>
            <?php if (!$recentResources): ?>
              <li><a href="#">No resources yet</a></li>
            <?php else: ?>
              <?php foreach ($recentResources as $resource): ?>
                <?php $url = trim((string) ($resource['ResourceURL'] ?? '')); ?>
                <li>
                  <a href="<?= htmlspecialchars(($url !== '' && $url !== '#') ? $url : '#') ?>">
                    <?= htmlspecialchars((string) $resource['Title']) ?>
                  </a>
                </li>
              <?php endforeach; ?>
            <?php endif; ?>
          </ul>
        </section>

        <!-- Study Tip -->
        <section class="study-tip">
          <h3>Study Tip of the Day</h3>
          <p>
            Break large topics into smaller sections and study consistently.
            Short, focused learning sessions can improve understanding and
            retention.
          </p>
        </section>
      </aside>
    </div>
    <footer class="footer">
      <div class="footer-container">
        <!-- Platform Information -->
        <section class="footer-about">
          <h2>EduSphere</h2>
          <p>
            Your gateway to knowledge and academic excellence. Explore
            educational resources, develop new skills, and make learning
            accessible to everyone.
          </p>
        </section>

        <!-- Quick Links -->
        <section class="footer-links">
          <h3>Quick Links</h3>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="#my-learning">Enrolled Courses</a></li>
            <li><a href="index.php">Browse Courses</a></li>
            <li><a href="#">Tutors</a></li>
            <li><a href="#">Bookmarks</a></li>
          </ul>
        </section>

        <!-- Learning Resources -->
        <section class="footer-resources">
          <h3>Learning Resources</h3>
          <ul>
            <li><a href="#popular-materials">Lecture Notes</a></li>
            <li><a href="#popular-materials">E-books & PDFs</a></li>
            <li><a href="#popular-materials">Video Tutorials</a></li>
            <li><a href="#popular-materials">Research Papers</a></li>
            <li><a href="#popular-materials">Practice Exercises</a></li>
          </ul>
        </section>

        <!-- Contact Information -->
        <section class="footer-contact">
          <h3>Contact Us</h3>
          <address>
            <p>Email: support@edusphere.com</p>
            <p>Location: Kathmandu, Nepal</p>
          </address>
          <p>Have questions? We are here to help.</p>
        </section>
      </div>
      <!-- Copyright -->
      <div class="footer-bottom">
        <p>&copy; 2026 EduSphere. All Rights Reserved.</p>
        <p>Designed to make learning easier and accessible.</p>
      </div>
    </footer>
  </body>
</html>
