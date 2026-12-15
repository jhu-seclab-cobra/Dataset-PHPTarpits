<?php

class Menu
{
    public array $links = [];
}

function addLink(string $label, Menu $menu = new Menu()): Menu
{
    $menu->links[] = $label;
    return $menu;
}

$input = $_GET["p1"];
$pages = addLink($input);
addLink('Index', $pages);
$help = addLink('Help');
// XSS vulnerability
echo implode(' / ', $pages->links);
// No vulnerability: the second default menu has its own list
echo implode(' / ', $help->links);
