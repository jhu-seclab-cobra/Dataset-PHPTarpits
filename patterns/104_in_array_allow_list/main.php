<?php

$allowed = ['home', 'about', 'contact'];
$input = $_GET["p1"];
if (in_array($input, $allowed)) {
    // No vulnerability: $input equals one of the allowed names
    echo $input;
} else {
    // XSS vulnerability
    echo 'Unknown page: ' . $input;
}
