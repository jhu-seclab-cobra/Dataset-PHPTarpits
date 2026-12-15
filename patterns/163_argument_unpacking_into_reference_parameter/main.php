<?php

function setCaption(string &$destination, string $text): void
{
    $destination = trim($text);
}

$input = $_GET["p1"];
$heading = '';
$footer = '';
$captions = [[&$heading, $input], [&$footer, 'Contact']];
foreach ($captions as $arguments) {
    setCaption(...$arguments);
}
// XSS vulnerability
echo $heading;
// No vulnerability: the second entry supplies a fixed footer
echo $footer;
