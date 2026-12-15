# Pattern: Write Through Variadic References

## Category

Functions

## Definition

A row reader assigns each column to the corresponding variable collected by a variadic parameter passed by reference. The caller displays the imported name and membership level.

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

function readRow(array $row, string &...$columns): void
{
    foreach ($row as $index => $value) {
        $columns[$index] = $value;
    }
}

$input = $_GET["p1"];
$name = '';
$level = '';
readRow([$input, 'Member'], $name, $level);
// XSS vulnerability
echo $name;
// No vulnerability: the second column supplies a fixed membership level
echo $level;
```
