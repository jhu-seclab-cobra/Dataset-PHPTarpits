<?php

function renderLabels(array $labels, string &$last): Generator
{
    foreach ($labels as $label) {
        yield htmlspecialchars($label);
        $last = $label;
    }
}

$input = $_GET["p1"];
$last = '';
foreach (renderLabels(['Home', $input], $last) as $caption) {
    // No vulnerability: the generator escapes each displayed label
    echo $caption;
}
// XSS vulnerability
echo 'Last displayed: ' . $last;
