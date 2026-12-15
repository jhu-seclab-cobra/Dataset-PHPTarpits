# Pattern: Static Array Per Closure

## Category

Functions

## Definition

Each call to the factory creates a closure with its own static array. A title saved in one closure remains available on the next call to it. A second closure still has its default title.

## Instances

### Instance 1

- CATEGORY: D2
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

function makeSection(): Closure
{
    return function (?string $title = null): string {
        static $settings = ['title' => 'Untitled'];
        if ($title !== null) {
            $settings['title'] = $title;
        }
        return $settings['title'];
    };
}

$input = $_GET["p1"];
$sidebar = makeSection();
$content = makeSection();
$content($input);
// No vulnerability: the sidebar has its own static array
echo $sidebar();
// XSS vulnerability
echo $content();
```
