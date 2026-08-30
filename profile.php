<?php



// login passcode Lalite123@##### -> login name Lawlite  // nwe pascode i updated in chng pascode col-> Mug23$$$$%
require 'config.php';
require 'function.php';

//CHK LOG IN

 if(!isset($_SESSION['user_id'])) {
     header("Location: loginaccadmy.php");
    exit;
 }

//user_id a database column.
//In student_registration table

//GET LOGED IN USER ID
 $userId = $_SESSION['user_id'];


 //  IF USER UPDATES HIS PROFILE INFO THEN WE DO A POST REQ
 if ($_SERVER['REQUEST_METHOD'] === 'POST' ) {


     // CHANGE PASSWORD CODE
     if(isset($_POST['change_password'])) {

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // CHK IF EMPTYY
        if($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
        exit("Please fill all password fields.");
         }

         //CHK IF NEW PASWORD MATCHES 
         if($newPassword != $confirmPassword) {
            exit("Password is incorrect!.");
         }

         // CHK PASSWORD LENGHT
         if(strlen($newPassword) < 8){
            exit("New password must be 8 characters long.");
         }

         // GET CURRENT HASH PASWORD FROM DB
         $stmt = $pdo->prepare("
              SELECT password
              FROM stdata
              WHERE id = ?
              ");

        $stmt->execute([$userId]);

        $userPassword = $stmt->fetchColumn();

        if(!$userPassword){
            exit("Password not found!.");
        }

        // CHK CURRENT ENTERD  PASSWORD WITH DB STORED OLD PASWORD
        if(!password_verify($currentPassword, $userPassword)) {
            //IF the current password does NOT match the password stored in the database, stop and say the password is incorrect.
            exit("Current password is incorrect!.");
        }

        // HASH NEW PASSWORD
        $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);

        // UPDATE PASSWORD IN DB
        $stmt = $pdo->prepare("
            UPDATE stdata
            SET password = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $newPasswordHash,
            $userId
        ]);

         // RELOAD PROFILE
             header("Location: profile.php");
             exit;
     }

    // EDITING PROFILE PIC
    if(isset($_FILES['photo'])) {
        $photo = $_FILES['photo'];

        // CHK IF UPLOAD WAS SUCCESS
        if($photo['error'] !== UPLOAD_ERR_OK){
            exit("Photo upload fail!.");
        }

        // ALOW DIFF FILE TYPES
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        // IF ANYOTHER TYPE OF FILE IS ENTERD
        if(!in_array($photo['type'], $allowedTypes)) {
            exit("Only JPG, PNG and WEBP images are allowed.");
        }

        // MAXIMUM PIC SIZE 2MBS
        if($photo['size'] > 2 * 1024 * 1024) {
            exit("Photo must be less than 2MB.");
        }

        // CREATE UNIQUE FILE NAME
        $extension = pathinfo($photo['name'], PATHINFO_EXTENSION);

        // GIVING FILE A RANDOM UNIQUE NAME
        $fileName = uniqid('profile_', true) . '.' . $extension;

        // WHERE TO SAVE UPLOADED PHOTO
        $uploadFolder = 'upload/profile/';

        // CREATE FOLDER IF IT DOESNT EXITSS
        if(!is_dir($uploadFolder)) {
            mkdir($uploadFolder, 0777, true);
        }

        // FINAL PATH
        $filePath = $uploadFolder . $fileName;

        // MOVE UPLOADED FILE
        if(!move_uploaded_file($photo['tmp_name'], $filePath)) {
            exit("Could not save the photo!.");
        }

        // SAVE PHOTO PATH IN DB
        $stmt = $pdo->prepare("
        UPDATE student_registration
        SET photo = ?
        WHERE user_id = ?
        ");


        $stmt->execute([
            $filePath,
            $userId
        ]);


         // Reload profile
         header("Location: profile.php");
         exit;

    }

     $name = trim($_POST['full_name'] ?? '');
     $username = trim($_POST['username'] ?? '');
     $email = trim($_POST['email'] ?? '');
     $phone = trim($_POST['phone'] ?? '');
     $bio = $_POST['bio'] ?? '';

     //CHK FEILDS SHOLDNT BE EMPTY
     if($name === '' || $username === '' || $email === ''){
        exit("Please Fill All Feilds!.");
     }

     
     // CHK EMAIL FORMAT
     if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        exit("Invalid Email Address!.");
     }

     // UPDATE QUREY
     $stmt = $pdo->prepare("
         UPDATE stdata
         SET username = ?, email = ?
         WHERE id = ?
        ");

    $stmt->execute([
        $username,
        $email,
        $userId
    ]);

    // UPADATE STUDENTS PROFILE INFO
    $stmt = $pdo->prepare("
        UPDATE student_registration
        SET name = ?, phone = ?, bio = ?
        WHERE user_id = ?
    ");

    $stmt->execute([
        $name,
        $phone,
        $bio,
        $userId
    ]);


    // Reload the page
    header("Location: profile.php");
    exit;

 }

//WE USED "LEFT JOIN" BECZ Give me the user even if their registration information is missing
//LEFT JOIN starts from stdata is left table.
//registration table is the table you're joining onto it.

$stmt = $pdo->prepare("
    SELECT
    s.id,
    s.username,
    s.email,
    s.email_verified,


    r.name,
    r.father_name,
    r.dob,
    r.country_code,
    r.phone,
    r.city,
    r.gender,
    r.course,
    r.bio,
    r.photo

FROM stdata s

LEFT JOIN student_registration r 
      ON r.user_id = s.id

WHERE s.id = ?

    LIMIT 1
");


$stmt->execute([$userId]);

$user = $stmt->fetch();

if( !$user) {
    exit("User not found!.");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile · Newton Academy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="myprofile.css">
</head>
<body>

<header id="top-nav">

    <div class="nav-left">
        <button id="menu-btn" class="icon-btn" aria-label="Open course menu">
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
                <img src="<?= htmlspecialchars($user['photo'] ?? 'default-avatar.png') ?>"
                     alt="Profile photo"
                     id="avatar-preview">
            </button>
            <div class="dropdown note-card" id="profile-menu">
                <div class="note-head profile-head">
                    <img src="<?= htmlspecialchars($user['photo'] ?? 'default-avatar.png') ?>"
                         alt="Profile photo"
                        id="avatar-preview">
                    <div><strong><?= htmlspecialchars($user['name'] ?? 'Student') ?></strong></div>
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
        <h1>My Profile</h1>
        <p class="subtitle">Manage your personal information</p>
    </section>

    
    <!-- 2. PROFILE PHOTO -->
<section class="panel photo-panel">

    <div class="avatar-wrap">
        <img
            src="<?= htmlspecialchars($user['photo'] ?? 'default-avatar.png') ?>"
            alt="Profile photo"
            id="avatar-preview"
        >
    </div>

    <form action="profile.php" method="POST" enctype="multipart/form-data">
      <!--- CHOOSE FILE BUTTTON --->
        <input
            type="file"
            id="avatar-input"
            name="photo"
            accept="image/png, image/jpeg, image/webp"
            required
        >

        <button type="submit" class="btn btn-primary">
            Upload Photo
        </button>

    </form>


 </section>

    <!-- 3. BASIC INFO CARD (display only) -->
    <section class="panel info-card" id="info-view">
        <div class="info-card-head">
            <h2>Basic Information</h2>
            <button  type="submit"  class="btn btn-primary" id="edit-profile-btn">
                <i class="fa-solid fa-pen"></i> Edit Profile
            </button>

        </div>

        <div class="info-grid">
            <div class="info-item">
                <span class="label">Full Name</span>
                <span class="value" id="view-name">
                    <?= htmlspecialchars($user['name'] ?? 'Not provided') ?>
                </span>
            </div>
            <div class="info-item">
                <span class="label">Username</span>
                <span class="value" id="view-username">
                    <?= htmlspecialchars($user['username']) ?>
                </span>
            </div>
            <div class="info-item">
                <span class="label">Email Address</span>
                <span class="value" id="view-email">
                    <?= htmlspecialchars($user['email']) ?>
                </span>
            </div>
            <div class="info-item">
                <span class="label">Role</span>
                <span class="value"><span class="role-tag">Student</span></span>
            </div>
            <div class="info-item">
                <span class="label">Account Status</span>
                <span class="value">
                    <span class="status-tag ok">Active</span>
                    <span class="status-tag verified"><i class="fa-solid fa-circle-check"></i> Verified</span>
                </span>
            </div>
        </div>
    </section>

    <!-- 4. EDIT PROFILE FORM (hidden until "Edit Profile" is clicked) -->
    <section class="panel edit-card" id="info-edit" hidden>
        <h2>Edit Profile</h2>

        <form class="edit-form" id="edit-form"  action="profile.php" method="POST" enctype="multipart/form-data">
            <label>
                Full Name
                <input type="text" name="full_name" id="input-name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
            </label>

            <label>
                Username
                <input type="text" name="username" id="input-username" value="<?= htmlspecialchars($user['username'] ?? '') ?>" required>
            </label>

            <label>
                Email
                <input type="email" name="email" id="input-email" value="<?= htmlspecialchars($user['email']) ?>">
            </label>

            <label>
                Phone <span class="optional">(optional)</span>
                <input type="tel" name="phone" id="input-phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
            </label>

            <label class="full-width">
                Bio <span class="optional">(optional)</span>
                <textarea name="bio" id="input-bio" maxlength="200" rows="3" placeholder="Tell us a little about yourself">
                    <?= htmlspecialchars($user['bio'] ?? '') ?>
                </textarea>
            </label>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <button type="button" class="btn btn-secondary" id="cancel-edit-btn">Cancel</button>
            </div>
        </form>
    </section>

    <!-- 5. NOTIFICATION SETTINGS -->
    <section class="panel notif-card">
        <h2>Notification Settings</h2>

        <div class="notif-list">
            <label class="toggle-row">
                <span>Email notifications</span>
                <span class="switch">
                    <input type="checkbox" id="notif-email" checked>
                    <span class="slider"></span>
                </span>
            </label>

            <label class="toggle-row">
                <span>Course updates</span>
                <span class="switch">
                    <input type="checkbox" id="notif-course" checked>
                    <span class="slider"></span>
                </span>
            </label>

            <label class="toggle-row">
                <span>Assignment alerts</span>
                <span class="switch">
                    <input type="checkbox" id="notif-assignment" checked>
                    <span class="slider"></span>
                </span>
            </label>

            <button type="button" class="btn btn-primary btn-small" id="save-notif-btn">Save Preferences</button>
        </div>
    </section>

    <!-- 6. SECURITY -->
    <section class="panel security-card">
        <h2>Security</h2>

        <div class="security-row">
            <div>
                <strong>Password</strong>
                <p>Last changed a while ago — keep it fresh.</p>
            </div>
            <button class="btn btn-secondary" id="change-password-btn">Change Password</button>
        </div>

        <!---<div class="security-row">
            <div>
                <strong>Last Login</strong>
                <p>Jul 4, 2026 · 9:12 AM</p>
            </div>
        </div> --->

        <!-- Change password form, hidden until requested -->
        <form class="password-form" method="POST" action="profile.php" id="password-form" hidden>
            <input type="hidden" name="change_password" value="1">
            <label>
                Current Password
                <input type="password" name="current_password" required>
            </label>
            <label>
                New Password
                <input type="password" name="new_password" minlength="8" required>
            </label>
            <label>
                Confirm New Password
                <input type="password" name="confirm_password" minlength="8" required>
            </label>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Password</button>
                <button type="button" class="btn btn-secondary" id="cancel-password-btn">Cancel</button>
            </div>
        </form>
    </section>

    <!-- 7. ACCOUNT ACTIONS -->
    <section class="panel account-actions">
        <a href="logout.php" class="btn btn-secondary"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        <!--<button class="btn btn-danger-ghost" id="deactivate-btn">Deactivate Account</button> -->
    </section>

</main>

<script src="myprofile.js"></script>

</body>
</html>