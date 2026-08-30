<?php
require "config.php" ;
require "function.php" ;
require "Mailer.php";

$message = "";

if($_SERVER['REQUEST_METHOD'] == 'POST' ){
$recover= clean_string($_POST['recoveruser'] ?? '');

if( $recover == ''){
     $message = showMessage('Fill the require feild! ');
     goto output;
}


$stmt = $pdo->prepare(
    //LEFT JOIN
     "SELECT
            s.id,
            s.username,
            s.email
        FROM stdata s
        LEFT JOIN student_registration r
            ON r.user_id = s.id
        WHERE s.email = ?
           OR r.phone = ?
        LIMIT 1
");

$stmt->execute([$recover, $recover]);

$user = $stmt->fetch();

if(!$user){
    $message = showMessage(
        "If an Account matches that information, we will send a password resend link. "
    );
    goto output;
}

//IF FOUND GENRAE RESET TOKEN
$resetToken = bin2hex(random_bytes(32));
$resetTokenHash = hash('sha256', $resetToken);
$resetTokenExpiry = date('y-m-d H:i:s', time() + 1800);

$stmt = $pdo->prepare(
    " UPDATE stdata
     SET  password_reset_token = ?,
          password_reset_expires = ? 
     WHERE id = ?"
);

$stmt->execute([
    $resetTokenHash,
    $resetTokenExpiry,
    $user['id']
]);

//RESEND LINK OF CHKING AND GENRATING NEW TOKENS
$resetLink = "http://localhost/proj/Accadmywbsite/reset_password.php?token=" . $resetToken;

//GETING  THE RESET LINK IN MAIL HOG
if(!sendPasswordResetEmail($user['email'], $resetLink)){
    $message = showMessage("Unable to send Password Reset Link!.");
    goto output;
}

$message = showMessage(
    "If an account matches that information, a password reset email has been sent.",
    "success"
);
    
}
output:
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Recovery</title>
    <link rel="stylesheet" href="forget.css">
</head>
<body>
    <form id="recovery" action="forget.php" method="POST" >
        <div class="everything">
            <h1>Find Your Account</h1>
            <p>Enter your mobile number or email address.</p>
            <input type="text" name="recoveruser" id="recoveruser" placeholder="Mobile number or Email address">

            <input type="submit" id="subbtn" name="subbtn" value="Continue">
             <p id="recoveryMsg"><?= $message ?></p>
        </div>
        </form>
</body>
</html>