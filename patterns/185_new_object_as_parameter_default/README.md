# Pattern: New Object As Parameter Default

## Category

Functions

## Definition

A menu builder appends a link to a supplied menu or starts a new menu when the argument is omitted. The page menu and help menu start with separate link lists.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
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
```
