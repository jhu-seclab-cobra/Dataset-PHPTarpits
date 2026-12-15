# Pattern: Array Copy After Foreach By Reference

## Category

References

## Definition

The loop variable still refers to the last label when the array is copied. Editing that label in the copy also changes it in the original array. The first label is copied by value.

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
$labels = [' Home ', ' Help '];
foreach ($labels as &$label) {
    $label = trim($label);
}
$preview = $labels;
$preview[0] .= ' - ' . $input;
$preview[1] .= ' - ' . $input;
// No vulnerability: the first label was copied by value
echo $labels[0];
// XSS vulnerability
echo $labels[1];
```
