<?php

$input = $_GET["p1"];
$link = htmlspecialchars($input);
echo '<a href="';
// XSS vulnerability
echo $link;
echo '">first</a>';
echo '<a href="/';
// No vulnerability: the slash printed before keeps the value out of the URL scheme
echo $link;
echo '">second</a>';
