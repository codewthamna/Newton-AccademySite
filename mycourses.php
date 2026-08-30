<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: loginaccadmy.php");
    exit;
}

$userId = $_SESSION['user_id'];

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
    <title>My Courses · Newton Academy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="mycourses.css">
</head>
<body>

<header id="top-nav">
    <div class="nav-left">
        <button id="menu-btn" class="icon-btn" aria-label="Open courses menu">
            <i class="fa-solid fa-bars"></i>
        </button>
        <span class="brand"><a href="2ndweb.html"><i class="fa-solid fa-graduation-cap"></i> Newton Academy</a></span>
    </div>

    <div id="nav-right">
        <div class="nav-item" data-menu="notif">
            <button class="icon-btn" aria-label="Notifications" id="notif-btn">
                <i class="fa-regular fa-bell"></i>
                <span class="badge">6</span>
            </button>

            <div class="dropdown note-card" id="notif-menu">
                <div class="note-head">Notifications</div>
                <ul class="note-list">
                    <li>
                        <i class="fa-solid fa-clipboard-list icon-assign"></i>
                        <div><strong>New assignment posted</strong><span>Data Structures · due Fri</span></div>
                    </li>
                    <li>
                        <i class="fa-solid fa-square-poll-vertical icon-test"></i>
                        <div><strong>Test result released</strong><span>Calculus II — 88/100</span></div>
                    </li>
                    <li>
                        <i class="fa-solid fa-bullhorn icon-note"></i>
                        <div><strong>Announcement</strong><span>Campus closed on Monday</span></div>
                    </li>
                </ul>
                <a href="#" class="note-foot">View all notifications</a>
            </div>
        </div>

        <div class="nav-item" data-menu="profile">
            <button class="profile-btn" aria-label="Profile menu" id="profile-btn">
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
        <li><a href="lmsdashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
        <li><a href="mycourses.php" class="active-link"><i class="fa-solid fa-book"></i> My Courses</a></li>
        <li><a href="students.php"><i class="fa-solid fa-users"></i> Students</a></li>
        <li><a href="mycertificates.php"><i class="fa-solid fa-folder"></i> Materials</a></li>
        <li><a href="certificates.php"><i class="fa-solid fa-certificate"></i> Certificates</a></li>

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
        <h1>My Courses</h1>
        <p class="subtitle">Track your learning progress</p>
    </section>

    <div class="layout">

        <!-- LEFT COLUMN -->
        <aside class="left-col">
            <div class="panel calendar-panel">
                <div class="calendar-head">
                    <button id="cal-prev" aria-label="Previous month"><i class="fa-solid fa-chevron-left"></i></button>
                    <h2 id="cal-month">Month Year</h2>
                    <button id="cal-next" aria-label="Next month"><i class="fa-solid fa-chevron-right"></i></button>
                </div>
                <div class="calendar-weekdays">
                    <span>S</span><span>M</span><span>T</span><span>W</span><span>T</span><span>F</span><span>S</span>
                </div>
                <div class="calendar-grid" id="cal-grid"></div>
                <div class="calendar-legend">
                    <span><i class="dot dot-today"></i> Today</span>
                    <span><i class="dot dot-event"></i> Deadline</span>
                </div>
            </div>
        </aside>

        <!-- RIGHT COLUMN -->
        <section class="right-col">

            <div class="filter-bar" role="tablist" aria-label="Filter courses">
                <button class="filter-btn active" data-filter="all">All</button>
                <button class="filter-btn" data-filter="ongoing">Ongoing</button>
                <button class="filter-btn" data-filter="completed">Completed</button>
            </div>

            <div class="cards" id="course-list">

                <article class="card" data-status="ongoing">
                    <div class="card-icon"><i class="fa-solid fa-computer"></i></div>
                    <div class="card-top">
                        <h3 class="card-title">Advanced Programming (DSA)</h3>
                        <span class="status-tag ongoing">Ongoing</span>
                    </div>
                    <p class="card-desc">Learn to become a top-class programmer — turn ideas and imagination into working software.</p>
                    <p class="teacher">Instructor: Aliya Batool</p>

                    <div class="meta-row">
                        <span><i class="fa-regular fa-clock"></i> 8 weeks</span>
                        <span><i class="fa-regular fa-calendar"></i> Last opened: 2 days ago</span>
                    </div>

                    <div class="progress-block">
                        <div class="progress-top">
                            <span>Progress</span>
                            <span class="pct">72%</span>
                        </div>
                        <div class="bar"><div class="fill" style="width:72%"></div></div>
                    </div>

                    <div class="card-actions">
                        <button class="btn btn-primary">Continue Course</button>
                        <button class="btn btn-secondary">View Syllabus</button>
                    </div>
                </article>

                <article class="card" data-status="ongoing">
                    <div class="card-icon"><i class="fa-solid fa-square-root-variable"></i></div>
                    <div class="card-top">
                        <h3 class="card-title">Advanced Calculus</h3>
                        <span class="status-tag ongoing">Ongoing</span>
                    </div>
                    <p class="card-desc">Build strong mathematical intuition and problem-solving skills for advanced calculus.</p>
                    <p class="teacher">Instructor: Hamza Adeel</p>

                    <div class="meta-row">
                        <span><i class="fa-regular fa-clock"></i> 10 weeks</span>
                        <span><i class="fa-regular fa-calendar"></i> Last opened: 5 days ago</span>
                    </div>

                    <div class="progress-block">
                        <div class="progress-top">
                            <span>Progress</span>
                            <span class="pct">68%</span>
                        </div>
                        <div class="bar"><div class="fill" style="width:68%"></div></div>
                    </div>

                    <div class="card-actions">
                        <button class="btn btn-primary">Continue Course</button>
                        <button class="btn btn-secondary">View Syllabus</button>
                    </div>
                </article>

                <article class="card" data-status="completed">
                    <div class="card-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <div class="card-top">
                        <h3 class="card-title">Cybersecurity</h3>
                        <span class="status-tag completed">Completed</span>
                    </div>
                    <p class="card-desc">Learn to secure the digital world — from network defense to ethical hacking fundamentals.</p>
                    <p class="teacher">Instructor: Aliya Batool</p>

                    <div class="meta-row">
                        <span><i class="fa-regular fa-clock"></i> 6 weeks</span>
                        <span><i class="fa-regular fa-calendar"></i> Last opened: 3 weeks ago</span>
                    </div>

                    <div class="progress-block">
                        <div class="progress-top">
                            <span>Progress</span>
                            <span class="pct">100%</span>
                        </div>
                        <div class="bar"><div class="fill" style="width:100%"></div></div>
                    </div>

                    <div class="card-actions">
                        <button class="btn btn-primary">Review Course</button>
                        <button class="btn btn-secondary">View Syllabus</button>
                    </div>
                </article>

            </div>

            <!-- EMPTY STATE -->
            <div class="empty-state" id="empty-state" hidden>
                <div class="empty-illustration">
                    <i class="fa-regular fa-folder-open"></i>
                </div>
                <p class="empty-title">You're not enrolled in any courses yet</p>
                <button class="btn btn-primary" id="browse-btn">Browse Courses</button>
            </div>

        </section>
    </div>

</main>

<script src="mycourses.js"></script>
</body>
</html>