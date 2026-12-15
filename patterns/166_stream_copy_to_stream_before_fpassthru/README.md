# Pattern: Stream Copy To Stream Before Fpassthru

## Category

Built-in Functions

## Definition

A page copies a text fragment into a preview stream. The copy operation returns a byte count. Reading the destination sends the original text to the page.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: YES
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

$input = $_GET["p1"];
$fragment = fopen('php://memory', 'w+');
$preview = fopen('php://memory', 'w+');
fwrite($fragment, $input);
rewind($fragment);
$bytes = stream_copy_to_stream($fragment, $preview);
fclose($fragment);
// No vulnerability: the copy operation returns a byte count
echo $bytes;
rewind($preview);
// XSS vulnerability
fpassthru($preview);
fclose($preview);
```
