<?php

class Page
{
    public string $title = 'Home';

    public function renderer(): Closure
    {
        return include 'title.php';
    }
}

$input = $_GET["p1"];
$page = new Page();
$render = $page->renderer();
$page->title = $input;
// XSS vulnerability
echo $render();
