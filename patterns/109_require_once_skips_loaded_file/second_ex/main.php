<?php

require_once 'leaf.php';
$message = $_GET["p1"];
include 'outer.php';
// XSS vulnerability
echo $message;
