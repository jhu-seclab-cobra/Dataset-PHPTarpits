<?php

$input = $_GET["p1"];
$clean = str_replace('<', '', $input, $count);
// No vulnerability: $count is the number of replacements
echo 'Removed ' . $count . ' characters';
