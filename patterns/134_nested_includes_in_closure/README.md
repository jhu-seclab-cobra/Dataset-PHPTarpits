# Pattern: Nested Includes In Closure

## Category

Include

## Definition

A closure includes a layout that includes a row template. Both files run in the scope of the closure. The layout and the row template read different keys of the same argument.

## Instances

### Instance 1

- CATEGORY: D2
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

$input = $_GET["p1"];
$render = function (array $row): void {
    include 'layout.php';
};
$render(['name' => $input, 'role' => 'Reader']);

// file layout.php
<?php

// No vulnerability: the role is a fixed label
echo $row['role'];
include 'row.php';

// file row.php
<?php

// XSS vulnerability
echo $row['name'];
```
