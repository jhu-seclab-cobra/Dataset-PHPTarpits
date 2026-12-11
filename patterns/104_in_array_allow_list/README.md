# Pattern: In Array Allow List

## Category

Built-in Functions

## Definition

The in_array function tests whether a value equals one of the entries of a list. In the branch where the test succeeds the value is one of the entries, and in the other branch it is unchecked.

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

$allowed = ['home', 'about', 'contact'];
$input = $_GET["p1"];
if (in_array($input, $allowed)) {
    // No vulnerability: $input equals one of the allowed names
    echo $input;
} else {
    // XSS vulnerability
    echo 'Unknown page: ' . $input;
}
```
