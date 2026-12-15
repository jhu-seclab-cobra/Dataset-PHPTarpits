# Pattern: Return Through Nested Finally

## Category

Exceptions

## Definition

A preview changes the page title and temporarily adds a section to the navigation trail. The return expression builds the trail before the two cleanup blocks restore the page.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: FEATURE
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

class Page
{
    public string $title = 'Home';
    public array $trail = ['Site'];

    public function heading(): string
    {
        return implode(' / ', $this->trail) . ' / ' . $this->title;
    }

    public function preview(string $title): string
    {
        $saved = $this->title;
        $this->title = $title;
        try {
            $this->trail[] = 'Drafts';
            try {
                return $this->heading();
            } finally {
                array_pop($this->trail);
            }
        } finally {
            $this->title = $saved;
        }
    }
}

$input = $_GET["p1"];
$page = new Page();
// XSS vulnerability
echo $page->preview($input);
// No vulnerability: the outer finally restored the original page title
echo $page->heading();
```
