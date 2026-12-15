<?php

function makeSection(): Closure
{
    return function (?string $title = null): string {
        static $settings = ['title' => 'Untitled'];
        if ($title !== null) {
            $settings['title'] = $title;
        }
        return $settings['title'];
    };
}

$input = $_GET["p1"];
$sidebar = makeSection();
$content = makeSection();
$content($input);
// No vulnerability: the sidebar has its own static array
echo $sidebar();
// XSS vulnerability
echo $content();
