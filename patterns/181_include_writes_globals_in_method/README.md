# Pattern: Include Writes $GLOBALS In Method

## Category

Include

## Definition

A search component includes a file that sets the global page title. The component returns its own local title with the same variable name.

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

class SearchPanel
{
    public function load(string $query): string
    {
        $title = 'Search';
        include 'page.php';
        return $title;
    }
}

$input = $_GET["p1"];
$panel = new SearchPanel();
// No vulnerability: the panel returns its local title
echo $panel->load($input);
// XSS vulnerability
echo $title;

// file page.php
<?php

$GLOBALS['title'] = 'Results for ' . $query;
```
