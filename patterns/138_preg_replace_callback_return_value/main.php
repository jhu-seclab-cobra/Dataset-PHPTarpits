<?php

function render(string $template, array $fields): string
{
    $replace = function (array $match) use ($fields): string {
        return $fields[$match[1]];
    };
    return preg_replace_callback('/\{(\w+)\}/', $replace, $template);
}

$input = $_GET["p1"];
// XSS vulnerability
echo render('Hello, {name}', ['name' => $input]);
