<?php

class Profile implements ArrayAccess
{
    private array $fields;

    public function __construct(array $fields)
    {
        $this->fields = $fields;
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->fields[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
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
$profile = new Profile(['name' => $input, 'level' => 'Member']);
['name' => $name, 'level' => $level] = $profile;
// XSS vulnerability
echo $name;
// No vulnerability: the membership level comes from a separate fixed field
echo $level;
