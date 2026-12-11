# Pattern: Reference Argument Static Element

## Category

References

## Definition

An element of an array stored in a static property can be passed to a by-reference parameter. The function writes the element of the property, and the other elements keep their values.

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

class Settings
{
    public static $values = ['title' => 'unknown', 'footer' => 'unknown'];
}

function store(&$slot, $value)
{
    $slot = $value;
}

$input = $_GET["p1"];
store(Settings::$values['title'], $input);
// XSS vulnerability
echo Settings::$values['title'];
// No vulnerability: this key was not passed to the function
echo Settings::$values['footer'];
```
