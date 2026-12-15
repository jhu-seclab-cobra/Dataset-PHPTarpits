<?php

$input = $_GET["p1"];
if (ctype_alnum($input)) {
    // No vulnerability: the code contains only letters and digits
    echo 'Product code: ' . strtoupper($input);
}
// XSS vulnerability
echo 'Search: ' . $input;
