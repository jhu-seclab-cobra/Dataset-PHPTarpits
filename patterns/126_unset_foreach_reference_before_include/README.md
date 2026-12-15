# Pattern: Unset Foreach Reference Before Include

## Category

References

## Definition

After a foreach loop by reference, unset detaches the loop variable from the last element. An included template can then reuse the variable without changing the array.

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
unset($label);
include 'menu.php';

// file menu.php
<?php

$label = $input;
// No vulnerability: unset detached the loop variable from the last label
echo $labels[1];
// XSS vulnerability
echo $label;
```
