<?php

$input = $_GET["p1"];
$options = ['title' => $input];
$page = ['title' => 'Home', 'footer' => 'Contact', ...$options];
// XSS vulnerability
echo $page['title'];
// No vulnerability: the options do not replace the footer
echo $page['footer'];
