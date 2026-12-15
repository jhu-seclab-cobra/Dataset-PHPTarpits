# Pattern: Fread After Fwrite

## Category

Built-in Functions

## Definition

The script writes a preview to a memory stream. After rewind, fread reads the bytes written to that stream. The number of bytes reported by fwrite is an integer.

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

$input = $_GET["p1"];
$stream = fopen('php://memory', 'w+');
$length = fwrite($stream, $input);
rewind($stream);
$preview = $length > 0 ? fread($stream, $length) : '';
fclose($stream);
// No vulnerability: fwrite returns a byte count
echo $length;
// XSS vulnerability
echo $preview;
```
