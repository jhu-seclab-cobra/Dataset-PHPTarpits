# Pattern: Returned Object Property Reference

## Category

References

## Definition

A form field keeps a reference to a variable passed to its factory. Assigning the variable after the factory returns changes the value read through the field. The initial value was copied when the field was created.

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

class Field
{
    public string $initial;
    public string $value;
}

function bindField(string &$value): Field
{
    $field = new Field();
    $field->initial = $value;
    $field->value = &$value;
    return $field;
}

$input = $_GET["p1"];
$name = 'Guest';
$field = bindField($name);
$name = $input;
// No vulnerability: the field copied the initial name before the edit
echo $field->initial;
// XSS vulnerability
echo $field->value;
```
