# Pattern: Include Once Reassigns Variable

## Category

Include

## Definition

An included file runs in the scope of the include statement. A variable that the file assigns replaces the value the variable had before, so a file that escapes the variable changes what the code after the include statement prints.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  YES
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

$input = $_GET["p1"];
$message = $input;
include_once 'sanitize.php';
// No vulnerability: sanitize.php replaced the value with its escaped form
echo $message;

// file sanitize.php
<?php

$message = htmlspecialchars($message);
```
