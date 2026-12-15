# Pattern: Foreach Closures Capture By Reference

## Category

Functions

## Definition

Each renderer captures the loop variable by reference. The first renderer reads the last caption when the page invokes it after the loop.

## Instances

### Instance 1

- CATEGORY: D2
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: NO
- CODE:

```php
<?php

$input = $_GET["p1"];
$captions = ['heading' => 'Profile', 'subtitle' => $input];
$labels = [];
foreach ($captions as $section => $caption) {
    $labels[$section] = function () use (&$caption): string {
        return trim($caption);
    };
}
// XSS vulnerability
echo $labels['heading']();
```
