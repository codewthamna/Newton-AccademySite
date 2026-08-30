<?php
require 'config.php';

//login using REMEMBER-ME
if(!isset($_SESSION['user_id']) && isset($_COOKIE['rememberToken'])){

    $token =$_COOKIE['rememberToken'];
    $hashedToken = hash('sha256', $token);
    
    $stmt = $pdo->prepare("SELECT id , username FROM stdata WHERE rememberToken = ?");
    $stmt->execute([$hashedToken]);
    $user = $stmt->fetch();

    if($user){
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
    }
}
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
    <title>Welcome . Newton Accademy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="dash.css">
</head>
<body>
    <header id="top-nav">
    <div class="nav-left">
        <button id="menu-btn" class="icon-btn" aria-label="Open student menu">
            <i class="fa-solid fa-bars"></i>
        </button>
        <span class="brand"><i class="fa-solid fa-atom"></i> Newton Accademy</span>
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
                    <li><a href="lmsdashboard.php">
                      <i class="fa-solid fa-gauge-high"></i> Dashboard </a></li>
                    <li class="danger"><a href="logoutStyle.php">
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
        <h1>Welcome  <i class="fa-solid fa-heart"></i> 
        <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
        <p class="subtitle">Click Here to register yourself!</p>
          <a href="form.php">Register</a>
    </section>
   
</main>
   <script src="dash.js"></script>
</body>
</html>
