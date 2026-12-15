<?php

class SearchPanel
{
    public function load(string $query): string
    {
        $title = 'Search';
        include 'page.php';
        return $title;
    }
}

$input = $_GET["p1"];
$panel = new SearchPanel();
// No vulnerability: the panel returns its local title
echo $panel->load($input);
// XSS vulnerability
echo $title;
