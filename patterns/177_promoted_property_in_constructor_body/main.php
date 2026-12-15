<?php

class Page
{
    public string $original;

    public function __construct(public string $title)
    {
        $this->original = $this->title;
        $this->title = htmlspecialchars($this->title);
    }
}

$input = $_GET["p1"];
$page = new Page($input);
// No vulnerability: the constructor escapes the displayed title
echo $page->title;
// XSS vulnerability
echo $page->original;
