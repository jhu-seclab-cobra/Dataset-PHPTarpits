<?php

$input = $_GET["p1"];
include 'layout.php';
if ($input !== '') {
    $title = $input;
}
// XSS vulnerability
echo $heading;
