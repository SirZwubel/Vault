<?php

declare(strict_types=1);

$fileName = 'anmeldedaten.json';
$username = $_POST["username"];
$password = $_POST["password"];
$email = $_POST["email"];
$firstName = $_POST["firstName"];
$lastName = $_POST["lastName"];
$userData = json_decode(file_get_contents($fileName));
$userData = (array)$userData;

if (empty($username) || empty($password) || empty($email) || empty($firstName) || empty($lastName)) {
    header('Location: /form');
    exit;
} elseif ($password != $_POST['password2']) {
    header('Location: /form');
    exit;
} elseif (array_key_exists($username, $userData)) {
    header('Location: /form');
    exit;
} elseif (array_key_exists($email, $userData)) {
    header('Location: /form');
    exit;
} else {
    header('Location: /anmeldung');
}

$userData[$username] = [
    'FirstName' => $firstName,
    'LastName' => $lastName,
    'Username' => $username,
    'Password' => $password,
    'Email' => $email
];


file_put_contents($fileName, json_encode($userData));

