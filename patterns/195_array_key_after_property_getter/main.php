<?php

class FormField
{
    private array $options = [];

    public function setOption(string $key, string $value): void
    {
        $this->options[$key] = $value;
    }

    public function getOptions(): array
    {
        return $this->options;
    }
}

$input = $_GET["p1"];
$field = new FormField();
$field->setOption('value', $input);
$field->setOption('label', 'Subject');
// No vulnerability: the label is fixed and the request supplies only the value
echo $field->getOptions()['label'];
