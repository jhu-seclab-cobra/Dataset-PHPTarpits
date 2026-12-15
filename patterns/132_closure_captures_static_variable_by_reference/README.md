# Pattern: Closure Captures Static Variable By Reference

## Category

Functions

## Definition

A function keeps a static list of tags across calls. The callback passed to array_walk captures the list by reference and appends each tag to it. The caller reads both batches from the returned list.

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

function collectTags(array $tags): array
{
    static $collected = [];
    $append = function (string $tag) use (&$collected): void {
        $collected[] = trim($tag);
    };
    array_walk($tags, $append);
    return $collected;
}

$input = $_GET["p1"];
collectTags(['News']);
$tags = collectTags([$input]);
// No vulnerability: the first call appended a fixed tag
echo $tags[0];
// XSS vulnerability
echo $tags[1];
```
