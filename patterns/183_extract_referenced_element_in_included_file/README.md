# Pattern: Extract Referenced Element In Included File

## Category

Include

## Definition

An included file exposes the published title and a draft through EXTR_REFS. The published entry contains a copy. The draft entry already refers to the caller's title and follows changes made after the include.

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

$input = $_GET["p1"];
$title = 'Summer issue';
include 'layout.php';
if ($input !== '') {
    $title = $input;
}
// No vulnerability: the published entry holds a copy of the original title
echo $published;
// XSS vulnerability
echo $draft;

// file layout.php
<?php

$bindings = ['published' => $title, 'draft' => &$title];
extract($bindings, EXTR_REFS);
```
