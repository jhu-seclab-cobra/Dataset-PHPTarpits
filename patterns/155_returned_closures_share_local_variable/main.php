<?php

function noticeBoard(): array
{
    $notices = [];
    $add = function (string $text) use (&$notices): void {
        $notices[] = $text;
    };
    $render = function () use (&$notices): string {
        return implode(', ', $notices);
    };
    return [$add, $render];
}

$input = $_GET["p1"];
[$post, $show] = noticeBoard();
$post($input);
// XSS vulnerability
echo $show();
