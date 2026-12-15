# Pattern: Ob Get Clean Returns Original Text

## Category

Built-in Functions

## Definition

The output buffer holds the text printed by the first echo. The ob_get_clean function discards the output handler result and returns the original text. The last echo prints that text after HTML escaping.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  YES
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

function escapeText(string $text): string
{
    return htmlspecialchars($text);
}

$input = $_GET["p1"];
ob_start('escapeText');
// No vulnerability: the buffer is collected without sending its contents
echo $input;
$preview = ob_get_clean();
// No vulnerability: the original text is escaped before output
echo htmlspecialchars($preview);
```
