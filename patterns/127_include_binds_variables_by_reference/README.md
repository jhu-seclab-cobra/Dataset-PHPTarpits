# Pattern: Include Binds Variables By Reference

## Category

Include

## Definition

An included settings file binds the template heading to the page title by reference. A nonempty title supplied after the include also changes the heading.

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
include 'layout.php';
if ($input !== '') {
    $title = $input;
}
// XSS vulnerability
echo $heading;

// file layout.php
<?php

$title = 'Home';
$heading = &$title;
```
