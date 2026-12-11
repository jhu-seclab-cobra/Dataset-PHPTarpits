<?php

function parse(&$output, $text)
{
    $output = $text;
    if (!is_numeric($text)) {
        throw new Exception('Not a number');
    }
}

$input = $_GET["p1"];
$number = '0';
try {
    parse($number, $input);
} catch (Exception $e) {
    // XSS vulnerability
    echo 'Invalid number: ' . $number;
}
