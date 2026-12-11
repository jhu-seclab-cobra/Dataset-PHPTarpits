<?php

$input = $_GET["p1"];
$message = $input;
include 'outer.php';
// XSS vulnerability
echo $message;
