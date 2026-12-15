<?php

$input = $_GET["p1"];
$labels = [' Home ', ' Help '];
foreach ($labels as &$label) {
    $label = trim($label);
}
unset($label);
include 'menu.php';
