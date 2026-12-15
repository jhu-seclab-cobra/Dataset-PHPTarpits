<?php

function breadcrumb(?string $previous, string $caption): string
{
    if ($previous !== null) {
        // XSS vulnerability
        echo $previous . ' / ';
    }
    return $caption;
}

$input = $_GET["p1"];
$current = array_reduce([$input, 'Settings'], 'breadcrumb');
// No vulnerability: the current page is the last caption
echo $current;
