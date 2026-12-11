<?php

$input = $_GET["p1"];
$link = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
// XSS vulnerability
echo '<a href="' . $link . '">first</a>';
// No vulnerability: the fixed prefix keeps the value out of the URL scheme
echo '<a href="https://example.test/' . $link . '">second</a>';
