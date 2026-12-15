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
