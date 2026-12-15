<?php

function prefixLabels(array $labels, string $prefix): array
{
    foreach ($labels as &$label) {
        $label = $prefix . ' ' . $label;
    }
    return $labels;
}

$input = $_GET["p1"];
$title = 'Overview';
$labels = ['Home', &$title];
$menu = prefixLabels($labels, $input);
// No vulnerability: the first label changed only in the local copy
echo $labels[0];
// XSS vulnerability
echo $menu[0];
// XSS vulnerability
echo $title;
