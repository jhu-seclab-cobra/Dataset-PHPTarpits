# Pattern: String Keys In Array Unpacking

## Category

Array

## Definition

A page unpacks display options over its defaults. A supplied string key replaces the corresponding default and leaves the other keys intact.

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
$options = ['title' => $input];
$page = ['title' => 'Home', 'footer' => 'Contact', ...$options];
// XSS vulnerability
echo $page['title'];
// No vulnerability: the options do not replace the footer
echo $page['footer'];
```
