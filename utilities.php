<?php

declare(strict_types=1);

function checkForIV($roman): array
{
    $chars = str_split($roman, 2);
    $i = 0;
    $decimal = 0;

    foreach ($chars as $char2) {
        if ($char2 == 'CM') {
            $decimal += 900;
            array_splice($chars, $i, 1, '//');
        } elseif ($char2 == 'CD') {
            $decimal += 400;
        } elseif ($char2 == 'XC') {
            $decimal += 90;
            array_splice($chars, $i, 1, '//');
        } elseif ($char2 == 'XL') {
            $decimal += 40;
            array_splice($chars, $i, 1, '//');
        } elseif ($char2 == 'IX') {
            $decimal += 9;
            array_splice($chars, $i, 1, '//');
        } elseif ($char2 == 'IV') {
            $decimal += 4;
            array_splice($chars, $i, 1, '//');
        }
        $i++;
    }
    $chars = implode($chars);
    $checked[0] = $decimal;
    $checked[1] = $chars;

    return ($checked);
}

//RECHNER

function betteroctdec($number): int
{
    if ($number) {
        $octa = $number;
    }
    $i = 0;
    $decimal = 0;
    $octa = str_split($octa);
    $octa = array_reverse($octa);

    foreach ($octa as $digit) {
        $decimal += $digit * pow(8, $i);
        $i++;
    }
    return $decimal;
}

function betterdecoct($number): string
{
    $octa = [];
    $decimal = $number;
    $i = 0;
    while ($decimal >= 1) {
        $octa[$i] = $decimal % 8;
        $decimal = floor($decimal / 8);
        $i++;
    }
    return implode(array_reverse($octa));
}

function betterbindec($number): string
{
    $nr1 = $number;
    $answer = 0;
    $length = strlen($nr1);

    if (!empty($nr1)) {
        for ($i = 0; $i < strlen($nr1); $i++) {
            $answer += (int)$nr1[$i] * pow(2, $length - 1 - $i);
        }
    }
    return (string)$answer;
}

function betterdecbin($number): int
{
    $nr1 = $number;
    $solution = '';

    if (!empty($nr1)) {
        for ($i = 32; $i >= 0; $i--) {
            if ($nr1 >= pow(2, $i)) {
                $solution .= '1';
                $nr1 -= pow(2, $i);
            } else {
                $solution .= '0';
            }
        }
    }
    return (int)$solution;
}

function betterhexdec($number): string
{
    $hexa = $number;
    $hexasplit = str_split($hexa);
    $decimal = 0;
    $i = 0;

    foreach ($hexasplit as $digit) {
        if ($digit == 'A') {
            array_splice($hexasplit, $i, 1, '10');
        } elseif ($digit == 'B') {
            array_splice($hexasplit, $i, 1, '11');
        } elseif ($digit == 'C') {
            array_splice($hexasplit, $i, 1, '12');
        } elseif ($digit == 'D') {
            array_splice($hexasplit, $i, 1, '13');
        } elseif ($digit == 'E') {
            array_splice($hexasplit, $i, 1, '14');
        } elseif ($digit == 'F') {
            array_splice($hexasplit, $i, 1, '15');
        }
        $i++;
    }

    $i = 0;
    $hexasplit = array_reverse($hexasplit);

    foreach ($hexasplit as $digit) {
        $decimal += $digit * pow(16, $i);
        $i++;
    }
    return (string)$decimal;
}

function betterdechex($number): string
{
    $hexa = [];
    $decimal = $number;
    $i = 0;

    while ($decimal >= 1) {
        $hexa[$i] = $decimal % 16;
        $decimal = floor($decimal / 16);
        $i++;
    }
    $i = 0;
    foreach ($hexa as $char) {
        if ($char >= 10) {
            $hexa[$i] = chr($char + 55);
        }
        $i++;
    }

    $hexa = implode(array_reverse($hexa));

    return $hexa;
}

