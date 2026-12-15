# Pattern: Include Returns Closure Bound To Object

## Category

Include

## Definition

A method includes a file that returns a closure. The closure keeps the object on which the method ran and reads its current title when the caller invokes it.

## Instances

### Instance 1

- CATEGORY: D2
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: NO
- CODE:

```php
<?php

class Page
{
    public string $title = 'Home';

    public function renderer(): Closure
    {
        return include 'title.php';
    }
}

$input = $_GET["p1"];
$page = new Page();
$render = $page->renderer();
$page->title = $input;
// XSS vulnerability
echo $render();

// file title.php
<?php

return function (): string {
    return $this->title;
};
```
