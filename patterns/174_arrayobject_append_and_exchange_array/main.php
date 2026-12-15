<?php

$input = $_GET["p1"];
$pages = new ArrayObject(['Home']);
$pages->append($input);
// XSS vulnerability
echo $pages[1];
$original = $pages->exchangeArray([$input]);
// XSS vulnerability
echo $pages[0];
// No vulnerability: the original list started with the home page
echo $original[0];
