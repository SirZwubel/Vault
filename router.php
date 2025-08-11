<?php

declare(strict_types=1);
function redirect(): string
{
    $uri = $_SERVER[''];
    return match ($uri) {
        '/anmeldung' => 'anmeldung.php',
        '/post' => 'post.php',
        '/form' => 'form.php',
        '/postanmeldung' => 'postanmeldung.php',
        '/logout' => 'logout.php',
        '/dashboardnew' , '' => 'dashboardnew.php',
        '/postdashboard' => 'postdashboardnew.php',
        '/action_page' => 'action_page.php',
        default => 'error.php'

    };
}



