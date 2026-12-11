# Pattern: Branch Selects Method Result

## Category

Objects

## Definition

A conditional expression selects an object of one of two classes, and a method call on the result runs the method of the selected class. The returned value depends on which class the condition selects.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  YES
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: NO
- CODE:

```php
<?php

class RawView
{
    public function render($text)
    {
        return $text;
    }
}

class EscapedView
{
    public function render($text)
    {
        return htmlspecialchars($text);
    }
}

$input = $_GET["p1"];
$view = $_GET["p2"] === 'raw' ? new RawView() : new EscapedView();
// XSS vulnerability
echo $view->render($input);
```
