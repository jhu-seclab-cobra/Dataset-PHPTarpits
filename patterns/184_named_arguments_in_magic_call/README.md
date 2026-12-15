# Pattern: Named Arguments In Magic Call

## Category

Objects

## Definition

A message renderer uses the missing method name as the message type. Its `__call` method reads the heading and the text by their argument names.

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

class Messages
{
    public function __call(string $name, array $arguments): void
    {
        // No vulnerability: the message type and heading are fixed
        echo $name . ' / ' . $arguments['heading'];
        // XSS vulnerability
        echo $arguments['text'];
    }
}

$input = $_GET["p1"];
$messages = new Messages();
$messages->notice(text: $input, heading: 'Preview');
```
