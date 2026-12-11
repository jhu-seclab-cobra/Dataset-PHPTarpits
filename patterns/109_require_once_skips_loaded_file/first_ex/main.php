<?php

require_once 'leaf.php';
$message = 'clean';
include 'outer.php';
// No vulnerability: require_once does not run leaf.php again
echo $message;
