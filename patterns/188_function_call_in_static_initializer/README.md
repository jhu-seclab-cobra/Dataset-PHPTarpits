# Pattern: Function Call In Static Initializer

## Category

Functions

## Definition

The first call trims and stores the report title in a static variable. The header escapes that title. The footer reads the stored title without supplying another name.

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

function reportTitle(string $title = 'Report'): string
{
    static $name = trim($title);
    return $name;
}

$input = $_GET["p1"];
// No vulnerability: the header escapes the title
echo htmlspecialchars(reportTitle($input));
// XSS vulnerability
echo reportTitle();
```
