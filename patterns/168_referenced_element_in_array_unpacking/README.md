# Pattern: Referenced Element In Array Unpacking

## Category

Array

## Definition

A page prepends a site label to a list of fields. Unpacking renumbers the fields and keeps the reference to the name. A later edit changes only that field.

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

$input = $_GET["p1"];
$name = 'Guest';
$fields = [&$name, 'Member'];
$card = ['Directory', ...$fields];
$name = trim($input);
// No vulnerability: the site label precedes the unpacked fields
echo $card[0];
// XSS vulnerability
echo $card[1];
```
