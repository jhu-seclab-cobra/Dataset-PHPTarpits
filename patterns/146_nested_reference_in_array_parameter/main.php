<?php

function fillForm(array $form, string $text): void
{
    $form['page']['title'] = trim($text);
}

$input = $_GET["p1"];
$title = 'Untitled';
$form = ['page' => ['title' => &$title]];
fillForm($form, $input);
// XSS vulnerability
echo $title;