function betterromdec($number): int
{
    $roman = $number;

    $checked = checkforIV($roman);

    $decimal = $checked[0];
    $chars = $checked[1];

    if (strlen($chars) % 2 != 0) {
        $roman = '/' . $chars;
        $checked = checkforIV($roman);

        $decimal += $checked[0];
        $chars = $checked[1];
    }

    $chars = str_split($chars);

    foreach ($chars as $char) {
        if ($char == 'M') {
            $decimal += 1000;
        } elseif ($char == 'D') {
            $decimal += 500;
        } elseif ($char == 'C') {
            $decimal += 100;
        } elseif ($char == 'L') {
            $decimal += 50;
        } elseif ($char == 'X') {
            $decimal += 10;
        } elseif ($char == 'V') {
            $decimal += 5;
        } elseif ($char == 'I') {
            $decimal += 1;
        } else {
            $decimal += 0;
        }
    }

    return $decimal;
}

function betterdecrom($number): string
{
    $nr1 = $number;
    $romannr = '';
    while ($nr1 >= 1000) {
        $romannr .= 'M';
        $nr1 -= 1000;
    }
    while ($nr1 >= 900) {
        $romannr .= 'CM';
        $nr1 -= 900;
    }
    while ($nr1 >= 500) {
        $romannr .= 'D';
        $nr1 -= 500;
    }
    while ($nr1 >= 400) {
        $romannr .= 'CD';
        $nr1 -= 400;
    }
    while ($nr1 >= 100) {
        $romannr .= 'C';
        $nr1 -= 100;
    }
    while ($nr1 >= 90) {
        $romannr .= 'XC';
        $nr1 -= 90;
    }
    while ($nr1 >= 50) {
        $romannr .= 'L';
        $nr1 -= 50;
    }
    while ($nr1 >= 40) {
        $romannr .= 'XL';
        $nr1 -= 40;
    }
    while ($nr1 >= 10) {
        $romannr .= 'X';
        $nr1 -= 10;
    }
    while ($nr1 >= 9) {
        $romannr .= 'IX';
        $nr1 -= 10;
    }
    while ($nr1 >= 5) {
        $romannr .= 'V';
        $nr1 -= 5;
    }
    while ($nr1 >= 4) {
        $romannr .= 'IV';
        $nr1 -= 5;
    }
    while ($nr1 >= 1) {
        $romannr .= 'I';
        $nr1 -= 1;
    }
    return $romannr;
}

function binoct($number): string
{
    $number = betterbindec($number);
    $number = betterdecoct($number);
    return $number;
}

function binhex($number): string
{
    $number = betterbindec($number);
    $number = betterdechex($number);
    return $number;
}

function binrom($number): string
{
    $number = betterbindec($number);
    $number = betterdecrom($number);
    return $number;
}

function octbin($number): int
{
    $number = betteroctdec($number);
    $number = betterdecbin($number);
    return $number;
}

function octhex($number): string
{
    $number = betteroctdec($number);
    $number = betterdechex($number);
    return $number;
}

function octrom($number): string
{
    $number = betteroctdec($number);
    $number = betterdecrom($number);
    return $number;
}

function hexbin($number): int
{
    $number = betterhexdec($number);
    $number = betterdecbin($number);
    return $number;
}

function hexoct($number): string
{
    $number = betterhexdec($number);
    $number = betterdecoct($number);
    return $number;
}

function hexrom($number): string
{
    $number = betterhexdec($number);
    $number = betterdecrom($number);
    return $number;
}

function rombin($number): int
{
    $number = betterromdec($number);
    $number = betterdecbin($number);
    return $number;
}

function romoct($number): string
{
    $number = betterromdec($number);
    $number = betterdecoct($number);
    return $number;
}

function romhex($number): string
{
    $number = betterromdec($number);
    $number = betterdechex($number);
    return $number;
}
/*
function checkForHex($number): bool
{
    if (preg_match('/[G-ZÄÖÜ.,:;_!ß?`+*€^<>]/iu', $number)) {
        header('Location: /dashboardnew');
        exit;
    }
    return true;
}

function checkForBin($number): bool
{
    if (preg_match('/^[01]+$/', $number) === 1) {
        header('Location: /dashboardnew');
        exit;
    }
    return true;
}
*/

