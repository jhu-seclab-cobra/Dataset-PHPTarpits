<?php

class Page
{
    public string $title = 'Home';

    public function renderer(): Closure
    {
        return function (): string {
            return $this->title;
        };
    }
}

$input = $_GET["p1"];
$home = new Page();
$draft = new Page();
$draft->title = $input;
$renderHome = $home->renderer();
$renderDraft = Closure::bind($renderHome, $draft);
// XSS vulnerability
echo $renderDraft();
// No vulnerability: the original renderer remains bound to the home page
echo $renderHome();
