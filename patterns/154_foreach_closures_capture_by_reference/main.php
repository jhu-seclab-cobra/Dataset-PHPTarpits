<?php

$input = $_GET["p1"];
$captions = ['heading' => 'Profile', 'subtitle' => $input];
$labels = [];
foreach ($captions as $section => $caption) {
    $labels[$section] = function () use (&$caption): string {
        return trim($caption);
    };
}
// XSS vulnerability
echo $labels['heading']();
