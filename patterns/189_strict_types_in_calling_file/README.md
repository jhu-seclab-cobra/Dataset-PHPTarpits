# Pattern: Strict Types In Calling File

## Category

Functions

## Definition

Two callers ask the same function for a page name. A numeric string raises TypeError in the strict file and selects the submitted heading. The other file converts the string to an integer and returns a fixed page name.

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

declare(strict_types=1);

require 'preview.php';

function pageName(int $page): string
{
    return $page === 1 ? 'Cover' : 'Article';
}

$input = $_GET["p1"];
$number = $_GET["p2"];
$page = ctype_digit($number) && strlen($number) <= 4 ? $number : 1;
try {
    $heading = pageName($page);
} catch (TypeError $error) {
    $heading = $input;
}
// XSS vulnerability
echo $heading;
// No vulnerability: the preview converts a numeric string and returns a fixed page name
echo previewName($page, $input);

// file preview.php
<?php

function previewName(int|string $page, string $fallback): string
{
    try {
        return pageName($page);
    } catch (TypeError $error) {
        return $fallback;
    }
}
```
