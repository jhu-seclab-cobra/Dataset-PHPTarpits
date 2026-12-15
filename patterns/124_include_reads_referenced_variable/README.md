# Pattern: Include Reads Referenced Variable

## Category

Include

## Definition

The page heading refers to the title before the include. The included page changes the title and prints the new text through the heading. The title initially holds a copy of the site name.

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
$siteName = 'Library';
$title = $siteName;
$heading = &$title;
include 'search.php';

// file search.php
<?php

$title = 'Search: ' . $input;
// No vulnerability: the site name keeps its original value
echo $siteName;
// XSS vulnerability
echo $heading;
```
