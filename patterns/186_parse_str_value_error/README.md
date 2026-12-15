# Pattern: Parse Str Value Error

## Category

Built-in Functions

## Definition

The query importer displays the number of parsed fields on success. If parse_str rejects a query containing a null byte, the error message includes the original query.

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
try {
    parse_str($input, $fields);
    // No vulnerability: only the number of parsed fields is displayed
    echo count($fields);
} catch (ValueError $error) {
    // XSS vulnerability
    echo 'Invalid query: ' . $input;
}
```
