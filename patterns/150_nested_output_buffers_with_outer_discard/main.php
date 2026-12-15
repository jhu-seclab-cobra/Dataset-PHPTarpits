<?php

function renderHeading(string $title): void
{
    ob_start();
    // No vulnerability: the inner buffer flushes into a page buffer that is discarded
    echo '<h1>' . $title . '</h1>';
    ob_end_flush();
}

$input = $_GET["p1"];
ob_start();
renderHeading($input);
$bytes = ob_get_length();
ob_end_clean();
// No vulnerability: only the byte count is printed
echo $bytes;
