<?php

class Collection
{
    public $items = [];

    public function __construct($first)
    {
        $this->items[] = $first;
    }

    public function add($item)
    {
        $this->items[] = $item;
    }

    public function put($key, $item)
    {
        $this->items[$key] = $item;
    }
}

$input = $_GET["p1"];
$list = new Collection($input);
$list->add($input);
$list->put('name', $input);
$list->put('label', 'text');
// XSS vulnerability
echo $list->items[0];
// XSS vulnerability
echo $list->items[1];
// XSS vulnerability
echo $list->items['name'];
// No vulnerability: this key holds a literal
echo $list->items['label'];
