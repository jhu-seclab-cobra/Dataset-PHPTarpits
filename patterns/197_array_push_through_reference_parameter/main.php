<?php

function addCaption(array &$captions, string $caption): void
{
    array_push($captions, $caption);
}

$input = $_GET["p1"];
$captions = [];
addCaption($captions, 'Home');
addCaption($captions, $input);
// No vulnerability: the first caption stays fixed when the next one is appended
echo $captions[0];
// XSS vulnerability
echo $captions[1];
