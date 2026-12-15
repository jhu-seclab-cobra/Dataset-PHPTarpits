# Pattern: ArrayAccess Assignment To Normalized Key

## Category

Objects

## Definition

A collection accepts field names in any letter case. An indexed assignment calls offsetSet, which stores the value under a lowercase key. The view reads that key from the exported array.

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

class FormFields implements ArrayAccess
{
    private array $fields = [];

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->fields[strtolower($offset)]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->fields[strtolower($offset)];
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        $this->fields[strtolower($offset)] = $value;
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->fields[strtolower($offset)]);
    }

    public function export(): array
    {
        return $this->fields;
    }
}

$input = $_GET["p1"];
$form = new FormFields();
$form['Title'] = $input;
$fields = $form->export();
// XSS vulnerability
echo $fields['title'];
```
