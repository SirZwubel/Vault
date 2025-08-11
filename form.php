<?php

declare(strict_types=1);
echo '<html lang="de">
<head>
    <title>HTML Test</title>
</head>
<body>
';
require('partials/header.php');
echo '
<h1>Kein Scam.com <br> Registrierung:</h1>

<form action="/post" method="POST">
    <label for="firstName"> Vorname: </label> <br>
    <input type="text" id="firstName" name="firstName">  <br>
    <label for="lastName"> Nachname: </label> <br>
    <input type="text" id="lastName" name="lastName">  <br>
    <label for="username"> Benutzername: </label> <br>
    <input type="text" id="username" name="username">  <br>
    <label for="email"> Email: </label> <br>
    <input type="text" id="email" name="email">  <br> <br>
    <label for="password"> Passwort: </label> <br>
    <input type="text" id="password" name="password"> <br>
    <label for="password2"> Passwort Bestätigen: </label> <br>
    <input type="text" id="password2" name="password2"> <br> <br>
    <input type="submit" value="Submit">
     <a href="http://localhost:8080/anmeldung">Anmelden</a>.
</form>
';
require('partials/footer.php');
echo '
</body>
</html>';

if (array_key_exists('error', $_GET) && $_GET['error'] == '1') {
    echo 'Bitte füllen sie alle Felder aus';
} elseif (array_key_exists('error', $_GET) && $_GET['error'] == '2') {
    echo 'Benutzername existiert bereits!';
} elseif (array_key_exists('error', $_GET) && $_GET['error'] == '3') {
    echo 'Email existiert bereits!';
} elseif (array_key_exists('error', $_GET) && $_GET['error'] == '4') {
    echo 'Passwörter Stimmen nicht über ein!';
}

