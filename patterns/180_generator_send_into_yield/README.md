# Pattern: Generator Send Into Yield

## Category

Generators

## Definition

A generator yields the current navigation path. Each call to send supplies the next label to the suspended yield and receives the extended path.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

function breadcrumbs(): Generator
{
    $path = 'Home';
    $label = yield $path;
    while ($label !== null) {
        $path .= ' / ' . $label;
        $label = yield $path;
    }
}

$input = $_GET["p1"];
$trail = breadcrumbs();
// No vulnerability: the initial path contains only the home page
echo $trail->current();
// XSS vulnerability
echo $trail->send($input);
```
