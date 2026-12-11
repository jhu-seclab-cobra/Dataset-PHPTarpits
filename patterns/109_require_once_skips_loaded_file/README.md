# Pattern: Require Once Skips Loaded File

## Category

Include

## Definition

The require_once statement includes a file only when no earlier include or require of it has run. A later require_once of the same file does nothing, so the variables that the file assigns keep the values the later code gave them.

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

require_once 'leaf.php';
$message = 'clean';
include 'outer.php';
// No vulnerability: require_once does not run leaf.php again
echo $message;

// file leaf.php
<?php

$message = $_GET["p1"];

// file outer.php
<?php

require_once 'leaf.php';
```

### Instance 2

- CATEGORY: S0
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: NO
- CODE:

```php
<?php

require_once 'leaf.php';
$message = $_GET["p1"];
include 'outer.php';
// XSS vulnerability
echo $message;

// file leaf.php
<?php

$message = 'clean';

// file outer.php
<?php

require_once 'leaf.php';
```
