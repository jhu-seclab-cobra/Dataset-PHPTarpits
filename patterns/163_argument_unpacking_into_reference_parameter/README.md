# Pattern: Argument Unpacking Into Reference Parameter

## Category

References

## Definition

Each entry pairs a destination variable with a caption. Unpacking the entry passes the original variable to the formatter by reference. The two entries update different destinations.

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

function setCaption(string &$destination, string $text): void
{
    $destination = trim($text);
}

$input = $_GET["p1"];
$heading = '';
$footer = '';
$captions = [[&$heading, $input], [&$footer, 'Contact']];
foreach ($captions as $arguments) {
    setCaption(...$arguments);
}
// XSS vulnerability
echo $heading;
// No vulnerability: the second entry supplies a fixed footer
echo $footer;
```
