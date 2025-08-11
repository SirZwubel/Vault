<?php

declare(strict_types=1);

require_once('boot.php');

echo '<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <title>Fehler 404 - Seite nicht gefunden</title>
  <style>
    body {
      background-color: #f8f8f8;
      font-family: Arial, sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }

    .error-box {
      text-align: center;
      padding: 40px;
      background-color: white;
      border: 1px solid #ddd;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      border-radius: 8px;
    }

    .error-code {
      font-size: 72px;
      color: #e74c3c;
      margin-bottom: 10px;
    }

    .error-message {
      font-size: 24px;
      color: #333;
      margin-bottom: 20px;
    }

    .back-link {
      text-decoration: none;
      color: #3498db;
      font-size: 16px;
    }

    .back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="error-box">
    <div class="error-code">404</div>
    <div class="error-message">Seite nicht gefunden</div>
    <a href="http://localhost:8080/dashboardnew">Zurück zur Startseite</a>
  </div>
</body>
</html>
';