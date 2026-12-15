# Pattern: Current Returns Array Element

## Category

Built-in Functions

## Definition

The current function returns the row at the internal array pointer. Indexing the result selects a field of that row. The name comes from the request and the role is fixed.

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
$rows = [
    ['name' => $input, 'role' => 'Reader'],
    ['name' => 'Editor', 'role' => 'Staff'],
];
// XSS vulnerability
echo current($rows)['name'];
// No vulnerability: the role in the current row is a fixed label
echo current($rows)['role'];
```
