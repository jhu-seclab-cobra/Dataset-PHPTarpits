# Pattern: Foreach By Reference In Array Parameter

## Category

References

## Definition

The function receives the array by value and edits each label by reference. Only the entry bound to the caller’s variable carries the edit back to the caller.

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

function prefixLabels(array $labels, string $prefix): array
{
    foreach ($labels as &$label) {
        $label = $prefix . ' ' . $label;
    }
    return $labels;
}

$input = $_GET["p1"];
$title = 'Overview';
$labels = ['Home', &$title];
$menu = prefixLabels($labels, $input);
// No vulnerability: the first label changed only in the local copy
echo $labels[0];
// XSS vulnerability
echo $menu[0];
// XSS vulnerability
echo $title;
```
