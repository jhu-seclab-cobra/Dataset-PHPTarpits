# Pattern: ArrayAccess OffsetGet By Reference

## Category

References

## Definition

A form binds its editable name to a record field. Returning the field by reference lets a write through the form update the record without calling offsetSet. The role stays unchanged.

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

class Record implements ArrayAccess
{
    public array $fields = ['name' => 'Guest', 'role' => 'Reader'];

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->fields[$offset]);
    }

    public function &offsetGet(mixed $offset): mixed
    {
        return $this->fields[$offset];
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        $this->fields[$offset] = $value;
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->fields[$offset]);
    }
}

$input = $_GET["p1"];
$record = new Record();
$name = &$record['name'];
$name = trim($input);
// XSS vulnerability
echo $record->fields['name'];
// No vulnerability: only the name was bound by reference
echo $record->fields['role'];
```
