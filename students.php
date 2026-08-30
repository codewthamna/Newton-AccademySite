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

// GET ALL STUDENTS DATA TO BE DISPLAYED ON TABLE
$stmt = $pdo->query("
      SELECT 
       r.user_id,
       r.name,
       r.phone,
       r.city,
       r.course,
       r.photo,
       s.username,
       s.email
    FROM student_registration r
    INNER JOIN stdata s
        ON r.user_id = s.id
    ");

$students = $stmt->fetchAll();

$totalStudents = count($students);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students · Newton Academy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="students.css">
</head>
<body>

<header id="top-nav">
    <div class="nav-left">
        <button id="menu-btn" class="icon-btn" aria-label="Open student menu">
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
        <li><a href="mycourses.php"><i class="fa-solid fa-book"></i> My Courses</a></li>
        <li><a href="students.php" class="active-link"><i class="fa-solid fa-users"></i> Students</a></li>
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

<main id="main">

    <section class="header-block">
        <h1>Students</h1>
        <p class="subtitle">Manage enrolled students</p>
    </section>

    <!-- TOP SUMMARY -->
    <section class="summary-row">

        <div class="summary-cards">
            <button class="stat-card active" data-filter="all">
                <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                <div class="stat-info">
                    <span class="stat-value" id="stat-total">0</span>
                    <span class="stat-label">Total Students</span>
                </div>
            </button>

            <button class="stat-card" data-filter="active">
                <div class="stat-icon icon-active"><i class="fa-solid fa-bolt"></i></div>
                <div class="stat-info">
                    <span class="stat-value" id="stat-active">0</span>
                    <span class="stat-label">Active Students</span>
                </div>
            </button>

            <button class="stat-card" data-filter="new">
                <div class="stat-icon icon-new"><i class="fa-solid fa-user-plus"></i></div>
                <div class="stat-info">
                    <span class="stat-value" id="stat-new">0</span>
                    <span class="stat-label">New Enrollments</span>
                </div>
            </button>

            <button class="stat-card" data-filter="completed">
                <div class="stat-icon icon-completed"><i class="fa-solid fa-circle-check"></i></div>
                <div class="stat-info">
                    <span class="stat-value" id="stat-completed">0</span>
                    <span class="stat-label">Completed Courses</span>
                </div>
            </button>
        </div>

        <!-- LEETCODE-STYLE RING: total students at a glance -->
        <div class="ring-card">
            <svg viewBox="0 0 140 140" class="ring-svg">
                <defs>
                    <linearGradient id="ring-gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#2f7de1"></stop>
                        <stop offset="100%" stop-color="#9b8cf0"></stop>
                    </linearGradient>
                </defs>
                <circle class="ring-track" cx="70" cy="70" r="58"></circle>
                <circle class="ring-fill" id="ring-fill" cx="70" cy="70" r="58"></circle>
            </svg>
            <div class="ring-center">
                <span class="ring-number" id="ring-number">
                    <?= $totalStudents ?>
                </span>
                <span class="ring-caption">Students</span>
            </div>
        </div>

    </section>

    <!-- STUDENTS TABLE -->
    <section class="panel table-panel">

        <div class="table-head">
            <h2>Enrolled Students</h2>
            <div class="table-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="search-input" placeholder="Search by name or ID">
            </div>
        </div>

        <div class="table-scroll">
            <table class="students-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Student ID</th>
                        <th>Email</th>
                        <th>Enrolled Course</th>
                        <th>Enrollment Date</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="student-tbody">
                    <?php foreach ($students as $student): ?> 
                        <tr class="student-row" >

                            <td>
                                <div class="student-cell">
                                    <img
                                        src="<?= htmlspecialchars($student['photo'] ?? 'default-avatar.png') ?>"
                                        alt="Profile photo"
                                    >
                                    <span class="s-name">
                                        <?= htmlspecialchars($student['name']) ?>
                                    </span>
                        </div>
                    </td>

                    <td class ="mono">
                        <?= htmlspecialchars($student['user_id']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($student['email']) ?>
                    </td>

                    <td class="mono">
                        <?= htmlspecialchars($student['course'] ?? 'Not enrolled') ?>
                    </td>

                    <td class ="mono">
                        -
                    </td>

                    <td>
                        <span class ="status-pill active">
                            Active
                        </span>
                    </td>

                    <td>
                        <button class ="view-btn">
                            View <i class="fa-solid fa-chevron-down"></i>
                        </button>
                    </td>

                    </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>

        <p class="empty-row" id="empty-row" hidden>No students match your search or filter.</p>
    </section>

</main>

<script src="students.js"></script>
</body>
</html>