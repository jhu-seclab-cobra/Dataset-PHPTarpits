# Pattern: Callback Named From Nested Default

## Category

Built-in Functions

## Definition

A chart keeps a declared default array that names the data type of each property. A check builds the name of a type test function from that entry, such as is_bool or is_string, and calls it with call_user_func. A nested foreach loop lists the properties that pass the check, so a value that fails the test of its type is not listed.

## Instances

### Instance 1

- CATEGORY: D2
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

class Chart
{
    private $configuration = [
        'showTip' => ['datatype' => 'bool'],
        'lineColor' => ['datatype' => 'string'],
    ];
    private $properties = [];

    public function set($name, $value)
    {
        $this->properties[] = [$name => $value];
    }

    private function accepts($name, $value)
    {
        return call_user_func('is_' . $this->configuration[$name]['datatype'], $value);
    }

    public function describe()
    {
        $lines = [];
        foreach ($this->properties as $property) {
            foreach ($property as $name => $value) {
                if ($this->accepts($name, $value)) {
                    $lines[] = $name . ': ' . $value;
                }
            }
        }
        return implode(', ', $lines);
    }
}

$input = $_GET["p1"];
$line = new Chart();
$line->set('lineColor', $input);
// XSS vulnerability
echo $line->describe();
$tip = new Chart();
$tip->set('showTip', $input);
// No vulnerability: is_bool rejects the string, so the value is not listed
echo $tip->describe();
```
