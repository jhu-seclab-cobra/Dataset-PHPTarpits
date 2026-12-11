<?php

$input = $_GET["p1"];
preg_match('/^name=(.*)$/', $input, $matches);
// XSS vulnerability
echo $matches[1];
preg_match('/^(\d+)/', '42 items', $matches);
// No vulnerability: the second call replaced $matches
echo $matches[1];
