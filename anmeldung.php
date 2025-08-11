<?php

declare(strict_types=1);

echo '<html lang="de">
<head>
';
require('partials/header.php');
echo '
    <title>HTML Test</title>
</head>
<body>

<h1>tst.com <br> Anmeldung:</h1>

<form action="/postanmeldung" method="POST">
    <label for="username"> Benutzername: </label> <br>
    <input type="text" id="username" name="username">  <br>
    <label for="email"> Email: </label> <br>
    <input type="text" id="email" name="email">  <br> <br>
    <label for="password"> Passwort: </label> <br>
    <input type="text" id="password" name="password"> <br> <br>
    <input type="submit" value="Submit">
    <a href="http://localhost:8080/form">Registrieren</a>.
</form>
';
require('partials/footer.php');
echo '
</body>
</html>';

/*
if ($_SESSION['loggedIn']) {
    header('Location: dashboardnew.php');
}
*/
if (array_key_exists('login-success', $_GET) && $_GET['login-success'] == 'false') {
    echo 'Falsche Anmeldedaten!';
}

if (array_key_exists('login-success', $_GET) && $_GET['login-success'] == 'true') {
    echo 'Anmeldung Erfolgreich!';
    $_SESSION['loggedIn'] = true;
    header('Location: http://localhost:8080/dashboardnew');
}

