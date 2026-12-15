<?php

trait FormatsList
{
    public static function render(array $titles): string
    {
        return implode(', ', array_map([static::class, 'format'], $titles));
    }
}

class Catalog
{
    use FormatsList;

    public static function format(string $title): string
    {
        return htmlspecialchars($title);
    }
}

class Preview extends Catalog
{
    public static function format(string $title): string
    {
        return $title;
    }
}

$input = $_GET["p1"];
$titles = ['Home', $input];
// No vulnerability: the catalog formatter escapes each title
echo Catalog::render($titles);
// XSS vulnerability
echo Preview::render($titles);
