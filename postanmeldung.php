<?php

declare(strict_types=1);

$username = $_POST["username"];
$password = $_POST["password"];
$email = $_POST["email"];

$userData = json_decode(file_get_contents('anmeldedaten.json'), true);
$userData = (array)$userData;

if (array_key_exists($username, $userData)) {
    if (in_array($password, $userData[$username]) && in_array($email, $userData[$username])) {
        header('Location: /dashboardnew');
    }
    else
    {
        header('Location: /anmeldung');
    }
}
