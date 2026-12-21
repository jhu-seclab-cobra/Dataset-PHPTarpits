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
