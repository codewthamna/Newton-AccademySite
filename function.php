<?php

function showMessage(string $message, string $type = 'error'): string {
    $color = ($type === 'success') ? 'green' : 'red';

    return '<p style="color: ' . $color . '; font-weight:bold;">'
        . htmlspecialchars($message, ENT_QUOTES, 'UTF-8')
        . '</p>';
}

function clean_string(string $value): string {
    return trim($value);
}

function validate_email(string $email): string {
    return filter_var(trim($email), FILTER_VALIDATE_EMAIL) ? trim($email) : '';
}


?>