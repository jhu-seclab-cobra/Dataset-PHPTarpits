# Pattern: Inherited Method Static Variable

## Category

Objects

## Definition

An inherited method shares its static variable across calls through the parent and child classes. Setting a title through the child changes the title returned through the parent.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: NO
- CODE:

```php
<?php

class Page
{
    public static function title(?string $value = null): string
    {
        static $title = 'Home';
        if ($value !== null) {
            $title = $value;
        }
        return $title;
    }
}

class SearchPage extends Page
{
}

$input = $_GET["p1"];
SearchPage::title($input);
// XSS vulnerability
echo Page::title();
```
