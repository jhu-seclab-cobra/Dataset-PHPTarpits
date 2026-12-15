# Pattern: Enum Case Identity In Format Selection

## Category

Objects

## Definition

A request selects a display format. The renderer compares the resulting enum object with the named cases to decide whether to escape a caption.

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

enum Format
{
    case Markup;
    case Text;
}

function displayFormat(string $name): Format
{
    return $name === 'raw' ? Format::Markup : Format::Text;
}

$input = $_GET["p1"];
$name = $_GET["p2"];
$format = displayFormat($name);
if ($format === Format::Markup) {
    // XSS vulnerability
    echo $input;
} elseif ($format === Format::Text) {
    // No vulnerability: text captions are escaped
    echo htmlspecialchars($input);
}
```
