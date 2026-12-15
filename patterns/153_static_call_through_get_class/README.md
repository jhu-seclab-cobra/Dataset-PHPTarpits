# Pattern: Static Call Through Get Class

## Category

Objects

## Definition

The inherited method obtains the class of the current object with get_class. Calling the static method on that name selects the implementation in the subclass.

## Instances

### Instance 1

- CATEGORY: D2
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  YES
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

class View
{
    public function show(string $title): void
    {
        $class = get_class($this);
        $class::heading($title);
    }

    public static function heading(string $title): void
    {
        // No vulnerability: the base view escapes the title
        echo htmlspecialchars($title);
    }
}

class Preview extends View
{
    public static function heading(string $title): void
    {
        // XSS vulnerability
        echo $title;
    }
}

$input = $_GET["p1"];
$page = new View();
$page->show($input);
$preview = new Preview();
$preview->show($input);
```
