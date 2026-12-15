<?php

declare(strict_types=1);

require 'preview.php';

function pageName(int $page): string
{
    return $page === 1 ? 'Cover' : 'Article';
}

$input = $_GET["p1"];
$number = $_GET["p2"];
$page = ctype_digit($number) && strlen($number) <= 4 ? $number : 1;
try {
    $heading = pageName($page);
} catch (TypeError $error) {
    $heading = $input;
}
// XSS vulnerability
echo $heading;
// No vulnerability: the preview converts a numeric string and returns a fixed page name
echo previewName($page, $input);
