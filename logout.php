<?php

require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_SESSION['user_id'])) {

        $stmt = $pdo->prepare(
            "UPDATE stdata SET rememberToken = NULL WHERE id = ?"
        );

        $stmt->execute([$_SESSION['user_id']]);
    }

    if (isset($_COOKIE['rememberToken'])) {

        setcookie(
            'rememberToken',
            '',
            time() - 3600,
            '/',
            '',
            false,
            true
        );
    }

    $_SESSION = [];

    session_destroy();

    header('Location: 2ndweb.html');
    exit;
}

header('Location: logout.html');
exit;

?>

