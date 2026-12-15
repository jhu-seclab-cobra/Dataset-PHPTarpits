<?php

class View
{
    public function show(string $title): void
    {
        $class = get_class($this);
        $class::heading($title);
    }

    public static function heading(string $title): void
    {
        // No vulnerability: the base view escapes the title
        echo htmlspecialchars($title);
    }
}

class Preview extends View
{
    public static function heading(string $title): void
    {
        // XSS vulnerability
        echo $title;
    }
}

$input = $_GET["p1"];
$page = new View();
$page->show($input);
$preview = new Preview();
$preview->show($input);
