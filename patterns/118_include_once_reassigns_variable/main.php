<?php

$input = $_GET["p1"];
$message = $input;
include_once 'sanitize.php';
// No vulnerability: sanitize.php replaced the value with its escaped form
echo $message;
