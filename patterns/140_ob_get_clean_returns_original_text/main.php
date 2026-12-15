<?php

function escapeText(string $text): string
{
    return htmlspecialchars($text);
}

$input = $_GET["p1"];
ob_start('escapeText');
// No vulnerability: the buffer is collected without sending its contents
echo $input;
$preview = ob_get_clean();
// No vulnerability: the original text is escaped before output
echo htmlspecialchars($preview);
