# Pattern: Parse Str Through Reference Parameter

## Category

Built-in Functions

## Definition

A query reader passes its output parameter to parse_str. The caller reads a field from the array filled by the inner call.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: NO
- CODE:

```php
<?php

function readFilters(string $query, array &$filters): void
{
    parse_str($query, $filters);
}

$input = $_GET["p1"];
$filters = [];
readFilters($input, $filters);
if (isset($filters['name']) && is_string($filters['name'])) {
    // XSS vulnerability
    echo $filters['name'];
}
```
