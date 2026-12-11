# Pattern: Reference Argument Array Element

## Category

References

## Definition

An element of an array, also an element of a nested array, can be passed to a by-reference parameter. The function writes the element of the caller's array and no other element changes.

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
```
