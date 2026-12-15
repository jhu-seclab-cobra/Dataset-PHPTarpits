# Pattern: Closures Returned From Foreach

## Category

Functions

## Definition

A loop builds a renderer for each section and captures its caption by value. The returned renderers keep distinct captions even though the loop uses one variable.

## Instances

### Instance 1

- CATEGORY: D2
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

function sectionLabels(array $captions): array
{
    $labels = [];
    foreach ($captions as $section => $caption) {
        $labels[$section] = function () use ($caption): string {
            return trim($caption);
        };
    }
    return $labels;
}

$input = $_GET["p1"];
$labels = sectionLabels(['heading' => $input, 'footer' => 'Contact']);
// XSS vulnerability
echo $labels['heading']();
// No vulnerability: the footer captured its own fixed caption
echo $labels['footer']();
```
