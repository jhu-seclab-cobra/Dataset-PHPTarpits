# Pattern: Array Copy Before Nested Destructuring

## Category

References

## Definition

The editor copies the rows before binding a name by reference through nested destructuring. Updating the name changes the working rows but leaves the saved rows intact.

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

$input = $_GET["p1"];
$rows = [['Name', 'Guest'], ['Role', 'Member']];
$saved = $rows;
[[, &$name]] = $rows;
$name = $input;
// No vulnerability: the saved rows were copied before the reference was bound
echo $saved[0][1];
// No vulnerability: the edited name is escaped for display
echo htmlspecialchars($rows[0][1]);
```
