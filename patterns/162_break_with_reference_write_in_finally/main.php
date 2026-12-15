<?php

function importLabels(array $labels, string &$last): array
{
    $accepted = [];
    foreach ($labels as $label) {
        try {
            if (strlen($label) > 12) {
                break;
            }
            $accepted[] = $label;
        } finally {
            $last = $label;
        }
    }
    return $accepted;
}

$input = $_GET["p1"];
$last = '';
$imported = importLabels(['Home', $input, 'Help'], $last);
// No vulnerability: only the number of imported labels is displayed
echo count($imported);
// XSS vulnerability
echo 'Last checked: ' . $last;
