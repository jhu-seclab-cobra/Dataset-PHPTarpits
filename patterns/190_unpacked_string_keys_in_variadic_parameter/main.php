<?php

function renderPage(string ...$options): void
{
    // XSS vulnerability
    echo $options['title'];
    // No vulnerability: the footer has a separate key with a fixed value
    echo $options['footer'];
}

$input = $_GET["p1"];
$settings = ['footer' => 'Contact', 'title' => $input];
renderPage(...$settings);
