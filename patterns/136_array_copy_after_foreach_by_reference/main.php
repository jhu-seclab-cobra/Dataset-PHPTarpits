<?php

$input = $_GET["p1"];
$labels = [' Home ', ' Help '];
foreach ($labels as &$label) {
    $label = trim($label);
}
$preview = $labels;
$preview[0] .= ' - ' . $input;
$preview[1] .= ' - ' . $input;
// No vulnerability: the first label was copied by value
echo $labels[0];
// XSS vulnerability
echo $labels[1];
