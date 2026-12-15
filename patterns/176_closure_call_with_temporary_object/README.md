# Pattern: Closure Call With Temporary Object

## Category

Functions

## Definition

A message formatter uses the private prefix of the object supplied to Closure::call and receives the caption as its argument. A direct call afterwards uses the original prefix again.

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

class Channel
{
    private string $prefix;

    public function __construct(string $prefix)
    {
        $this->prefix = $prefix;
    }

    public function formatter(): Closure
    {
        return function (string $message): string {
            return $this->prefix . ': ' . $message;
        };
    }
}

$input = $_GET["p1"];
$prefix = $_GET["p2"];
$system = new Channel('System');
$topic = new Channel($prefix);
$format = $system->formatter();
// XSS vulnerability
echo $format->call($topic, $input);
// No vulnerability: the direct call uses the original system prefix and a fixed message
echo $format('Delivered');
```
