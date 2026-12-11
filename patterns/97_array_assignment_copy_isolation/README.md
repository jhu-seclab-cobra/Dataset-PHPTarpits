# Pattern: Array Assignment Copy Isolation

## Category

Array

## Definition

Assigning an array to a variable copies the array by value. A later write to one variable changes only the array of that variable, and the other variable keeps its elements.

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

$input = $_GET["p1"];
$original = [$input];
$copy = $original;
$copy[0] = 'fixed';
// No vulnerability: only the copy was overwritten
echo $copy[0];
// XSS vulnerability
echo $original[0];
$saved = $original;
$original[0] = 'fixed';
// XSS vulnerability
echo $saved[0];
```
