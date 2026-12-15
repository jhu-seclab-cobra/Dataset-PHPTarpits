# Pattern: Returned Closures Share Local Variable

## Category

Functions

## Definition

The factory returns two closures that share a local array by reference. One appends a notice and the other formats the notices after the factory has returned.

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

function noticeBoard(): array
{
    $notices = [];
    $add = function (string $text) use (&$notices): void {
        $notices[] = $text;
    };
    $render = function () use (&$notices): string {
        return implode(', ', $notices);
    };
    return [$add, $render];
}

$input = $_GET["p1"];
[$post, $show] = noticeBoard();
$post($input);
// XSS vulnerability
echo $show();
```
