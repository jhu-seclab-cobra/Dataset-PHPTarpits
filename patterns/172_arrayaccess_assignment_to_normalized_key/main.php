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
