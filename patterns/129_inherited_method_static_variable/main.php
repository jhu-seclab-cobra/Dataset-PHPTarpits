<?php

class Page
{
    public static function title(?string $value = null): string
    {
        static $title = 'Home';
        if ($value !== null) {
            $title = $value;
        }
        return $title;
    }
}

class SearchPage extends Page
{
}

$input = $_GET["p1"];
SearchPage::title($input);
// XSS vulnerability
echo Page::title();
