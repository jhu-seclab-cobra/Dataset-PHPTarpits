# Pattern: Fluent Setter Then Read

## Category

Objects

## Definition

A method that returns $this lets the next method call run on the same object. A property that the first call writes is read by the second call.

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
    private $title = 'safe';

    public function setTitle($title)
    {
        $this->title = $title;
        return $this;
    }

    public function show()
    {
        // XSS vulnerability
        echo $this->title;
    }
}

$input = $_GET["p1"];
$page = new Page();
$page->setTitle($input)->show();
```
