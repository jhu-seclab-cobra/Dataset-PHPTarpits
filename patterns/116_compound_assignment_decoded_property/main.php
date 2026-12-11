<?php

$input = $_GET["p1"];
$items = json_decode($input);
foreach ($items as $key => $item) {
    $items[$key]->name .= ' (copy)';
    // XSS vulnerability
    echo $items[$key]->name;
}
