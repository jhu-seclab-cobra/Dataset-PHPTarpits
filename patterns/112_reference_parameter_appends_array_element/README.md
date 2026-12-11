# Pattern: Reference Parameter Appends Array Element

## Category

References

## Definition

A function with an array parameter passed by reference appends an element with the append syntax []. The array of the caller receives the element, so each call adds one element and the earlier elements keep their values.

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
```
