# Pattern: Closure Bind To Another Object

## Category

Functions

## Definition

A renderer created by the home page reads its title through the current object. Binding a copy to a draft changes which title the copy reads. The original renderer still reads the home page.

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

class Page
{
    public string $title = 'Home';

    public function renderer(): Closure
    {
        return function (): string {
            return $this->title;
        };
    }
}

$input = $_GET["p1"];
$home = new Page();
$draft = new Page();
$draft->title = $input;
$renderHome = $home->renderer();
$renderDraft = Closure::bind($renderHome, $draft);
// XSS vulnerability
echo $renderDraft();
// No vulnerability: the original renderer remains bound to the home page
echo $renderHome();
```
