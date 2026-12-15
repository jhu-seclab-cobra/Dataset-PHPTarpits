# Pattern: Generator Updates Reference After Yield

## Category

Generators

## Definition

A generator yields escaped labels for a list. When iteration resumes, it records the original label in a progress field shared with the caller. The caller displays the last completed label.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  YES
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

function renderLabels(array $labels, string &$last): Generator
{
    foreach ($labels as $label) {
        yield htmlspecialchars($label);
        $last = $label;
    }
}

$input = $_GET["p1"];
$last = '';
foreach (renderLabels(['Home', $input], $last) as $caption) {
    // No vulnerability: the generator escapes each displayed label
    echo $caption;
}
// XSS vulnerability
echo 'Last displayed: ' . $last;
```
