<?php

class Page
{
    private $title = 'safe';

    public function setTitle($title)
    {
        $this->title = $title;
        return $this;
    }

    public function show()
    {
        // XSS vulnerability
        echo $this->title;
    }
}

$input = $_GET["p1"];
$page = new Page();
$page->setTitle($input)->show();
