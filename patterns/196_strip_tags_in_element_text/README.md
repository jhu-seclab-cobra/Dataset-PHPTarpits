# Pattern: Strip Tags In Element Text

## Category

Built-in Functions

## Definition

The table renderer removes tags from a caption with strip_tags and interpolates the remaining text between the opening and closing cell tags.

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
$caption = strip_tags($input);
// No vulnerability: the caption has no tags and appears only in the cell text
echo "<td>$caption</td>";
```
