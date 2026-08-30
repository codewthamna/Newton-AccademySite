<?php
require 'config.php';
require 'function.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

//CSRF CHECK 
if(
    !isset($_SESSION['csrf_token'], $_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'],$_POST['csrf_token'])
){
     $message = showMessage("Invalid request.");
        goto output;
}

    $input = clean_string($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['rememberme']);

    if ($input == '' || $password == '') {
        $message = showMessage('All fields are required!');
        goto output;
    }

    $stmt = $pdo->prepare(
        "SELECT * FROM stdata WHERE username = ? OR email = ?"
    );

    $stmt->execute([$input, $input]);
    $user = $stmt->fetch();

    if (!$user) {
        $message = showMessage('User not found! Please SingUp first');
        goto output;
    }

    //PASSWORD CHK
 if (!password_verify($password, $user['password'])) {
        $message = showMessage('Incorrect password!');
        goto output;
    }

if ($user['email_verified'] != 1) {
    $_SESSION['user_email'] = $user['email'];
    $message = showMessage(
        "Please verify your email before logging in."

    );
    goto output;
}
 
    

        //LOGIN ALLOWED !
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        // REMEMBER ME ;)
        if($remember){
            $token         = bin2hex(random_bytes(32));
            $hashedToken   = hash('sha256',$token);

            setcookie(
                "rememberToken",
                $token,
                time() + (30 * 24 * 60 * 60),
                "/",
                "",
                false, // true when https
                true
            );
            $stmt2 = $pdo->prepare(
                "UPDATE stdata SET rememberToken = ? WHERE id = ?"
            );
            $stmt2->execute([$hashedToken, $user['id']]);
        }
        header("Location: dashboard.php");
         exit;
    }
    


output:
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <link rel="stylesheet" href="style2.css">
    <link rel="stylesheet" href="login.css">
     <link rel="stylesheet" href="signup.css">
</head>
<body class="login-page">
   <form action="loginaccadmy.php" method="POST">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
    <div class="login-container">
    <section id="signup" class="usersigninginfo">
        <h1>User Login Page</h1>
        <p> Don't have an Account? <a href="signup.php"> Create an Account!</a></p>
        <div id="signuser">  <input type="text" placeholder="Add Email or Username " id="olduser" name="username"></div>
        <div id="signpassword"> <input type="password" placeholder="Password" id="oldpassword" name="password">
    <span class="eye-btn" id="togglePassword">👁️</span>
</div>
        <div id="oldlogin">
       <label for="keepmeLogged">Keep me logged in</label>
        <input type="checkbox" id="keepmeLogged" name="rememberme"> 
     </div>
     <div id="loginDivbtn">
        <button type="submit" id="loginbtn">Log in</button>
     </div>
    <p id="loginmessage"><?= $message ?></p>
    
     <div id="forget">
        <p><a href="forget.php">Forgotten Password?</a></p>
     </div>

    </section>
    </div>
    <!--<script src="accadmicInfo.js"></script> --->
    <script src="login.js"></script>
    </form>
</body>
</html>