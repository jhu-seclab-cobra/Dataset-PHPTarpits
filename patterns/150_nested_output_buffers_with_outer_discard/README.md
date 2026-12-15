# Pattern: Nested Output Buffers With Outer Discard

## Category

Built-in Functions

## Definition

The component flushes its output into the page buffer. The page measures the rendered size and discards that buffer. Only the byte count is sent.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

function renderHeading(string $title): void
{
    ob_start();
    // No vulnerability: the inner buffer flushes into a page buffer that is discarded
    echo '<h1>' . $title . '</h1>';
    ob_end_flush();
}

$input = $_GET["p1"];
ob_start();
renderHeading($input);
$bytes = ob_get_length();
ob_end_clean();
// No vulnerability: only the byte count is printed
echo $bytes;
```
