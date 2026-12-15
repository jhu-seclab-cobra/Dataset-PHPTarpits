# Pattern: Shutdown Closure Captures By Reference

## Category

Functions

## Definition

The shutdown function captures the footer by reference. It reads the escaped footer at the end of the request, after the page has formatted it.

## Instances

### Instance 1

- CATEGORY: D2
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  YES
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

$input = $_GET["p1"];
$footer = $input;
register_shutdown_function(function () use (&$footer): void {
    // No vulnerability: the footer has been escaped by the time it is printed
    echo $footer;
});
$footer = 'Author: ' . htmlspecialchars(trim($footer));
```
