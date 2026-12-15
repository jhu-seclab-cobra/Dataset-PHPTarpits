<?php

function breadcrumbs(): Generator
{
    $path = 'Home';
    $label = yield $path;
    while ($label !== null) {
        $path .= ' / ' . $label;
        $label = yield $path;
    }
}

$input = $_GET["p1"];
$trail = breadcrumbs();
// No vulnerability: the initial path contains only the home page
echo $trail->current();
// XSS vulnerability
echo $trail->send($input);
