# Pattern: Method Writes Property Element

## Category

Objects

## Definition

A method assigns an element of an array property of its object, with a key or with the append syntax []. The write changes the array stored in the object, so a later read of that element outside the method returns the written value.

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
```
