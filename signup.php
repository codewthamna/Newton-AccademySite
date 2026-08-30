<?php


require "config.php";
require "function.php";
require "Mailer.php";

$message = "";

// 🔴 ONLY run logic when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

//CSRF CHECK
if(
    !isset($_SESSION['csrf_token'], $_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
){
    $message = showMessage('Invalid request. Please try again.');
        goto output;
}

    $username = clean_string($_POST['newusername'] ?? "");
    $email    = validate_email($_POST['newuseremail'] ?? '');
    $password = $_POST['newuserpassword'] ?? "";

    if ($username === '' || $email === '' || $password === '') {
        $message = showMessage("Please fill all fields!");
        goto output;
    }

   if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $message = showMessage('Invalid email format');
    goto output;
}

//EMAILVALIDATION
if(
    !filter_var($email,FILTER_VALIDATE_EMAIL) ||
    !checkdnsrr(substr(strrchr($email,"@"), 1), "MX")
){
     $message = showMessage('Invalid email or domain');
        goto output;
}

    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}$/', $password)) {
        $message = showMessage(
            "Password must be 6+ chars with upper, lower, number & symbol"
        );
        goto output;
    }


    //DUPLICATES CHK
    $stmt= $pdo->prepare(
        "SELECT id FROM stdata WHERE username = ? OR email = ?"
    );
    $stmt->execute([$username, $email]);

    if($stmt->fetch()){
        $message = showMessage('Username or email already exists');
        goto output;
    }

    //PASSWORD HASH
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

//EMAIL VERIFICATIOM TOKENS
$verifyToken          = bin2hex(random_bytes(32));
$verifyTokenHash      = hash('sha256',$verifyToken);
$verifyTokenExpiry    = date('Y-m-d H:i:s', time() + 1800);



   $stmt = $pdo->prepare(
            "INSERT INTO stdata (username,email,password , email_verified, email_token, email_token_expires)
             VALUES (?, ?, ?, 0, ?, ?)"
        );
       if( $stmt->execute([
        $username,
         $email,
         $hashedPassword,
        $verifyTokenHash,
        $verifyTokenExpiry
       ])){
        //VERFY LINK
        $verifyLink = "http://localhost/proj/Accadmywbsite/verify_email.php?token=" . $verifyToken;
       //EMAIL CONTENT
if (!sendVerificationEmail($email, $verifyLink)) {
    $message = showMessage("Email failed to send");
    goto output;
}
        // TEMP: show token for learning (will be email later)
        $message = showMessage(
            "Signup successful. Please check your email to verify your account.",
            'success'
         
        );
$_SESSION['user_email'] = $email;
    } else {
        $message = showMessage('Signup failed. Try again.');
    }
}

output:
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SignUp</title>
    <link rel="stylesheet" href="style2.css">
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="signup.css">
</head>
<body class="login-page">
    <form action="signup.php" method="POST">
<input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
  <div class="login-container">
    <section id="signup" class="usersigninginfo">
        <h1>Create an Account</h1>
        <div id="newUserDiv"> <label>Enter Username :</label> <input type="text" name="newusername" id="newusername"></div>
        <div id="newEmailDiv"> <label> Enter Email :</label>  <input type="email" name="newuseremail" placeholder="Example@gmail.com"  id="newuseremail"></div>
       <div id="newPasswordDiv">
  <label>Enter Password :</label>
  <div class="password-wrapper">
    <input type="password" name="newuserpassword" id="newuserpassword">
     <span class="eye-btn" id="togglePassword">👁️</span>
    
</div>
        
        <button type="submit" id="signupbtn">Sign up</button>
        <p id="signupmsg"><?= $message ?></p>
        <p>
            Already have an Account?
            <a href="loginaccadmy.php">Login</a>
        </p>
        
    </section>
    </div>
   <!--- <script src="accadmicInfo.js"></script>--->
   <!--- <script src="login.js"></script> --->
    <script src="signup.js"></script>
    </form>
</body>

</html>