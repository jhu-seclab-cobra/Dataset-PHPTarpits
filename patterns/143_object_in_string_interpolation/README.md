# Pattern: Object In String Interpolation

## Category

Objects

## Definition

String interpolation calls __toString on the label. The method escapes the text before PHP inserts it into the surrounding string.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  YES
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

class Label
{
    private string $text;

    public function __construct(string $text)
    {
        $this->text = $text;
    }

    public function __toString(): string
    {
        return htmlspecialchars($this->text);
    }
}

$input = $_GET["p1"];
$label = new Label($input);
// No vulnerability: the label escapes its text during conversion
print "Search: $label";
```
