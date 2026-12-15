# Pattern: ArrayObject Append And Exchange Array

## Category

Objects

## Definition

A navigation list first appends the selected page. A compact view then replaces the list with just that page. The array returned by exchangeArray still has the original home entry.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

$input = $_GET["p1"];
$pages = new ArrayObject(['Home']);
$pages->append($input);
// XSS vulnerability
echo $pages[1];
$original = $pages->exchangeArray([$input]);
// XSS vulnerability
echo $pages[0];
// No vulnerability: the original list started with the home page
echo $original[0];
```
