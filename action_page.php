<?php

declare(strict_types=1);
require('utilities.php');
$url = $_POST["from"] . $_POST['to'];
$number = $_POST['number'];
$_SESSION['answer'] = match($url) {
    'octdec' => betteroctdec($number),
    'decoct' => betterdecoct($number),
    'bindec' => betterbindec($number),
    'decbin' => betterdecbin($number),
    'hexdec' => betterhexdec($number),
    'dechex' => betterdechex($number),
    'romdec' => betterromdec($number),
    'decrom' => betterdecrom($number),
    'binoct' => binoct($number),
    'binhex' => binhex($number),
    'binrom' => binrom($number),
    'octbin' => octbin($number),
    'octhex' => octhex($number),
    'octrom' => octrom($number),
    'hexbin' => hexbin($number),
    'hexoct' => hexoct($number),
    'hexrom' => hexrom($number),
    'rombin' => rombin($number),
    'romoct' => romoct($number),
    'romhex' => romhex($number),
    default => 'Bist du dumm?'
};
header('Location: /dashboardnew');