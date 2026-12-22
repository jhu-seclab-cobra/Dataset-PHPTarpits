# Pattern: Array Push Through Reference Parameter

## Category

Built-in Functions

## Definition

A function calls array_push on a list passed by reference. The first call adds a fixed caption and the second adds the submitted caption. The caller displays them by index.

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

function addCaption(array &$captions, string $caption): void
{
    array_push($captions, $caption);
}

$input = $_GET["p1"];
$captions = [];
addCaption($captions, 'Home');
addCaption($captions, $input);
// No vulnerability: the first caption stays fixed when the next one is appended
echo $captions[0];
// XSS vulnerability
echo $captions[1];
```
