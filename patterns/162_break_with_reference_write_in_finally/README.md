# Pattern: Break With Reference Write In Finally

## Category

Exceptions

## Definition

A label importer stops at the first oversized label. Its progress field records the last label inspected, including the one that caused the break.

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

function importLabels(array $labels, string &$last): array
{
    $accepted = [];
    foreach ($labels as $label) {
        try {
            if (strlen($label) > 12) {
                break;
            }
            $accepted[] = $label;
        } finally {
            $last = $label;
        }
    }
    return $accepted;
}

$input = $_GET["p1"];
$last = '';
$imported = importLabels(['Home', $input, 'Help'], $last);
// No vulnerability: only the number of imported labels is displayed
echo count($imported);
// XSS vulnerability
echo 'Last checked: ' . $last;
```
