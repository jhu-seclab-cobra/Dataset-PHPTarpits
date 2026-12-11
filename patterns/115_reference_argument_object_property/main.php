<?php

class Page
{
    public $title = 'untitled';
    public $footer = 'none';
}

function store(&$slot, $value)
{
    $slot = $value;
}

$input = $_GET["p1"];
$page = new Page();
store($page->title, $input);
// XSS vulnerability
echo $page->title;
// No vulnerability: this property was not passed to the function
echo $page->footer;
