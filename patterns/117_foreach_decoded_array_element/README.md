# Pattern: Foreach Decoded Array Element

## Category

Built-in Functions

## Definition

The json_decode function with true as its second argument turns a JSON text into arrays. A foreach loop over the result gives each decoded element to the loop variable, and the members of that element hold the decoded text. The number of elements is an integer.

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
$rows = json_decode($input, true);
// No vulnerability: count returns an integer
echo 'Rows: ' . count($rows);
foreach ($rows as $row) {
    // XSS vulnerability
    echo $row['name'];
}
```
