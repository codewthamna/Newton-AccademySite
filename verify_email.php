<?php

require 'config.php';

$message = '';
$messageType = '';

$token = $_GET['token'] ?? '';

if($token === ''){
   // $message = "Invalid verification link.";
    //$messageType = "error";
    //goto output;
    die("NO TOKEN RECEIVED");
}

$tokenHash = hash('sha256', $token);

$stmt = $pdo->prepare(
     "SELECT id, username, email, email_verified, email_token_expires
     FROM stdata
     WHERE email_token = ?"
);

$stmt->execute([$tokenHash]);

$user = $stmt->fetch();

if(!$user){
    //  $message = "Invalid or Already used verification link";
    //  $messageType = "error";
    //  goto output;
    die("TOKEN NOT FOUND IN DATABASE");
}

if($user['email_verified'] == 1) {
    // $message = "Your email is already verified";
    // $messageType = "Success!";
    // goto output;
     die("EMAIL IS ALREADY VERIFIED");
}


if(strtotime($user['email_token_expires']) < time()){
    // $message = "This verification link is expired.";
    // $messageType = "error";
    // goto output;
    die("TOKEN HAS EXPIRED");
}
echo "TOKEN IS VALID!";

$stmt = $pdo->prepare(
    "UPDATE stdata
    SET email_verified = 1,
    email_token = NULL,
    email_token_expires = NULL
    WHERE id = ?"
);

$stmt->execute([$user['id']]);


header("Location: loginaccadmy.php?verified=1");
exit;

output:
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification link</title>
    <link rel="stylesheet" href="verify_email.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>
<body>
    <section class="verify-section" name="verifysection">

<div id="emaillogo">
    <i class="bi bi-envelope"></i>
</div>

<?php if ($messageType === "success"): ?>

    <h1>Email Verified!</h1>

    <p><?= htmlspecialchars($message) ?></p>

    <p>
        Your email has been successfully verified.
    </p>

    <a href="loginaccadmy.php" id="mailbtn">
        Go to Login
    </a>

<?php else: ?>

    <h1>Please verify your email</h1>

    <p>You're almost there! We sent you an email to</p>

    <p id="useremail">
        <?= htmlspecialchars($_SESSION['user_email'] ?? '') ?>
    </p>

    <p id="spam">
        Just click on the link in that email to complete your signup.
        If you don't see it, you may need to
    </p>

    <p id="boldspam">
        check your spam folder
    </p>

    <p id="nomail">
        Still can't find email? No problem.
    </p>

    <button type="button" id="mailbtn">
        Resend verification Email
    </button>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

<?php endif; ?>

</section>
     
</body>
</html>