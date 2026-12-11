<?php

function store(&$slot, $value)
{
    $slot = $value;
}

$input = $_GET["p1"];
store($form['name'], $input);
store($form['kind'], 'text');
// XSS vulnerability
echo $form['name'];
// No vulnerability: this key holds a literal
echo $form['kind'];
