# Pattern: Compound Assignment Decoded Property

## Category

Built-in Functions

## Definition

The json_decode function turns a JSON text into objects. A compound assignment such as .= on a property of such an object reads the decoded value, appends to it and stores the result in the same property.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: NO
- CODE:

```php
<?php

$input = $_GET["p1"];
$items = json_decode($input);
foreach ($items as $key => $item) {
    $items[$key]->name .= ' (copy)';
    // XSS vulnerability
    echo $items[$key]->name;
}
```
