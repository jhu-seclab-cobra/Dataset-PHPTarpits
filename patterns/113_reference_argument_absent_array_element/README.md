# Pattern: Reference Argument Absent Array Element

## Category

References

## Definition

An array element that does not exist yet can be passed to a by-reference parameter. PHP creates the array and the element at the call, and the function writes into that element.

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
store($form['name'], $input);
store($form['kind'], 'text');
// XSS vulnerability
echo $form['name'];
// No vulnerability: this key holds a literal
echo $form['kind'];
```
