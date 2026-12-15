<?php

$input = $_GET["p1"];
try {
    parse_str($input, $fields);
    // No vulnerability: only the number of parsed fields is displayed
    echo count($fields);
} catch (ValueError $error) {
    // XSS vulnerability
    echo 'Invalid query: ' . $input;
}
