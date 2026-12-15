# Pattern: Ctype Alnum Before Echo

## Category

Built-in Functions

## Definition

The page prints a normalized product code only if it passes ctype_alnum. The search summary also runs for rejected codes, so the earlier check does not constrain the summary.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  YES
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

$input = $_GET["p1"];
if (ctype_alnum($input)) {
    // No vulnerability: the code contains only letters and digits
    echo 'Product code: ' . strtoupper($input);
}
// XSS vulnerability
echo 'Search: ' . $input;
```
