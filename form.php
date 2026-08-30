<?php

require "config.php";
require "function.php";

ini_set('display_errors', 1);
error_reporting(E_ALL);



if (!isset($_SESSION['user_id'])) {
    header("Location: loginaccadmy.php");
    exit;
}

$userId = $_SESSION['user_id'];
$message = "";



if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = clean_string($_POST['name'] ?? '');
    $father = clean_string($_POST['father'] ?? '');
    $dob = $_POST['dob'] ?? '';
    $countrycode = clean_string($_POST['countrycode'] ?? '');
    $city = clean_string($_POST['city'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $course = $_POST['course'] ?? '';
    $phone = clean_string($_POST['phone'] ?? '');

    $photo = $_FILES['photo']['name'] ?? '';
    $tmp = $_FILES['photo']['tmp_name'] ?? '';


    // 1. VALIDATION FIRST
    if (
        $name === '' ||
        $father === '' ||
        $dob === '' ||
        $countrycode === '' ||
        $phone === '' ||
        $gender === '' ||
        $course === '' ||
        $photo === '' ||
        $city === ''
    ) {
        $message = showMessage('Please fill all fields');
        goto output;
    }

    if (!is_uploaded_file($tmp)) {
        $message = showMessage('Please upload a valid photo');
        goto output;
    }


    // 2. UPLOAD FILE — moved ONCE, right after validation
    // (this used to run twice, which is why nothing ever reached the database:
    //  the first move succeeded, the second call always failed because the
    //  temp file was already gone, and that failure short-circuited to
    //  `output` before the INSERT below ever ran)
    $uploadPath = "uploads/" . time() . "_" . basename($photo);

    if (!move_uploaded_file($tmp, $uploadPath)) {
        $message = showMessage('Photo upload failed');
        goto output;
    }


    // 3. INSERT DB
    $stmt = $pdo->prepare("
         INSERT INTO student_registration
           (user_id, name, father_name, dob, country_code, phone, city, gender, course, photo)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $userId,
        $name,
        $father,
        $dob,
        $countrycode,
        $phone,
        $city,
        $gender,
        $course,
        $uploadPath
    ]);


    header("Location: lmsdashboard.php");
    exit;
    //login passcode : Mesha12##### id : Mesha
}

output:
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="style2.css">
    <link rel="stylesheet" href="login.css">
     <link rel="stylesheet" href="signup.css">
     <link rel="stylesheet" href="form.css">
     <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
  <form id="studentform" action="form.php" method="POST"  enctype="multipart/form-data" >
    <section id="register-section"> <p id="maintext">Student's Enrollment Form</p>

  <div id="bigbox">
<div id="studentname">
    <label>
         Name : <input type="text" placeholder="Name"  name="name" id="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
    </label>
</div>

<div id="studentfather">
    <label>
        Father Name : <input type="text" placeholder="FatherName"  name="father" id="fathername" value="<?= htmlspecialchars($_POST['father'] ?? '') ?>">
    </label>
</div>
<div id="studentdob">
    <label>
           Date of Birth  : <input type="date" size="3" name="dob" id="dob1"  placeholder="Day" value="<?= htmlspecialchars($_POST['dob'] ?? '') ?>">
    </label>
</div>
<div id="studentmobile">
    <label>
         Mobile No : <input type="text" name="countrycode" size="3" value="<?= htmlspecialchars($_POST['countrycode'] ?? '+91') ?>">    -    <input type="text" id="mobile" name="phone" size="20" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
    </label>
</div>
<div id="studentgender">
    <label>
         Gender:
        Male <input type="radio" name="gender" value="male" required <?= (($_POST['gender'] ?? '') === 'male') ? 'checked' : '' ?>>
        Female <input type="radio" name="gender" value="female" <?= (($_POST['gender'] ?? '') === 'female') ? 'checked' : '' ?>>
    </label>
</div>

<div id="studentcourse">
     <label>
 Course : 
        <select name="course" required>
            <option value=""> ----select courses----</option>
            <option  value="Physics Fundamentals">Physics Fundamentals</option>
            <option value="Advance Mathematics">Advance Mathematics</option>
            <option value="General Chemistry">General Chemistry</option>
            <option value="Programming">Programming</option>
            <option value="Cybersecurity Fundamentals">Cybersecurity Fundamentals</option>
            <option value="Astrophysics">Astrophysics</option>
            <option value="Robotics">Robotics</option>
             <option value="Philosophy">Philosophy</option>
        </select>
    </label>
</div>
<div id="studentpic">
    <label>
        Choose a photo :  <input type="file" name="photo" required >  
    </label>
</div>
<div id="studentcity">
    <label>
        City  : <input type="text" name="city" size="50" id="city" placeholder="" value="<?= htmlspecialchars($_POST['city'] ?? '') ?>">
    </label>
</div>

<footer style="text-align:center;">
    
     <input type="submit" id="register" value="Register" />
    
</footer>
</div>
    </section>
  </form>  



    
     <p id="registerMsg"><?= $message ?></p>
</body>
</html>