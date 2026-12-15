<?php

function escapeBlock(string $text): string
{
    return htmlspecialchars($text);
}

$input = $_GET["p1"];
ob_start('escapeBlock');
// No vulnerability: the output handler escapes the text on flush
echo 'Comment: ' . $input;
ob_end_flush();
