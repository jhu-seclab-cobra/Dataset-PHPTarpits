<?php

function reportTitle(string $title = 'Report'): string
{
    static $name = trim($title);
    return $name;
}

$input = $_GET["p1"];
// No vulnerability: the header escapes the title
echo htmlspecialchars(reportTitle($input));
// XSS vulnerability
echo reportTitle();
