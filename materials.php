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
    <title>Materials · Newton Academy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="materials.css">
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
        <li><a href="students.php"><i class="fa-solid fa-users"></i> Students</a></li>
        <li><a href="materials.php" class="active-link"><i class="fa-solid fa-folder"></i> Materials</a></li>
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
        <h1>Material</h1>
        <p class="subtitle">Access study resources for your enrolled courses</p>
    </section>


    <section class="header-block2">
        <p class="div-parah"><i class="fa-solid fa-book"></i> Course Categories</p>
    </section>

    <section class="summary-cards">

        <div class="stat-cards" tabindex="0" role="button">
            <div class="stat-icon"><i class="fa-solid fa-atom"></i></div>
            <div class="stat-info">
                <span class="stat-label">Physics Fundamentals</span>
                <span class="stat-label">Instructor : Mr Hamza</span>
                <button class="opncourse">Open</button>
            </div>
        </div>

        <div class="stat-cards" tabindex="0" role="button">
            <div class="stat-icon"><i class="fa-solid fa-infinity"></i></div>
            <div class="stat-info">
                <span class="stat-label">Advance Mathematics</span>
                <span class="stat-label">Instructor : Mr Ali</span>
                <button class="opncourse">Open</button>
            </div>
        </div>

        <div class="stat-cards" tabindex="0" role="button">
            <div class="stat-icon"><i class="fa-solid fa-flask-vial"></i></div>
            <div class="stat-info">
                <span class="stat-label">General Chemistry</span>
                <span class="stat-label">Instructor : Mrs Aliya </span>
                <button class="opncourse">Open</button>
            </div>
        </div>

        <div class="stat-cards" tabindex="0" role="button">
            <div class="stat-icon"><i class="fa-brands fa-free-code-camp"></i></div>
            <div class="stat-info">
                <span class="stat-label">Programming for Scientists</span>
                <span class="stat-label">Instructor : Mrs Amna </span>
                <button class="opncourse">Open</button>
            </div>
        </div>

        <div class="stat-cards" tabindex="0" role="button">
            <div class="stat-icon"><i class="fa-solid fa-shield"></i></div>
            <div class="stat-info">
                <span class="stat-label">Cybersecurity Fundamentals</span>
                <span class="stat-label">Instructor : Mr Obaid</span>
                <button class="opncourse">Open</button>
            </div>
        </div>

        <div class="stat-cards" tabindex="0" role="button">
            <div class="stat-icon"><i class="fa-brands fa-space-awesome"></i></div>
            <div class="stat-info">
                <span class="stat-label">Astrophysics</span>
                <span class="stat-label">Instructor : Mr Saad</span>
                <button class="opncourse">Open</button>
            </div>
        </div>

        <div class="stat-cards" tabindex="0" role="button">
            <div class="stat-icon"><i class="fa-solid fa-robot"></i></div>
            <div class="stat-info">
                <span class="stat-label">Robotics</span>
                <span class="stat-label">Instructor : Mr Adeel</span>
                <button class="opncourse">Open</button>
            </div>
        </div>

        <div class="stat-cards" tabindex="0" role="button">
            <div class="stat-icon"><i class="fa-solid fa-yin-yang"></i></div>
            <div class="stat-info">
                <span class="stat-label">Philosophy</span>
                <span class="stat-label">Instructor : Mr Bilal</span>
                <button class="opncourse">Open</button>
            </div>
        </div>

    </section>

</main>

<script src="materials.js"></script>
</body>
</html>