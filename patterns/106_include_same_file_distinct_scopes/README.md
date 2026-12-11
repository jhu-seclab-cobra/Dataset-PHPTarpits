# Pattern: Include Same File Distinct Scopes

## Category

Include

## Definition

A file included from a function body runs in the scope of that function, and the same file included at the top level runs in the global scope. A variable that the file assigns is written in the scope of the include statement.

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

function showLocal()
{
    $message = 'initial';
    include 'wrap.php';
    // XSS vulnerability
    echo $message;
}

$message = 'initial';
include 'wrap.php';
// XSS vulnerability
echo $message;
showLocal();

// file lib.php
<?php

$message = $_GET["p1"];

// file wrap.php
<?php

include 'lib.php';
```
