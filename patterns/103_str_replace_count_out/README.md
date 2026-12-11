# Pattern: Str Replace Count Out

## Category

Built-in Functions

## Definition

The fourth parameter of str_replace is an output parameter that receives the number of replacements. The variable holds an integer, not text taken from the subject string.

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

$input = $_GET["p1"];
$clean = str_replace('<', '', $input, $count);
// No vulnerability: $count is the number of replacements
echo 'Removed ' . $count . ' characters';
```
