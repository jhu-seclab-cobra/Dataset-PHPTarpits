# Pattern: Include Writes Object Property

## Category

Include

## Definition

An included file runs in the scope of the include statement, so it reads the object variables of that scope and writes their properties.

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

class Box
{
    public $title = 'initial';
}

$box = new Box();
include 'lib.php';
// XSS vulnerability
echo $box->title;

// file lib.php
<?php

$box->title = $_GET["p1"];
```
