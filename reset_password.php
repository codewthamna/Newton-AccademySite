<?php

require 'config.php';
require 'function.php';

$message = "";
$messageType = "";

$token = $_GET['token'] ?? '';

if($token === ''){
    $message = "Invalid reset link.";
    $messageType = "error";
    goto output;
}

$tokenHash = hash('sha256', $token);

$stmt = $pdo->prepare(
    "SELECT id, username, email, password_reset_expires
     FROM stdata
     WHERE password_reset_token = ?"
);

$stmt->execute([$tokenHash]);

$user = $stmt->fetch();

if(!$user){
    $message = "Invalid or already used reset link.";
    $messageType = "error";
    goto output;
}

//chk if feild is empty or link has expred
if(
    empty($user['password_reset_expires']) ||
    strtotime($user['password_reset_expires']) < time()
) {
    $message = "This link is alrady expired!.";
    $messageType  = "error";
    goto output;
}


//PASSWORD RESET LOGIC

if($_SERVER['REQUEST_METHOD'] === 'POST'){

     $newPassword = $_POST['newpassword1'] ?? '';
     $confirmPassword = $_POST['newpassword2'] ?? '' ;

     //chk if empty
       if ($newPassword === '' || $confirmPassword === '') {
        $message = "Please fill both password fields.";
        $messageType = "error";
        goto output;
        }

    //CHK IF BOTH INPUTS MATCH
    if ($newPassword != $confirmPassword){
        $message = "Passwords do not match.";
        $messageType = "error";
        goto output;
    }

    //CHK  PASSWORD REQUIREMNTS
     if (
        !preg_match(
            '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}$/',
            $newPassword
        )
    ) {
        $message = "Password must be 6+ characters with upper, lower, number and symbol.";
        $messageType = "error";
        goto output;
    }

    //HASH NEW PASSWORD
    $hashedPassword = password_hash(
        $newPassword,
        PASSWORD_DEFAULT
    );

    //UPDATE PASSWORD IN  DB AND DELT RESET TOKEN
    $stmt = $pdo->prepare(
        "UPDATE stdata
        SET password = ?,
            password_reset_token = NULL,
            password_reset_expires = NULL
        WHERE id = ?"
    );

    $stmt->execute([
        $hashedPassword,
        $user['id']
    ]);

    //AFTER SUCCESS REDIRECT USER TO LOGIN

    header("Location: loginaccadmy.php?reset=1");
    exit;

}

output:

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password . Newton Accademy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="reset_password.css">
</head>
<body>

<header id="top-nav">

        <div class="main-title">
            <a href ="2ndweb.html"> 
            <i class="fa-solid fa-atom"></i><h1>Newton Accademy</h1>
            </a>
        </div>
        
</header>
<main class="main">
   
        <section class="title">
           <i class="fa-solid fa-lock"></i><h1> Reset Your Password</h1>
           <p> Enter a new password for your
               account.</p>
            
        </section>
 <form id="reset_pass"
      action="reset_password.php?token=<?= htmlspecialchars($token) ?>"
      method="POST">

    <div class="inputs">

      <div class="password-wrapper">
         <input
            type="password"
            id="newpassword1"
            name="newpassword1"
            placeholder="New Password"
        >
        <span class="eye-btn" id="togglePassword1">👁️</span>
    </div>

    <div class="password-wrapper">
        <input
            type="password"
            id="newpassword2"
            name="newpassword2"
            placeholder="Confirm Password"
        >
        <span class="eye-btn" id="togglePassword2">👁️</span>
    </div>

</div>

        <div class="requirements">
            <p>
                Password requirements:
                     ✓ At least 6 characters
                     ✓ Uppercase letter
                     ✓ Lowercase letter
                     ✓ Number
                     ✓ Special character
            </p>
        </div>


        <button type="submit" id="resetBtn" name="resetBtn">
            Reset
        </button>
</form> 

</main>
<script src="reset_password.js"></script>
    
</body>
</html>
