<?php

function store(&$slot, $value)
{
    $slot = $value;
}

$input = $_GET["p1"];
$row = ['id' => 'none', 'name' => 'unknown', 'address' => ['city' => 'unknown']];
store($row['name'], $input);
store($row['address']['city'], $input);
// XSS vulnerability
echo $row['name'];
// XSS vulnerability
echo $row['address']['city'];
// No vulnerability: this key was not passed to the function
echo $row['id'];
