<?php

class Settings
{
    public static $values = ['title' => 'unknown', 'footer' => 'unknown'];
}

function store(&$slot, $value)
{
    $slot = $value;
}

$input = $_GET["p1"];
store(Settings::$values['title'], $input);
// XSS vulnerability
echo Settings::$values['title'];
// No vulnerability: this key was not passed to the function
echo Settings::$values['footer'];
