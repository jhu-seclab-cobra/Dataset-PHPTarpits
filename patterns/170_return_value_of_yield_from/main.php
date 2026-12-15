<?php

function renderSections(array $titles): Generator
{
    $index = [];
    foreach ($titles as $title) {
        $index[] = $title;
        yield htmlspecialchars($title);
    }
    return implode(' / ', $index);
}

function renderReport(array $titles): Generator
{
    $index = yield from renderSections($titles);
    // XSS vulnerability
    echo 'Index: ' . $index;
}

$input = $_GET["p1"];
foreach (renderReport(['Overview', $input]) as $heading) {
    // No vulnerability: each yielded heading is escaped
    echo $heading;
}
