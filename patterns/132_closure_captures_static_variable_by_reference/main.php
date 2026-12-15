<?php

function collectTags(array $tags): array
{
    static $collected = [];
    $append = function (string $tag) use (&$collected): void {
        $collected[] = trim($tag);
    };
    array_walk($tags, $append);
    return $collected;
}

$input = $_GET["p1"];
collectTags(['News']);
$tags = collectTags([$input]);
// No vulnerability: the first call appended a fixed tag
echo $tags[0];
// XSS vulnerability
echo $tags[1];
