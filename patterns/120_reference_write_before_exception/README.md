# Pattern: Reference Write Before Exception

## Category

Exceptions

## Definition

A function writes its by-reference parameter and then throws an exception. The write is not undone: the catch block of the caller reads the variable that was written before the throw.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: NO
- CODE:

```php
<?php

function parse(&$output, $text)
{
    $output = $text;
    if (!is_numeric($text)) {
        throw new Exception('Not a number');
    }
}

$input = $_GET["p1"];
$number = '0';
try {
    parse($number, $input);
} catch (Exception $e) {
    // XSS vulnerability
    echo 'Invalid number: ' . $number;
}
```
