<?php

function readRow(array $row, string &...$columns): void
{
    foreach ($row as $index => $value) {
        $columns[$index] = $value;
    }
}

$input = $_GET["p1"];
$name = '';
$level = '';
readRow([$input, 'Member'], $name, $level);
// XSS vulnerability
echo $name;
// No vulnerability: the second column supplies a fixed membership level
echo $level;
