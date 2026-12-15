# Pattern: Return Value Of Yield From

## Category

Generators

## Definition

The inner generator yields escaped section headings and returns an index built from the original titles. The loop receives the headings. The outer generator displays the index returned by yield from.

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

function renderSections(array $titles): Generator
{
    $index = [];
    foreach ($titles as $title) {
        $index[] = $title;
        yield htmlspecialchars($title);
    }
    return implode(' / ', $index);
}

function renderReport(array $titles): Generator
{
    $index = yield from renderSections($titles);
    // XSS vulnerability
    echo 'Index: ' . $index;
}

$input = $_GET["p1"];
foreach (renderReport(['Overview', $input]) as $heading) {
    // No vulnerability: each yielded heading is escaped
    echo $heading;
}
```
