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
