<?php

function sectionLabels(array $captions): array
{
    $labels = [];
    foreach ($captions as $section => $caption) {
        $labels[$section] = function () use ($caption): string {
            return trim($caption);
        };
    }
    return $labels;
}

$input = $_GET["p1"];
$labels = sectionLabels(['heading' => $input, 'footer' => 'Contact']);
// XSS vulnerability
echo $labels['heading']();
// No vulnerability: the footer captured its own fixed caption
echo $labels['footer']();
