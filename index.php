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
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Honk:MORF@15&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Permanent+Marker&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Honk:MORF@15&family=Permanent+Marker&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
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
          <li><a href="">Enrolled Course</a></li>
          <li><a href="">Browse Course</a></li>
          <li><a href="">Bookmarks</a></li>
          <li><a href="">Tutors</a></li>
          <li><a href="">Resources</a></li>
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

          <div class="search-bar">
            <input type="text" placeholder="What do you want to learn today?" />
          </div>
        </section>
        <section>    
        <?php
        require_once "functions.php";
        require_once "functions.php";
        $courseContent = [
            [
                "heading" => "Machine Learning",
                "imgURL" => "https://images.unsplash.com/photo-1664854953181-b12e6dda8b7c?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D",
                "imgAlt" => "Machine learning and artificial intelligence",
                "intro" => "Understand how machines learn from data through algorithms, statistical models, and artificial intelligence.",
                "category" => [
                    "type" => "Artificial Intelligence",
                    "level" => "Intermediate",
                    "length" => "12"
                ],
                "link" => "#"
            ],
            [
                "heading" => "Python Programming",
                "imgURL" => "https://images.unsplash.com/photo-1722080826167-4ea87368cbc5?q=80&w=2832&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D",
                "imgAlt" => "Python programming",
                "intro" => "Learn Python fundamentals, object-oriented programming, data structures, and practical application development.",
                "category" => [
                    "type" => "Programming",
                    "level" => "Beginner",
                    "length" => "6"
                ],
                "link" => "#"
            ],
            [
                "heading" => "Web Development",
                "imgURL" => "https://images.unsplash.com/photo-1604149370100-2cf3be3bc845?q=80&w=2148&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D",
                "imgAlt" => "Web Development",
                "intro" => "Learn to build modern and responsive websites using HTML, CSS, and JavaScript.",
                "category" => [
                    "type" => "Web Technologies",
                    "level" => "Intermediate",
                    "length" => "10"
                ],
                "link" => "#"
            ],
            [
                "heading" => "Data Science & Analytics",
                "imgURL" => "https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=900&auto=format&fit=crop&q=80",
                "imgAlt" => "Data visualization and analytics dashboard",
                "intro" => "Analyze complex datasets, create visual reports, and extract actionable business insights using modern tools.",
                "category" => [
                    "type" => "Data Science",
                    "level" => "Intermediate",
                    "length" => "14"
                ],
                "link" => "#"
            ],
            [
                "heading" => "Database Management",
                "imgURL" => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=900&auto=format&fit=crop&q=80",
                "imgAlt" => "Database architecture and data visualization",
                "intro" => "Master relational database design, SQL queries, indexing, and backend data architecture.",
                "category" => [
                    "type" => "Backend & Databases",
                    "level" => "Beginner",
                    "length" => "5"
                ],
                "link" => "#"
            ],
            [
                "heading" => "Cybersecurity Fundamentals",
                "imgURL" => "https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=900&auto=format&fit=crop&q=80",
                "imgAlt" => "Cybersecurity and digital network protection",
                "intro" => "Explore network defense, encryption protocols, vulnerability assessment, and ethical hacking basics.",
                "category" => [
                    "type" => "Security",
                    "level" => "Advanced",
                    "length" => "16"
                ],
                "link" => "#"
            ],
            [
                "heading" => "UI/UX Design",
                "imgURL" => "https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?w=900&auto=format&fit=crop&q=80",
                "imgAlt" => "User interface and user experience design",
                "intro" => "Design intuitive user interfaces, build interactive prototypes, and conduct user research for digital products.",
                "category" => [
                    "type" => "Design",
                    "level" => "Beginner",
                    "length" => "4"
                ],
                "link" => "#"
            ],
            [
                "heading" => "Java Object-Oriented Programming",
                "imgURL" => "https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=900&auto=format&fit=crop&q=80",
                "imgAlt" => "Programming code on a laptop screen",
                "intro" => "Build scalable enterprise applications using classes, inheritance, interfaces, polymorphism, and exception handling.",
                "category" => [
                    "type" => "Programming",
                    "level" => "Intermediate",
                    "length" => "8"
                ],
                "link" => "#"
            ],
            [
                "heading" => "Cloud Computing & DevOps",
                "imgURL" => "https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=900&auto=format&fit=crop&q=80",
                "imgAlt" => "Global cloud network connections",
                "intro" => "Learn cloud infrastructure, containerization with Docker, CI/CD pipelines, and automated server deployment.",
                "category" => [
                    "type" => "Cloud & Infrastructure",
                    "level" => "Advanced",
                    "length" => "15"
                ],
                "link" => "#"
            ],
            [
                "heading" => "Mobile App Development",
                "imgURL" => "https://images.unsplash.com/photo-1551650975-87deedd944c3?w=1200&auto=format&fit=crop&q=80",
                "imgAlt" => "Smartphone displaying a mobile application",
                "intro" => "Create responsive cross-platform mobile applications for iOS and Android using modern frameworks and APIs.",
                "category" => [
                    "type" => "Mobile Development",
                    "level" => "Intermediate",
                    "length" => "9"
                ],
                "link" => "#"
            ],
            [
                "heading" => "Deep Learning & Neural Networks",
                "imgURL" => "https://images.unsplash.com/photo-1677442136019-21780ecad995?w=900&auto=format&fit=crop&q=80",
                "imgAlt" => "Artificial intelligence and neural network concept",
                "intro" => "Dive into neural network architectures, computer vision, and natural language processing models.",
                "category" => [
                    "type" => "Artificial Intelligence",
                    "level" => "Advanced",
                    "length" => "13"
                ],
                "link" => "#"
            ]
        ];
        ?>


            <?php 
              $beginnerCourses = getCoursesByLevel($courseContent, "Beginner");
              $totalWeeksBeginners = getTotalWeeks($beginnerCourses);
              $totalFeaturedCourseWeek = 0;
            ?>
            <div class="beginnner-courses">
              <h2>Beginner Courses</h2>
              <div class="course-container">
              <?php foreach ($beginnerCourses as $items): ?>
                <article class="course-card">

                    <h3><?= $items["heading"] ?></h3>

                    <img
                        src="<?= $items["imgURL"] ?>"
                        alt="<?= $items["imgAlt"] ?>"
                    >

                    <p><?= $items["intro"] ?></p>

                    <span>Category: <?= $items["category"]["type"] ?></span>

                    <p>Level: <?= $items["category"]["level"] ?></p>
                    <p>Time Duration: <?=$items["category"]["length"] ?> Weeks</p>

                    <a href="<?= $items["link"] ?>">Explore Course</a>

                </article>
              <?php endforeach; ?> 
              </div> 
          </div>
              <p class="duration">Total Weeks: <?= $totalWeeksBeginners?> Weeks</p>

        </section>
        <!-- Featured Courses -->
        <section class="featured-courses">
          <h2>Featured Courses</h2>
          <p>Explore our popular courses and expand your knowledge.</p>
          <div class="course-container">
            <?php foreach ($courseContent as $items): ?>
              <?php
              $totalFeaturedCourseWeek += (int) $items["category"]["length"];
              if (in_array($items, $beginnerCourses)) {
                continue;

              }
              ?>

              <article class="course-card">
                  <h3><?= $items["heading"] ?></h3>

                  <img
                      src="<?= $items["imgURL"] ?>"
                      alt="<?= $items["imgAlt"] ?>"
                  >

                  <p><?= $items["intro"] ?></p>

                  <span>Category: <?= $items["category"]["type"] ?></span>

                  <p>Level: <?= $items["category"]["level"] ?></p>

                  <p>Time Duration: <?=$items["category"]["length"] ?> Weeks</p>

                  <a href="<?= $items["link"] ?>">Explore Course</a>
              </article>

            <?php endforeach; ?>
          </div>
          <p class="duration">Total Weeks: <?= $totalFeaturedCourseWeek?> Weeks</p>

        </section>

        <!-- Course Summary Section -->
        <section class="course-summary">
            <h2>Course Summary</h2>

            <?php
                $courseSummaries = getCourseSummaries($courseContent);
            ?>

            <ul>
                <?= implode("", $courseSummaries) ?>
            </ul>
        </section>

        <!-- Learning Resources -->
        <section class="learning-resources">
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
              <a href="#">Browse Notes</a>
            </article>

            <article class="resource-card">
              <h3>E-books & PDFs</h3>
              <p>
                Explore digital textbooks, reference documents, and educational
                publications.
              </p>
              <a href="#">Explore Materials</a>
            </article>

            <article class="resource-card">
              <h3>Video Tutorials</h3>
              <p>
                Improve your understanding through video lessons and practical
                demonstrations.
              </p>
              <a href="#">Watch Videos</a>
            </article>

            <article class="resource-card">
              <h3>Research Papers</h3>
              <p>
                Discover academic research, scientific publications, and
                technical references.
              </p>
              <a href="#">Read Research</a>
            </article>
          </div>
        </section>

        <!-- Recommended Courses -->
        <section class="recommended-courses">
          <h2>Recommended For You</h2>
          <p>
            Discover new subjects and develop skills beyond your current
            academic curriculum.
          </p>

          <div class="recommendation-container">
            <article>
              <h3>Cybersecurity Fundamentals</h3>
              <p>
                Learn about network security, encryption, cyber threats, and
                digital protection.
              </p>
              <a href="#">Learn More</a>
            </article>

            <article>
              <h3>Data Structures & Algorithms</h3>
              <p>
                Understand essential programming concepts, problem-solving
                techniques, and algorithms.
              </p>
              <a href="#">Learn More</a>
            </article>

            <article>
              <h3>Database Management</h3>
              <p>
                Explore database design, SQL queries, relational models, and
                data management.
              </p>
              <a href="#">Learn More</a>
            </article>
          </div>
        </section>

        <!-- Popular Learning Materials -->
        <section class="popular-materials">
          <h2>Popular Learning Materials</h2>
          <p>Explore resources frequently accessed by students.</p>

          <article>
            <h3>Introduction to Artificial Intelligence</h3>
            <p>PDF Document | 25 Pages</p>
            <a href="#">View Resource</a>
          </article>

          <article>
            <h3>Object-Oriented Programming with Java</h3>
            <p>Lecture Notes | 18 Pages</p>
            <a href="#">View Resource</a>
          </article>

          <article>
            <h3>Fundamentals of Computer Networks</h3>
            <p>Video Tutorial | 35 Minutes</p>
            <a href="#">View Resource</a>
          </article>
        </section>

        <!-- Academic Announcements -->
        <section class="announcements">
          <h2>Latest Announcements</h2>

          <article>
            <h3>New Python Learning Materials Available</h3>
            <p>
              Additional programming notes and practical exercises have been
              added to the resource library.
            </p>
            <small>Academic Resources</small>
          </article>

          <article>
            <h3>Machine Learning Workshop</h3>
            <p>
              Explore fundamental machine learning concepts and discover
              practical applications of AI.
            </p>
            <small>Upcoming Event</small>
          </article>

          <article>
            <h3>Updated Academic Resources</h3>
            <p>
              New study materials and reference documents are now available for
              students.
            </p>
            <small>Platform Update</small>
          </article>
        </section>
      </main>

      <aside class="sidebar">
        <!-- Student Profile -->
        <section class="profile">
          <img src="images/student-profile.jpg" alt="Student Profile" />
          <h3>Welcome, Student!</h3>
          <p>BSc Computer Science</p>
        </section>

        <!-- My Learning -->
        <section class="my-learning">
          <h3>My Learning</h3>
          <ul>
            <li><a href="#">Enrolled Courses</a></li>
            <li><a href="#">Recently Viewed</a></li>
            <li><a href="#">Completed Courses</a></li>
            <li><a href="#">Bookmarked Resources</a></li>
          </ul>
        </section>

        <!-- Upcoming Deadlines -->
        <section class="deadlines">
          <h3>Upcoming Deadlines</h3>

          <article>
            <h4>Python Programming</h4>
            <p>Programming Assignment</p>
            <small>Due: November 26, 2026</small>
          </article>

          <article>
            <h4>Machine Learning</h4>
            <p>Model Development Project</p>
            <small>Due: November 29, 2026</small>
          </article>

          <article>
            <h4>Database Management</h4>
            <p>SQL Practical Assessment</p>
            <small>Due: December 2, 2026</small>
          </article>
        </section>

        <!-- Recently Added -->
        <section class="recent-resources">
          <h3>Recently Added</h3>
          <ul>
            <li><a href="#">Java OOP Study Guide</a></li>
            <li><a href="#">HTML & CSS Reference</a></li>
            <li><a href="#">Introduction to Neural Networks</a></li>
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
            <li><a href="#">Home</a></li>
            <li><a href="#">Enrolled Courses</a></li>
            <li><a href="#">Browse Courses</a></li>
            <li><a href="#">Tutors</a></li>
            <li><a href="#">Bookmarks</a></li>
          </ul>
        </section>

        <!-- Learning Resources -->
        <section class="footer-resources">
          <h3>Learning Resources</h3>
          <ul>
            <li><a href="#">Lecture Notes</a></li>
            <li><a href="#">E-books & PDFs</a></li>
            <li><a href="#">Video Tutorials</a></li>
            <li><a href="#">Research Papers</a></li>
            <li><a href="#">Practice Exercises</a></li>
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
