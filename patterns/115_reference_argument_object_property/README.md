# Pattern: Reference Argument Object Property

## Category

References

## Definition

A property of an object can be passed to a by-reference parameter. The function writes the property of the object, and the other properties of the object keep their values.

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

class Page
{
    public $title = 'untitled';
    public $footer = 'none';
}

function store(&$slot, $value)
{
    $slot = $value;
}

$input = $_GET["p1"];
$page = new Page();
store($page->title, $input);
// XSS vulnerability
echo $page->title;
// No vulnerability: this property was not passed to the function
echo $page->footer;
```
