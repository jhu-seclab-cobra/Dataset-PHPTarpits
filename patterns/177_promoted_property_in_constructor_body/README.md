# Pattern: Promoted Property In Constructor Body

## Category

Objects

## Definition

The constructor saves the original value of a promoted title before escaping the property for display. The preview reads the original value.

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

class Page
{
    public string $original;

    public function __construct(public string $title)
    {
        $this->original = $this->title;
        $this->title = htmlspecialchars($this->title);
    }
}

$input = $_GET["p1"];
$page = new Page($input);
// No vulnerability: the constructor escapes the displayed title
echo $page->title;
// XSS vulnerability
echo $page->original;
```
