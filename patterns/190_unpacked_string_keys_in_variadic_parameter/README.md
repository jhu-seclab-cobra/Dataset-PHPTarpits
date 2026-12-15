# Pattern: Unpacked String Keys In Variadic Parameter

## Category

Functions

## Definition

A page passes its options by unpacking a string-keyed array. The variadic parameter retains the names so the template can read the title and footer separately.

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

function renderPage(string ...$options): void
{
    // XSS vulnerability
    echo $options['title'];
    // No vulnerability: the footer has a separate key with a fixed value
    echo $options['footer'];
}

$input = $_GET["p1"];
$settings = ['footer' => 'Contact', 'title' => $input];
renderPage(...$settings);
```
