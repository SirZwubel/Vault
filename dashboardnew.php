<?php
declare(strict_types=1);
/*
if (!$_SESSION['loggedIn']) {
    header('Location: http://localhost:8080/anmeldung');
}
*/
echo '
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>tst Dashboard</title>
        ';

echo '
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #1b4395;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 500px;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }

        select, input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            margin-bottom: 15px;
            background-color: #fafafa;
            transition: border 0.3s ease;
        }

        select:focus, input[type="text"]:focus {
            border-color: #007BFF;
            outline: none;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #007BFF;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .result {
            margin-top: 20px;
            padding: 15px;
            background-color: #e7f1ff;
            border-left: 5px solid #007BFF;
            border-radius: 8px;
            color: #003366;
            font-size: 18px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 30px 20px;
            }
        }
    </style>
</head>


<div class="container">
    <h1>KeinScam.com<br>Dashboard</h1>

    <form action="/action_page" method="post">
        <label for="from">Von:</label>
        <select name="from" id="from">
            <option value="bin">Binär</option>
            <option value="oct">Oktal</option>
            <option value="dec">Dezimal</option>
            <option value="hex">Hexadezimal</option>
            <option value="rom">Römisch</option>
        </select>

        <label for="to">Umrechnen in:</label>
        <select name="to" id="to">
            <option value="bin">Binär</option>
            <option value="oct">Oktal</option>
            <option value="dec">Dezimal</option>
            <option value="hex">Hexadezimal</option>
            <option value="rom">Römisch</option>
        </select>

        <label for="number">Zahl:</label>
        <input type="text" id="number" name="number">

        <input type="submit" value="Umrechnen">
        <br>
    </form>';

     if (isset($_SESSION["answer"])) {
        echo '<div class="result">Ergebnis: <strong>' . $_SESSION["answer"] . '</strong> </div>';
     }
require_once('partials/footer.php');
     echo '
<a href="http://localhost:8080/logout">Logout</a>.
</div>

</body>

</html>
';

