<?php

require 'config.php';

//if user dosnt have session cookies re directs to login
    if(!isset($_SESSION['user_id'])){
        header("Location: loginaccadmy.php");
        exit;
    }

    // GET LOGGED-IN USERS PROFILE PIC CODE
    $userId = $_SESSION['user_id'];
 
    // ASK DB FOR THE PROFILE PIC
    $stmt = $pdo->prepare("
         SELECT r.name, r.photo
         FROM student_registration r
         WHERE r.user_id = ? 
        ");

    $stmt->execute([$userId]);

    $user = $stmt->fetch();

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard · Newton Academy</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="dashboard.css">
</head>
<body>

<header class="top-nav">
  <div class="nav-left">
    <button id="menu-btn" class="icon-btn" aria-label="Open menu"><i class="fa-solid fa-bars"></i></button>
    <span class="brand"><a href="2ndweb.html"><i class="fa-solid fa-graduation-cap"></i> Newton Academy</a></span>
  </div>

  <div class="nav-right">

    <div class="nav-item" data-menu="notif">
      <button class="icon-btn" aria-label="Notifications">
        <i class="fa-regular fa-bell"></i>
        <span class="badge">4</span>
      </button>
      <div class="dropdown note-card" id="notif-menu">
        <div class="note-head">Notifications</div>
        <ul class="note-list">
          <li><i class="fa-solid fa-clipboard-list icon-assign"></i>
            <div><strong>New assignment posted</strong><span>Data Structures · due Fri</span></div>
          </li>
          <li><i class="fa-solid fa-square-poll-vertical icon-test"></i>
            <div><strong>Test result released</strong><span>Calculus II — 88/100</span></div>
          </li>
          <li><i class="fa-solid fa-bullhorn icon-note"></i>
            <div><strong>Announcement</strong><span>Campus closed on Monday</span></div>
          </li>
        </ul>
        <a href="#" class="note-foot">View all notifications</a>
      </div>
    </div>

    <div class="nav-item" data-menu="settings">
      <button class="icon-btn" aria-label="Settings"><i class="fa-solid fa-gear"></i></button>
      <div class="dropdown note-card" id="settings-menu">
        <div class="note-head">Settings</div>
        <ul class="note-list plain">
          <li><i class="fa-regular fa-user"></i> Account</li>
          <li><i class="fa-solid fa-shield-halved"></i> Security</li>
          <li><i class="fa-solid fa-sliders"></i> Preferences</li>
        </ul>
      </div>
    </div>

    <div class="nav-item" data-menu="profile">
      <button class="profile-btn" aria-label="Profile menu">
        <img src="<?= htmlspecialchars(($user['photo'] ?? 'default-avatar.png')) ?>" alt="Profile Photo">
      </button>
      <div class="dropdown note-card" id="profile-menu">
        <div class="note-head profile-head">
          <img src="<?= htmlspecialchars(($user['photo'] ?? 'default-avatar.png')) ?>" alt="Profile Photo">
          <div><strong><?= htmlspecialchars($user['name'] ?? $_SESSION['username']) ?></strong><span>Grade 11 · Section B</span></div>
        </div>
        <ul class="note-list plain">
          <li><a href="profile.php">
            <i class="fa-regular fa-id-badge"></i> View profile </a></li>
          <li><a href="lmsdashboard.html">
            <i class="fa-solid fa-gauge-high"></i> Dashboard </a></li>
          <li class="danger"><a href="logout.html">
            <i class="fa-solid fa-right-from-bracket"></i> Log out </a></li>
        </ul>
      </div>
    </div>

  </div>
</header>

<aside id="sidebar">
  <div class="sidebar-header">
    <i class="fa-solid fa-graduation-cap"></i> <span id="lms">LMS</span>
    <button id="sidebar-toggle" aria-label="Close menu">
      <span></span>
      <span></span>
      <span></span>
    </button>
  </div>
  <ul class="sidebar-menu">
    <li><a href="lmsdashboard.php"  class="active-link"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
        <li><a href="mycourses.php"><i class="fa-solid fa-book"></i> My Courses</a></li>
        <li><a href="students.php"><i class="fa-solid fa-users"></i> Students</a></li>
        <li><a href="materials.php"><i class="fa-solid fa-folder"></i> Materials</a></li>
        <li><a href="mycertificates.php"><i class="fa-solid fa-certificate"></i> Certificates</a></li>

        <li class="usersInfo">
            <button class="icon-btn" id="account-toggle" aria-expanded="false">
                <i class="fa-solid fa-user"></i> Account
                <i class="fa-solid fa-caret-down"></i>
            </button>

            <ul class="userInfoOptn" id="account-submenu">
                <li><a href="profile.php"><i class="fa-solid fa-user"></i> Profile</a></li>
                <li><a href="logoutStyle.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </li> 
        
  </ul>
</aside>
<div class="overlay" id="overlay"></div>

<main class="main">

  <section class="header-block">
    <h1>Dashboard</h1>
    <p class="welcome">Hi <strong><?= htmlspecialchars($user['name']) ?></strong>, welcome to your LMS dashboard <span aria-hidden="true">👋</span></p>
  </section>

  <section class="cards" aria-label="Quick summary">
    <button class="card">
      <i class="fa-solid fa-user-graduate card-icon" style="--tint:#C08A2E"></i>
      <div class="card-num">120</div>
      <div class="card-label">Students enrolled</div>
    </button>
    <button class="card">
      <i class="fa-solid fa-square-poll-vertical card-icon" style="--tint:#2F7D5D"></i>
      <div class="card-num">8</div>
      <div class="card-label">Tests · 3 upcoming</div>
    </button>
    <button class="card">
      <i class="fa-solid fa-book-open card-icon" style="--tint:#3E5C8A"></i>
      <div class="card-num">15</div>
      <div class="card-label">Active enrollments</div>
    </button>
    <button class="card">
      <i class="fa-solid fa-clipboard-list card-icon" style="--tint:#B0492F"></i>
      <div class="card-num">6</div>
      <div class="card-label">Assignments pending</div>
    </button>
  </section>

  <section class="split">

    <div class="panel">
      <h2><i class="fa-solid fa-chart-simple"></i> Learning progress</h2>
      <ul class="progress-list">
        <li>
          <div class="progress-top">
            <span>Advance Programming</span>
            <span class="pct">72%</span>
          </div>
          <div class="bar"><div class="fill" style="width:72%"></div></div>
          <button class="resume-btn">Resume</button>
        </li>
        <li>
          <div class="progress-top">
            <span>Calculus II</span>
            <span class="pct">45%</span>
          </div>
          <div class="bar"><div class="fill" style="width:45%"></div></div>
          <button class="resume-btn">Resume</button>
        </li>
        <li>
          <div class="progress-top">
            <span>Plato Philosophy</span>
            <span class="pct">90%</span>
          </div>
          <div class="bar"><div class="fill" style="width:90%"></div></div>
          <button class="resume-btn">Resume</button>
        </li>
      </ul>
    </div>

    <div class="panel">
      <h2><i class="fa-regular fa-clock"></i> Recent activity</h2>
      <ul class="activity-list">
        <li>
          <i class="fa-solid fa-square-poll-vertical icon-test"></i>
          <div><strong>Test attempted</strong><span>Calculus II — Unit 4 quiz</span></div>
          <time>2h ago</time>
        </li>
        <li>
          <i class="fa-solid fa-clipboard-check icon-assign"></i>
          <div><strong>Assignment submitted</strong><span>DSA — Linked List lab</span></div>
          <time>Yesterday</time>
        </li>
        <li>
          <i class="fa-solid fa-file-circle-plus icon-note"></i>
          <div><strong>New material added</strong><span>History — Chapter 9 slides</span></div>
          <time>2 days ago</time>
        </li>
      </ul>
    </div>

  </section>

  <section class="panel">
    <h2><i class="fa-solid fa-bullhorn"></i> Announcements</h2>
    <ul class="announce-list">
      <li><span class="tag tag-msg">Instructor</span> Ms. Rivera posted feedback on the DSA lab — check comments before Friday.</li>
      <li><span class="tag tag-alert">Exam</span> Calculus II midterm moved to next Tuesday, 10:00 AM.</li>
      <li><span class="tag tag-sys">System</span> Scheduled maintenance tonight, 11 PM–1 AM. LMS may be briefly unavailable.</li>
      <li><span class="tag tag-msg">Instructor</span> World History reading group meets Thursday in Room 204.</li>
    </ul>
  </section>

  <section class="quick-actions">
    <h2 class="sr-only">Quick actions</h2>
    <button class="action-tile"><i class="fa-solid fa-circle-plus"></i> Enroll in course</button>
    <button class="action-tile"><i class="fa-solid fa-folder-open"></i> View materials</button>
    <button class="action-tile"><i class="fa-solid fa-flask"></i> Take a test</button>
    <button class="action-tile"><i class="fa-solid fa-chart-column"></i> View results</button>
  </section>

</main>

<footer class="site-footer">
  <div class="footer-links">
    <a href="#"><i class="fa-regular fa-circle-question"></i> Help &amp; support</a>
    <a href="#"><i class="fa-solid fa-list-check"></i> FAQ</a>
    <a href="#"><i class="fa-regular fa-envelope"></i> Contact instructor</a>
  </div>
  <div class="footer-meta">Newton Academy LMS · v1.0 · © 2026</div>
</footer>

<script src="dashboard.js"></script>
</body>
</html>