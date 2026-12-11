<?php

function leaf($value)
{
    return $value;
}

function bridge($row)
{
    return leaf($row['k']);
}

$input = $_GET["p1"];
// No vulnerability: the element comes from a literal array
echo bridge(['k' => 'safe']);
// XSS vulnerability
echo bridge(['k' => $input]);
