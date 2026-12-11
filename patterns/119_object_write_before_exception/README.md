# Pattern: Object Write Before Exception

## Category

Exceptions

## Definition

A function writes a property of an object that the caller passed in and then throws an exception. The write is not undone: the catch block of the caller reads the property that was written before the throw.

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

class Form
{
    public $name = '';
}

function fill(Form $form, $name)
{
    $form->name = $name;
    if (strlen($name) > 3) {
        throw new Exception('Name too long');
    }
}

$input = $_GET["p1"];
$form = new Form();
try {
    fill($form, $input);
} catch (Exception $e) {
    // XSS vulnerability
    echo $form->name;
}
```
