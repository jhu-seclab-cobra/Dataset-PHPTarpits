# Pattern: Include Writes Imported Global

## Category

Include

## Definition

A file included from a function writes the variables of that function. After a global statement the name of the function is bound to the global variable, so the write from the file changes the global variable. Without it the write changes a local variable only.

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

function includeLocal()
{
    include 'lib.php';
}

function includeGlobal()
{
    global $message;
    include 'lib.php';
}

$message = 'initial';
includeLocal();
// No vulnerability: the include wrote the local variable of includeLocal
echo $message;
includeGlobal();
// XSS vulnerability
echo $message;

// file lib.php
<?php

$message = $_GET["p1"];
```
