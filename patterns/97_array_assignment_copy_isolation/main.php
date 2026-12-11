<?php

$input = $_GET["p1"];
$original = [$input];
$copy = $original;
$copy[0] = 'fixed';
// No vulnerability: only the copy was overwritten
echo $copy[0];
// XSS vulnerability
echo $original[0];
$saved = $original;
$original[0] = 'fixed';
// XSS vulnerability
echo $saved[0];
