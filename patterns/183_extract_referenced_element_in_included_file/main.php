<?php

$input = $_GET["p1"];
$title = 'Summer issue';
include 'layout.php';
if ($input !== '') {
    $title = $input;
}
// No vulnerability: the published entry holds a copy of the original title
echo $published;
// XSS vulnerability
echo $draft;
