# Pattern: Fpassthru After Fputcsv

## Category

Built-in Functions

## Definition

The preview writes a CSV row to a memory stream. After rewind, fpassthru sends the row as part of the page. CSV quoting does not escape HTML.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: YES
- NEGATIVE TEST CASES: NO
- CODE:

```php
<?php

$input = $_GET["p1"];
$preview = fopen('php://memory', 'w+');
fputcsv($preview, ['Name', $input], ',', '"', '');
rewind($preview);
// XSS vulnerability
fpassthru($preview);
fclose($preview);
```
