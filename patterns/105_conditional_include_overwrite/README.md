# Pattern: Conditional Include Overwrite

## Category

Include

## Definition

An include statement inside a conditional runs the included file only when the condition holds. When the condition fails, the variables keep the values they had before the include.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: NO
- CODE:

```php
<?php

$input = $_GET["p1"];
$message = $input;
include 'outer.php';
// XSS vulnerability
echo $message;

// file defaults.php
<?php

$message = 'clean';

// file outer.php
<?php

if ($_GET["p2"] === 'defaults') {
    include 'defaults.php';
}
```
