<?php
date_default_timezone_set('Asia/Karachi');
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' =>'Lax',
    'cookie_secure' => false
]);


try{
   $pdo = new PDO(
        "mysql:host=localhost;dbname=academy;charset=utf8mb4",
        "root",
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
}catch(PDOException $e){
    error_log("DB ERROR: " . $e->getMessage());
    exit('service temporarily unavailable');
}

//CSRF TOKEN
if(empty($_SESSION['csrf_token'])){
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}



?>


