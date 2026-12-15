# Pattern: Array Reduce Previous Caption

## Category

Built-in Functions

## Definition

The breadcrumb renderer holds back one caption so that only parent pages get a separator. Each call receives the caption returned by the previous call. The final caption names the current page.

## Instances

### Instance 1

- CATEGORY: D2
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

function breadcrumb(?string $previous, string $caption): string
{
    if ($previous !== null) {
        // XSS vulnerability
        echo $previous . ' / ';
    }
    return $caption;
}

$input = $_GET["p1"];
$current = array_reduce([$input, 'Settings'], 'breadcrumb');
// No vulnerability: the current page is the last caption
echo $current;
```
