# Pattern: Variable Variables Hold Objects

## Category

Variables

## Definition

A loop creates a panel for each variable name. Writing an element of the header panel through its ordinary variable name leaves the footer panel unchanged.

## Instances

### Instance 1

- CATEGORY: D2
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

class Panel
{
    public array $fields = ['title' => 'Untitled'];
}

$input = $_GET["p1"];
foreach (['header', 'footer'] as $region) {
    $$region = new Panel();
}
$header->fields['title'] = $input;
// XSS vulnerability
echo $header->fields['title'];
// No vulnerability: the footer is a separate panel
echo $footer->fields['title'];
```
