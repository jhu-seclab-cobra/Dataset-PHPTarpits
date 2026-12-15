<?php

class Panel
{
    public array $fields = ['title' => 'Untitled'];
}

$input = $_GET["p1"];
foreach (['header', 'footer'] as $region) {
    $$region = new Panel();
}
$header->fields['title'] = $input;
// XSS vulnerability
echo $header->fields['title'];
// No vulnerability: the footer is a separate panel
echo $footer->fields['title'];
