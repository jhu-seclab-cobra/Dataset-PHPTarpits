# Pattern: Preg Match Overwrites Output

## Category

Built-in Functions

## Definition

The preg_match function overwrites its third argument on every call. After a second call the variable holds the matches of the second subject, and the matches of the first subject are gone.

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
preg_match('/^name=(.*)$/', $input, $matches);
// XSS vulnerability
echo $matches[1];
preg_match('/^(\d+)/', '42 items', $matches);
// No vulnerability: the second call replaced $matches
echo $matches[1];
```
