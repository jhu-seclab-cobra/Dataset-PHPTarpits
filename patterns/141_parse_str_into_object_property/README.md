# Pattern: Parse Str Into Object Property

## Category

Built-in Functions

## Definition

The second argument of parse_str is a property of the query object. The function fills that property with the decoded fields. Reading the name key gives the value of the name parameter.

## Instances

### Instance 1

- CATEGORY: S0
- FEATURE vs INTERNAL API: API
- INPUT SANITIZERS:  NO
- SOURCES AND SINKS: NO
- NEGATIVE TEST CASES: NO
- CODE:

```php
<?php

class Query
{
    public array $fields = [];
}

$input = $_GET["p1"];
$query = new Query();
parse_str($input, $query->fields);
if (isset($query->fields['name']) && is_string($query->fields['name'])) {
    // XSS vulnerability
    echo $query->fields['name'];
}
```
