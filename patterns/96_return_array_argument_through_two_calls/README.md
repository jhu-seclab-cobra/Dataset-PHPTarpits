# Pattern: Return Array Argument Through Two Calls

## Category

Functions

## Definition

A function passes an element of its array parameter to a second function and returns the result. Each call returns the element of the array it received, so one call can return a literal and another call a request value.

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
```
