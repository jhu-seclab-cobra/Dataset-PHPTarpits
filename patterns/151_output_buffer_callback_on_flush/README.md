# Pattern: Output Buffer Callback On Flush

## Category

Built-in Functions

## Definition

The output handler escapes the entire text block when the buffer is flushed. The caller sends the result of the handler to the page.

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

function escapeBlock(string $text): string
{
    return htmlspecialchars($text);
}

$input = $_GET["p1"];
ob_start('escapeBlock');
// No vulnerability: the output handler escapes the text on flush
echo 'Comment: ' . $input;
ob_end_flush();
```
