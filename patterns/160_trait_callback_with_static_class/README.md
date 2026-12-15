# Pattern: Trait Callback With Static Class

## Category

Objects

## Definition

A trait builds a callback from the called class and a formatter name. The inherited method selects the formatter of the subclass when it renders a preview.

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

trait FormatsList
{
    public static function render(array $titles): string
    {
        return implode(', ', array_map([static::class, 'format'], $titles));
    }
}

class Catalog
{
    use FormatsList;

    public static function format(string $title): string
    {
        return htmlspecialchars($title);
    }
}

class Preview extends Catalog
{
    public static function format(string $title): string
    {
        return $title;
    }
}

$input = $_GET["p1"];
$titles = ['Home', $input];
// No vulnerability: the catalog formatter escapes each title
echo Catalog::render($titles);
// XSS vulnerability
echo Preview::render($titles);
```
