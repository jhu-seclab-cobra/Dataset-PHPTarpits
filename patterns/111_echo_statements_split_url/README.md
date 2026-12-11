# Pattern: Echo Statements Split Url

## Category

Built-in Functions

## Definition

A link can be printed by several echo statements in a row. The text printed by the earlier statements decides whether an escaped value in a later statement is the start of the href attribute, where it chooses the URL scheme, or follows a slash and is part of a relative path.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  YES
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: YES
- CODE:

```php
<?php

$input = $_GET["p1"];
$link = htmlspecialchars($input);
echo '<a href="';
// XSS vulnerability
echo $link;
echo '">first</a>';
echo '<a href="/';
// No vulnerability: the slash printed before keeps the value out of the URL scheme
echo $link;
echo '">second</a>';
```
