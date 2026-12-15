<?php

$input = $_GET["p1"];
$footer = $input;
register_shutdown_function(function () use (&$footer): void {
    // No vulnerability: the footer has been escaped by the time it is printed
    echo $footer;
});
$footer = 'Author: ' . htmlspecialchars(trim($footer));
