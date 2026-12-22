# Pattern: Array Key After Property Getter

## Category

Objects

## Definition

A form field stores its value and label under separate keys. The getter returns both options, and the form displays only the fixed label.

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
```
