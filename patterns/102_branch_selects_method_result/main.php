<?php

class RawView
{
    public function render($text)
    {
        return $text;
    }
}

class EscapedView
{
    public function render($text)
    {
        return htmlspecialchars($text);
    }
}

$input = $_GET["p1"];
$view = $_GET["p2"] === 'raw' ? new RawView() : new EscapedView();
// XSS vulnerability
echo $view->render($input);
