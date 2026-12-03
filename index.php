<?php
  require_once 'functions.php';

  $featuredCourses = [
    [
      "title" => "Complete Python Course",
      "description" => "Master Python programming from scratch with our Complete Python Course, designed for beginners and aspiring developers. This course takes you step by step through the fundamentals of Python, helping you build a strong programming foundation.",
      "video" => "./Videos/python.mp4",
      "poster" => "./Photos/python.jpg",
      "alt" => "Python course preview",
      "category" => [
        "Level" => "Beginner",
        "Length" => "6 weeks"
      ]
    ],
    [
      "title" => "Full-Stack Web Development",
      "description" => "Become a skilled web developer with our Complete Web Development Course! Learn how to design, develop, and build modern, responsive, and interactive websites from scratch.",
      "video" => "./Videos/webDev.mp4",
      "poster" => "./Photos/webDev.png",
      "alt" => "Full-stack web development course preview",
      "category" => [
        "Level" => "Intermediate",
        "Length" => "12 weeks"
      ]
    ],
    [
      "title" => "Java Programming",
      "description" => "Learn Java from the ground up, from syntax and object-oriented programming to problem solving with data structures. Build the skills needed for backend development and technical interviews.",
      "video" => "./Videos/java.mp4",
      "poster" => "./Photos/java.png",
      "alt" => "Java programming course preview",
      "category" => [
        "Level" => "Beginner",
        "Length" => "8 weeks"
      ]
    ]
  ];

  //functions
  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Scholars</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <header>
    <section class="header" id="home">
      <nav>
        <div class="logo">
          <div class="logo-icon">
            <img src="./icons/scholars_logo_mark.png" alt="logo not found">
          </div>
          <h1>Scholars</h1>
        </div>

        <ul class="nav-links">
          <li><a href="#home">Home</a></li>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#certificate">Certification</a></li>
          <li><a href="#announcement">Announcements</a></li>
          <li><a href="#contact">Contacts</a></li>
        </ul>

        <div class="nav-right">
          <div class="box">
            <img src="./Photos/spidy.jpg" alt="">
          </div>
        </div>
      </nav>


      <main>
        <section class="hero">
          <div class="big-text">
            <span>Learn.</span>
            <span>Practice.</span>
            <span>Evolve.</span>
          </div>

          <figure class="video-player">
            <video autoplay muted loop>
              <source src="./Videos/firstVid.mp4" type="video/mp4">
              Your browser does not support the video element.
            </video>
          </figure>

        </section>

        <section class="below-text">
          <p>Learn at your own pace with resources designed to make every topic click.</p>
        </section>

        <section class="CTA">
          <a href="#courses" class="explore-btn">
            Explore courses
            <span class="arrow">↗</span>
          </a>
        </section>
      </main>

    </section>
  </header>

  <section class="all-courses" id="courses">

    <div class="course-section">
      <h2>Your <span class="highlight">Courses</span> Journey At Scholars</h2>
      <p>From Beginner To Job-Ready, We Guide Your Complete Journey With Skills, Projects, And Career Support.</p>
    </div>

    <!-- All courses: one foreach instead of three copied blocks -->
    <?php foreach ($featuredCourses as $index => $course): ?>
      <section class="main-container">
        <article class="container">
          <div class="counter-number"><?= sprintf("%02d", $index + 1) ?></div>

          <video width="400" height="240" controls poster="<?= $course["poster"] ?>" aria-label="<?= $course["alt"] ?>">
            <source src="<?= $course["video"] ?>" type="video/mp4">
            your browser does not support video playback.
          </video>

          <div class="course-content">
            <h2 class="course-title"><?= $course["title"] ?></h2>
            <p class="course-description"><?= $course["description"] ?></p>
            <span class="course-level"><?= $course["category"]["Level"] ?></span>
            <span class="course-length"><?= $course["category"]["Length"] ?></span>
          </div>
        </article>
      </section>
    <?php endforeach; ?>

    <!-- Task 3.1: array_filter (through getCoursesByLevel) -->
    <div class="course-section">
      <h2><span class="highlight">Beginner</span> Courses</h2>
      <p>New to coding? Start with these.</p>
    </div>

    <?php foreach (array_values($beginnerCourses) as $index => $course): ?>
      <section class="main-container">
        <article class="container">
          <div class="counter-number"><?= sprintf("%02d", $index + 1) ?></div>

          <video width="400" height="240" controls poster="<?= $course["poster"] ?>" aria-label="<?= $course["alt"] ?>">
            <source src="<?= $course["video"] ?>" type="video/mp4">
            your browser does not support video playback.
          </video>

          <div class="course-content">
            <h2 class="course-title"><?= $course["title"] ?></h2>
            <p class="course-description"><?= $course["description"] ?></p>
            <span class="course-level"><?= $course["category"]["Level"] ?></span>
            <span class="course-length"><?= $course["category"]["Length"] ?></span>
          </div>
        </article>
      </section>
    <?php endforeach; ?>

    <!-- Task 3.2: array_map (through getCourseSummaries) -->
    <div class="course-section">
      <h2>Course <span class="highlight">at a glance</span></h2>
    </div>

    <ul class="course-summary">
      <?php foreach ($courseSummaries as $summary): ?>
        <li><?= $summary ?></li>
      <?php endforeach; ?>
    </ul>

    <!-- Task 3.3: array_reduce (through getTotalWeeks) -->
    <p class="total-study-time">Total study time: <?= formatDuration($totalWeeks) ?></p>

  </section>

  <article class="all-courses" id="certificate">
    <div class="course-section">
      <h2>Most Popular <span class="highlight">Certificate</span> Courses</h2>
      <p>From classroom learning to career success, build real skills that get you hired.</p>
    </div>

    <div class="topics">
      <ul>
        <li>All</li>
        <li>Web Development</li>
        <li>Python with Data Science</li>
        <li>Java & DSA</li>
      </ul>
    </div>

    <section class="certification">
      <figure class="certification-card">
        <img
          src="https://media2.dev.to/dynamic/image/width=1080,height=1080,fit=cover,gravity=auto,format=auto/https%3A%2F%2Fdev-to-uploads.s3.amazonaws.com%2Fuploads%2Farticles%2Fulpsdawpjgkgag62pu0k.png"
          alt="Full Stack Development">

        <figcaption>
          <h3>Full Stack Web Development with Gen AI</h3>
          <p>Learn in a focused, distraction-free classroom environment with expert mentors.</p>
          <audio controls preload="none">
            <source src="./audio/audio.mp3" type="audio/mpeg">
            Your browser does not support the audio element.
          </audio>
          <a href="#">Explore More</a>
        </figcaption>
      </figure>

      <figure class="certification-card">
        <img src="https://m.media-amazon.com/images/I/81Eo0DdsXSL._AC_UF894,1000_QL80_.jpg"
          alt="Full Stack Development">

        <figcaption>
          <h3>Python Data Science with Gen AI</h3>
          <p>Learn in a focused, distraction-free classroom environment with expert mentors.</p>
          <audio controls preload="none">
            <source src="" type="audio/mpeg">
            Your browser does not support the audio element.
          </audio>
          <a href="#">Explore More</a>
        </figcaption>
      </figure>

      <figure class="certification-card">
        <img
          src="https://cdn.hashnode.com/res/hashnode/image/upload/v1675180430218/c3cc52ca-23e7-4373-8b8e-97355d07ece4.jpeg"
          alt="Campus Placement">

        <figcaption>
          <h3>Java & DSA</h3>
          <p>Learn in a focused, distraction-free classroom environment with expert mentors.</p>
          <audio controls preload="none">
            <source src="" type="audio/mpeg">
            Your browser does not support the audio element.
          </audio>
          <a href="#">Explore More</a>
        </figcaption>
      </figure>
    </section>
  </article>


  <aside class="announcement-section all-courses" id="announcement">

    <div class="course-section">
      <h2>Latest <span class="highlight">Announcements</span></h2>
      <p>Stay informed. Stay ahead. Never miss an update.</p>
    </div>

    <div class="announcement-list">
      <article class="announcement-item">
        <span class="announcement-number">01</span>
        <div class="announcement-info">
          <h3>New Learning Materials Available</h3>
          <p>
            New study materials and programming resources
            have been added to the learning platform.
          </p>
        </div>
        <span class="announcement-date">20 Nov, 2026</span>
      </article>


      <article class="announcement-item">
        <span class="announcement-number">02</span>
        <div class="announcement-info">
          <h3>Java Programming Workshop</h3>
          <p>
            Join our upcoming workshop to improve your
            Java programming and problem-solving skills.
          </p>
        </div>
        <span class="announcement-date">22 Nov, 2026</span>
      </article>


      <article class="announcement-item">
        <span class="announcement-number">03</span>
        <div class="announcement-info">
          <h3>Assignment Submission Deadline</h3>
          <p>
            Make sure to complete and submit your Full Stack
            Development assignment before the deadline.
          </p>
        </div>
        <span class="announcement-date">26 Nov, 2026</span>
      </article>

    </div>

    <a href="" class="announcement-link">
      View All Announcements
    </a>
  </aside>


  <footer id="contact">

    <div class="logoAndlinks">

      <div class="all-logos">
        <div class="scholars-logo">
          <img src="./icons/scholars_logo_mark_white.png" alt="">
        </div>

        <div class="social-media-icons">
          <img src="./icons/instagram-fill.svg" alt="">
          <img src="./icons/discord-fill.svg" alt="">
          <img src="./icons/linkedin-box-fill.svg" alt="">
          <img src="./icons/twitter-x-line.svg" alt="">
        </div>
      </div>

      <div class="bottom-links">
        <div class="about">
          <h3>ABOUT</h3>
          <ul>
            <li>About Us</li>
            <li>Support</li>
            <li>Terms and Condition</li>
            <li>Privacy Policy</li>
          </ul>
        </div>

        <div class="company">
          <h3>COMPANY</h3>
          <ul>
            <li>Discord</li>
            <li>Pricing and Refund</li>
            <li>Jobs</li>
          </ul>
        </div>

        <div class="contact">
          <h3>CONTACT</h3>
          <ul>
            <li>+911 9865467941</li>
            <li>helloscholars@gmail.com</li>
            <li>scholars.com</li>
          </ul>
        </div>
      </div>
    </div>
  </footer>

</body>

</html>