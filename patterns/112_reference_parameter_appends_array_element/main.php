<?php

function addItem(array &$items, $item)
{
    $items[] = $item;
}

$input = $_GET["p1"];
$items = [];
addItem($items, 'first');
addItem($items, $input);
// No vulnerability: this element holds a literal
echo $items[0];
// XSS vulnerability
echo $items[1];
